<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function manageProfile(User $actor, User $account): bool
    {
        return $actor->active && $actor->is($account);
    }
}
