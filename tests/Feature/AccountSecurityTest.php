<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class AccountSecurityTest extends TestCase
{
    use DatabaseMigrations;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_login_regenerates_session_and_logout_invalidates_it(): void
    {
        $password = Str::random(24);
        $account = User::factory()->create(['password' => $password]);
        $this->withSession(['sentinel' => true]);
        $prior = session()->getId();

        $this->post(route('login.store'), ['email' => $account->email, 'password' => $password, 'remember' => true])
            ->assertRedirect(route('dashboard'))->assertCookieMissing(Auth::guard()->getRecallerName());
        $this->assertAuthenticatedAs($account);
        $this->assertNotSame($prior, session()->getId());
        $prior = session()->getId();
        $this->post(route('logout'))->assertRedirect()->assertSessionMissing('sentinel');
        $this->assertGuest();
        $this->assertNotSame($prior, session()->getId());
        $this->assertDatabaseHas('audit_logs', ['event' => 'auth.login', 'actor_id' => $account->id]);
        $this->assertDatabaseHas('audit_logs', ['event' => 'auth.logout', 'actor_id' => $account->id]);
    }

    public function test_failed_login_is_generic_and_rate_limited_and_inactive_users_are_rejected(): void
    {
        $password = Str::random(24);
        $user = User::factory()->create(['password' => $password, 'active' => false]);
        $this->postJson(route('login.store'), ['email' => 'missing@example.test', 'password' => $password])
            ->assertUnprocessable()->assertJsonPath('errors.email.0', trans('auth.failed'));

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson(route('login.store'), ['email' => $user->email, 'password' => $password])
                ->assertUnprocessable()->assertJsonPath('errors.email.0', trans('auth.failed'));
        }

        $this->postJson(route('login.store'), ['email' => $user->email, 'password' => $password])->assertTooManyRequests();
        $this->assertGuest();
        $this->actingAs($user)->get(route('dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertDatabaseHas('audit_logs', ['event' => 'auth.failed']);
    }

    public function test_admin_must_enroll_and_other_password_only_sessions_are_revoked(): void
    {
        $password = Str::random(24);
        $admin = User::factory()->create(['role' => UserRole::Admin, 'password' => $password]);
        $this->post(route('login.store'), ['email' => $admin->email, 'password' => $password])->assertRedirect(route('dashboard'));
        $this->get(route('dashboard'))->assertRedirect(route('security'));
        $this->get(route('security.enrollment'))->assertRedirect(route('password.confirm'));
        $this->post(route('password.confirm.store'), ['password' => $password])->assertRedirect(route('security.enrollment'));
        $this->get(route('security.enrollment'))->assertOk()->assertSee('Buat kode QR');
        $this->from(route('security.enrollment'))->post(route('two-factor.enable'))->assertRedirect();
        $admin->refresh();
        $this->assertNotNull($admin->two_factor_secret);
        $this->assertNull($admin->two_factor_confirmed_at);
        $this->get(route('security.enrollment'))->assertOk()->assertSee('Pindai kode QR');
        $totp = app(Google2FA::class)->getCurrentOtp(decrypt($admin->two_factor_secret));
        $this->from(route('security.enrollment'))->post(route('two-factor.confirm'), ['code' => $totp])->assertSessionHasNoErrors();
        $this->assertNotNull($admin->refresh()->two_factor_confirmed_at);
        $this->assertArrayNotHasKey('two_factor_secret', $admin->toArray());
        $this->assertArrayNotHasKey('two_factor_recovery_codes', $admin->toArray());
        $this->get(route('security.enrollment'))->assertOk()->assertSee('Kode pemulihan')->assertHeader('Cache-Control', 'no-store, private');
        $this->get(route('dashboard'))->assertOk();
        $this->delete(route('two-factor.disable'))->assertForbidden();
        $this->get(route('two-factor.secret-key'))->assertNotFound();
        $this->assertDatabaseHas('audit_logs', ['event' => '2fa.confirmed', 'actor_id' => $admin->id]);

        session()->forget('auth.2fa_binding');
        $this->get(route('security.enrollment'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_totp_and_recovery_codes_are_one_time_and_challenge_expires(): void
    {
        $password = Str::random(24);
        $engine = app(Google2FA::class);
        $secret = $engine->generateSecretKey();
        $recovery = Str::random(10).'-'.Str::random(10);
        $admin = User::factory()->create([
            'role' => UserRole::Admin, 'password' => $password,
            'two_factor_secret' => encrypt($secret), 'two_factor_confirmed_at' => now(),
            'two_factor_recovery_codes' => encrypt(json_encode([$recovery])),
        ]);

        $this->post(route('login.store'), ['email' => $admin->email, 'password' => $password])->assertRedirect(route('two-factor.login'));
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->withSession(['login.started' => time() - 301])->get(route('two-factor.login'))->assertRedirect(route('login'));

        $this->post(route('login.store'), ['email' => $admin->email, 'password' => $password])->assertRedirect(route('two-factor.login'));
        $code = $engine->getCurrentOtp($secret);
        $wrong = $code === '000000' ? '000001' : '000000';
        $this->postJson(route('two-factor.login.store'), ['code' => $wrong])->assertUnprocessable();
        $this->assertGuest();
        $this->post(route('two-factor.login.store'), ['code' => $code])->assertRedirect();
        $this->get(route('dashboard'))->assertOk();
        $this->post(route('logout'))->assertRedirect();

        $this->post(route('login.store'), ['email' => $admin->email, 'password' => $password])->assertRedirect(route('two-factor.login'));
        $this->postJson(route('two-factor.login.store'), ['code' => $code])->assertUnprocessable();
        $this->assertGuest();
        $this->post(route('two-factor.login.store'), ['recovery_code' => $recovery])->assertRedirect();
        $this->assertAuthenticatedAs($admin);
        $this->post(route('logout'))->assertRedirect();
        $this->post(route('login.store'), ['email' => $admin->email, 'password' => $password])->assertRedirect(route('two-factor.login'));
        $this->postJson(route('two-factor.login.store'), ['recovery_code' => $recovery])->assertUnprocessable();
        $this->postJson(route('two-factor.login.store'), ['code' => $wrong])->assertTooManyRequests();
        $this->assertGuest();
    }

    public function test_csrf_and_https_controls_apply_to_real_requests(): void
    {
        // Laravel intentionally bypasses the CSRF middleware in the testing environment.
        $this->app->instance('env', 'local');
        $this->post(route('login.store'), ['email' => 'test@example.test', 'password' => Str::random(24)])->assertStatus(419);

        config(['app.require_https' => true]);
        $this->get('http://localhost/')->assertForbidden();
        $this->get('https://localhost/')->assertOk()
            ->assertHeader('Strict-Transport-Security', 'max-age=31536000')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY');
    }

    public function test_admin_password_reset_uses_a_single_use_token_and_revokes_sessions(): void
    {
        Notification::fake();
        $admin = User::factory()->create(['role' => UserRole::Admin,
            'two_factor_secret' => encrypt(Str::random(24)), 'two_factor_confirmed_at' => now()]);
        $user = User::factory()->create();
        DB::table('sessions')->insert([
            'id' => Str::random(40), 'user_id' => $user->id, 'payload' => encrypt('synthetic session'),
            'last_activity' => time(),
        ]);
        $this->actingAs($admin)->withSession(['auth.2fa_binding' => $admin->twoFactorSessionBinding()])
            ->post(route('admin.accounts.reset', $user))->assertRedirect();
        $reset = Notification::sent($user, ResetPassword::class)->sole();
        $this->assertSame(parse_url(config('app.url'), PHP_URL_HOST), parse_url($reset->toMail($user)->actionUrl, PHP_URL_HOST));
        $this->post(route('logout'))->assertRedirect();
        $password = Str::random(24);
        $change = ['email' => $user->email, 'token' => $reset->token, 'password' => $password, 'password_confirmation' => $password];
        $this->post(route('password.update'), $change)->assertRedirect(route('login'));
        $this->assertTrue(password_verify($password, $user->refresh()->password));
        $this->assertDatabaseMissing('sessions', ['user_id' => $user->id]);
        $this->post(route('password.update'), $change)->assertSessionHasErrors('email');
        $this->assertDatabaseHas('audit_logs', ['event' => 'password.reset', 'actor_id' => $user->id]);
    }

    public function test_server_errors_hide_internal_exception_details(): void
    {
        $detail = Str::random(40);
        Route::get('/test-server-error', fn () => throw new \RuntimeException($detail));

        $this->getJson('/test-server-error')->assertInternalServerError()
            ->assertJsonPath('message', 'Server Error')->assertJsonMissingPath('trace')->assertDontSee($detail);
    }
}
