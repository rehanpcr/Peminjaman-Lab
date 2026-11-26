<?php

namespace Tests\Feature;

use App\Enums\BookingStatus as Status;
use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\Building;
use App\Models\Room;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class CampusBookingTest extends TestCase
{
    use DatabaseMigrations;

    private User $borrower;

    private User $admin;

    private Room $room;

    private array $slot;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->borrower = User::factory()->create();
        $this->admin = User::factory()->create([
            'role' => UserRole::Admin, 'two_factor_secret' => encrypt('synthetic-test-material'),
            'two_factor_confirmed_at' => now(),
        ]);
        $building = Building::create(['code' => 'T-01', 'name' => 'Gedung Uji']);
        $this->room = $building->rooms()->create([
            'code' => 'T-100', 'name' => 'Lab Uji', 'floor' => '1', 'type' => 'laboratorium', 'capacity' => 25,
        ]);
        $this->slot = [
            'room_id' => $this->room->id, 'starts_at' => now('Asia/Jakarta')->addDay()->setTime(9, 0)->format('Y-m-d\TH:i'),
            'ends_at' => now('Asia/Jakarta')->addDay()->setTime(10, 0)->format('Y-m-d\TH:i'),
            'participants' => 10, 'purpose' => 'Praktikum Sintetis',
        ];
    }

    private function actingAsBorrower(): static
    {
        return $this->actingAs($this->borrower)->withSession(['auth.2fa_binding' => null]);
    }

    private function actingAsAdmin(): static
    {
        return $this->actingAs($this->admin)->withSession(['auth.2fa_binding' => $this->admin->twoFactorSessionBinding()]);
    }

    public function test_booking_and_cancellation_workflows_preserve_schedule_and_history(): void
    {
        $this->actingAsBorrower()->post(route('bookings.store'), $this->slot)->assertRedirect();
        $booking = Booking::sole();
        $this->assertSame(Status::Pending, $booking->status);
        $this->assertSame('02:00', $booking->starts_at->format('H:i'));
        $this->get(route('bookings.show', $booking))->assertOk()->assertSee('09:00');
        $this->assertDatabaseHas('booking_histories', ['booking_id' => $booking->id, 'from_status' => null, 'to_status' => 'pending']);
        $this->assertCount(1, $this->admin->notifications);
        $this->assertCount(1, $this->borrower->notifications);

        $other = User::factory()->create();
        $this->actingAs($other)->post(route('bookings.store'), $this->slot)->assertRedirect();
        $competing = Booking::whereBelongsTo($other)->sole();

        $this->actingAsAdmin()->post(route('bookings.decide', $booking), ['decision' => 'approve'])->assertSessionHasNoErrors();
        $this->post(route('bookings.decide', $competing), ['decision' => 'approve'])->assertSessionHasErrors('starts_at');
        $this->assertSame(Status::Approved, $booking->refresh()->status);

        $this->actingAsBorrower()->post(route('bookings.cancel', $booking), ['note' => 'Perubahan jadwal'])->assertRedirect();
        $this->assertSame(Status::Approved, $booking->refresh()->previous_status);
        $this->actingAsAdmin()->post(route('bookings.decide', $competing), ['decision' => 'approve'])->assertSessionHasErrors('starts_at');

        $this->post(route('cancellations.decide', $booking), ['decision' => 'reject', 'note' => 'Tetap berjalan'])->assertSessionHasNoErrors();
        $this->assertSame(Status::Approved, $booking->refresh()->status);

        $this->actingAsBorrower()->post(route('bookings.cancel', $booking), ['note' => 'Perubahan kegiatan'])->assertSessionHasNoErrors();
        $this->actingAsAdmin()->post(route('cancellations.decide', $booking), ['decision' => 'approve'])->assertSessionHasNoErrors();
        $this->assertSame(Status::Cancelled, $booking->refresh()->status);
        $this->post(route('bookings.decide', $competing), ['decision' => 'approve'])->assertSessionHasNoErrors();
        $this->assertSame(Status::Approved, $competing->refresh()->status);
        $this->assertCount(6, $booking->histories);
        $this->assertDatabaseHas('audit_logs', ['event' => 'cancellation.decided', 'actor_id' => $this->admin->id]);
    }

    public function test_access_is_scoped_and_status_fields_are_rejected(): void
    {
        $this->actingAsBorrower()->post(route('bookings.store'), $this->slot + ['status' => 'disetujui'])->assertSessionHasErrors('status');
        $this->post(route('bookings.store'), array_replace($this->slot, ['starts_at' => '2027-02-30T08:00']))->assertSessionHasErrors('starts_at');
        $this->assertDatabaseCount('bookings', 0);
        $this->post(route('bookings.store'), $this->slot)->assertSessionHasNoErrors();
        $booking = Booking::sole();
        $notification = $this->borrower->notifications()->firstOrFail();

        $this->actingAs(User::factory()->create())->get(route('bookings.show', $booking))->assertForbidden();
        $this->get(route('bookings.index'))->assertOk()->assertDontSee('#'.$booking->id);
        $this->post(route('bookings.cancel', $booking), ['note' => 'Test'])->assertForbidden();
        $this->post(route('cancellations.decide', $booking), ['decision' => 'approve'])->assertForbidden();
        $this->get(route('audit'))->assertForbidden();
        $this->post(route('notifications.read', $notification->id))->assertNotFound();
        $this->patch(route('profile.update'), ['name' => 'Updated', 'role' => 'admin'])->assertSessionHasErrors('role');
        $this->assertDatabaseHas('audit_logs', ['event' => 'access.denied']);
    }

    public function test_pending_cancellation_is_nonblocking_and_rejection_preserves_the_initial_state(): void
    {
        $service = app(BookingService::class);
        $booking = $service->submit($this->borrower, $this->slot);
        $service->requestCancellation($this->borrower, $booking, 'Perubahan jadwal');
        $this->assertFalse(Booking::blocking()->whereKey($booking->id)->exists());

        $competing = $service->submit(User::factory()->create(), $this->slot);
        $service->decide($this->admin, $competing, true, 'Jadwal tersedia');
        $service->decideCancellation($this->admin, $booking, false, 'Tetap diproses');
        $this->assertSame(Status::Pending, $booking->refresh()->status);
        $this->assertNull($booking->decided_at);
        $this->assertSame('Tetap diproses', $booking->cancellation_decision_note);

        $this->actingAsAdmin()->post(route('bookings.decide', $booking), ['decision' => 'reject'])->assertSessionHasErrors('note');
        $this->post(route('bookings.decide', $booking), ['decision' => 'reject', 'note' => 'Jadwal penuh'])->assertSessionHasNoErrors();
        $this->assertSame(Status::Rejected, $booking->refresh()->status);

        $adjacent = array_replace($this->slot, [
            'starts_at' => $this->slot['ends_at'],
            'ends_at' => substr($this->slot['ends_at'], 0, 11).'11:00',
        ]);
        $service->decide($this->admin, $service->submit($this->borrower, $adjacent), true, null);
        $this->assertSame(2, Booking::blocking()->count());

        $notification = $this->borrower->unreadNotifications()->latest()->firstOrFail();
        $this->actingAsBorrower()->post(route('notifications.read', $notification->id))
            ->assertRedirect(route('bookings.show', $notification->data['booking_id']));
        $this->assertNotNull($notification->refresh()->read_at);
    }

    public function test_catalog_and_calendar_show_only_available_facilities_and_public_schedule_fields(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Lab Uji')->assertDontSee($this->borrower->name);
        $this->actingAsBorrower()->get(route('catalog', ['q' => 'Lab']))->assertOk()->assertSee('Lab Uji');
        $this->get(route('catalog', ['q' => 'unrelated']))->assertOk()->assertDontSee('Lab Uji');
        $booking = app(BookingService::class)->submit($this->borrower, $this->slot);
        app(BookingService::class)->decide($this->admin, $booking, true, null);
        app(BookingService::class)->requestCancellation($this->borrower, $booking, 'Alasan pribadi');
        $query = ['start' => today()->toIso8601String(), 'end' => today()->addDays(3)->toIso8601String()];
        $this->actingAs(User::factory()->create())->getJson(route('calendar.events', $query))
            ->assertOk()->assertJsonCount(1)->assertJsonPath('0.title', 'Lab Uji · Pembatalan diproses')
            ->assertDontSee($this->slot['purpose'])->assertDontSee($this->borrower->name);
        $this->get(route('calendar'))->assertOk();
    }

    public function test_admin_can_manage_facilities_users_and_blocks_and_view_report(): void
    {
        $this->actingAsAdmin();
        $building = ['name' => 'Gedung Demo', 'code' => 'DEMO', 'active' => '1'];
        $this->post(route('admin.buildings.store'), $building)->assertSessionHasNoErrors();
        $record = Building::where('code', 'DEMO')->sole();
        $this->get(route('admin.buildings.edit', $record))->assertOk()->assertSee('Gedung Demo');
        $roomData = ['building_id' => $record->id, 'name' => 'Ruang Demo', 'code' => 'DEM-01', 'active' => 1,
            'floor' => '1', 'type' => 'ruang', 'capacity' => 30];
        $this->post(route('admin.rooms.store'), $roomData)->assertSessionHasNoErrors();
        $room = Room::where('code', 'DEM-01')->sole();
        $this->patch(route('admin.rooms.update', $room), array_replace($roomData, ['capacity' => 35]))->assertSessionHasNoErrors();
        $this->assertEquals(35, $room->refresh()->capacity);

        $block = ['reason' => 'Pemeliharaan'] + array_intersect_key($this->slot, array_flip(['room_id', 'starts_at', 'ends_at']));
        $this->post(route('admin.blocks.store'), $block)->assertSessionHasNoErrors();
        $this->actingAsBorrower()->post(route('bookings.store'), $this->slot)->assertSessionHasErrors('starts_at');
        $blocked = $this->room->blocks()->sole();
        $this->actingAsAdmin()->patch(route('admin.blocks.update', $blocked), array_replace($block, ['reason' => 'Kelas']))
            ->assertSessionHasNoErrors();
        $this->delete(route('admin.blocks.destroy', $blocked))->assertRedirect(route('admin.blocks.index'));
        $this->assertDatabaseCount('blocked_schedules', 0);

        $password = Str::random(32);
        $this->post(route('admin.accounts.store'), ['name' => 'Borrower', 'email' => 'borrower@example.test',
            'active' => '1', 'password' => $password, 'password_confirmation' => $password])->assertSessionHasNoErrors();
        $account = User::where('email', 'borrower@example.test')->sole();
        $this->assertStringStartsWith('$argon2id$', $account->password);
        $this->get(route('admin.accounts.edit', $this->admin))->assertForbidden();
        $this->patch(route('admin.accounts.update', $account), ['name' => 'Borrower', 'email' => $account->email, 'active' => 0])
            ->assertSessionHasNoErrors();
        $this->assertFalse($account->refresh()->active);

        $booking = app(BookingService::class)->submit($this->borrower, $this->slot);
        app(BookingService::class)->decide($this->admin, $booking, true, null);
        $this->post(route('admin.blocks.store'), $block)->assertSessionHasErrors('starts_at');
        $this->patch(route('admin.rooms.update', $this->room), array_replace($roomData, [
            'building_id' => $this->room->building_id, 'code' => $this->room->code, 'active' => 0,
        ]))->assertSessionHasErrors('active');
        $this->get(route('reports', ['status' => 'disetujui', 'room_id' => $this->room->id]))->assertOk()->assertSee('#'.$booking->id);
        $this->get(route('reports', ['room_id' => $room->id]))->assertOk()->assertDontSee('#'.$booking->id);
        $this->get(route('audit'))->assertOk()->assertSee('booking.decided');
        $this->patch(route('audit'), ['event' => 'tampered'])->assertMethodNotAllowed();
        $this->get(route('dashboard'))->assertOk()->assertSee('Distribusi Status');
    }

    public function test_audit_and_status_rollback_and_notifications_wait_for_commit(): void
    {
        DB::beginTransaction();
        try {
            $booking = app(BookingService::class)->submit($this->borrower, $this->slot);
            $this->assertDatabaseHas('booking_histories', ['booking_id' => $booking->id]);
            $this->assertDatabaseHas('audit_logs', ['event' => 'booking.submitted']);
            $this->assertDatabaseCount('notifications', 0);
        } finally {
            DB::rollBack();
        }
        $this->assertDatabaseCount('bookings', 0);
        $this->assertDatabaseCount('booking_histories', 0);
        $this->assertDatabaseCount('notifications', 0);
        $this->assertDatabaseCount('audit_logs', 0);
    }

    public function test_audit_records_are_immutable_through_the_model(): void
    {
        $this->actingAsBorrower()->post(route('bookings.store'), $this->slot)->assertRedirect();
        $audit = AuditLog::where('event', 'booking.submitted')->sole();
        $this->expectException(\LogicException::class);
        $audit->delete();
    }

    public function test_profile_update_rehashes_password_and_output_is_escaped(): void
    {
        $initial = Str::random(24);
        $new = Str::random(24);
        $this->borrower->update(['password' => $initial]);
        $name = 'Nama <contoh>';
        $this->actingAsBorrower()->patch(route('profile.update'), ['name' => $name, 'current_password' => $initial,
            'password' => $new, 'password_confirmation' => $new])->assertSessionHasNoErrors();
        $this->assertTrue(password_verify($new, $this->borrower->refresh()->password));
        $this->get(route('profile'))->assertOk()->assertSee($name)->assertDontSee($name, false);
        $this->assertDatabaseHas('audit_logs', ['event' => 'password.changed']);
    }
}
