<?php

namespace App\Actions;

use App\Models\User;
use App\Rules\AccountPassword;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\ResetsUserPasswords;

class ResetPassword implements ResetsUserPasswords
{
    public function reset(User $user, array $input): void
    {
        Validator::make($input, ['password' => AccountPassword::rules()])->validate();
        DB::transaction(function () use ($user, $input) {
            $current = User::query()->lockForUpdate()->findOrFail($user->id);
            abort_unless($current->active && $current->email === $user->email, 403);
            $current->password = $input['password'];
            $current->setRememberToken(null);
            $current->save();
            DB::table('sessions')->where('user_id', $current->id)->delete();
            app(AuditLogService::class)->record('password.reset', $current, $current);
        });
    }
}
