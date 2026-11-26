<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use App\Rules\AccountPassword;
use App\Services\AuditLogService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CreateAdministrator extends Command
{
    protected $signature = 'campus:admin {email} {--name=Administrator}';

    protected $description = 'Create an administrator with an interactive password prompt';

    public function handle(AuditLogService $audit): int
    {
        $validator = Validator::make([
            'email' => Str::lower($this->argument('email')),
            'name' => $this->option('name'),
            'password' => $this->secret('New password'),
            'password_confirmation' => $this->secret('Confirm password'),
        ], [
            'email' => 'required|email|max:254|unique:users,email',
            'name' => 'required|string|max:120',
            'password' => AccountPassword::rules(),
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        DB::transaction(function () use ($validator, $audit) {
            $admin = new User($validator->safe()->only(['name', 'email', 'password']));
            $admin->role = UserRole::Admin->value;
            $admin->save();
            $audit->record('admin.provisioned', null, $admin);
        });
        $this->info('Administrator created. Confirm two-factor authentication at first sign-in.');

        return self::SUCCESS;
    }
}
