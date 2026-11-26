<?php

namespace App\Policies;

use App\Models\User;

class AdminPolicy
{
    public function access(User $user): bool
    {
        return $user->active && $user->isAdmin() && $user->hasEnabledTwoFactorAuthentication();
    }

    public function manageUser(User $user, User $target): bool
    {
        return $this->access($user) && ! $target->isAdmin();
    }
}
