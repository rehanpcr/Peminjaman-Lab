<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->active;
    }

    public function view(User $user, Booking $booking): bool
    {
        return $user->active && ($user->isAdmin() || $user->id === $booking->user_id);
    }

    public function create(User $user): bool
    {
        return $user->active && ! $user->isAdmin();
    }

    public function cancel(User $user, Booking $booking): bool
    {
        return $this->create($user) && $user->id === $booking->user_id;
    }

    public function decide(User $user, Booking $booking): bool
    {
        return $user->active && $user->isAdmin() && $user->hasEnabledTwoFactorAuthentication();
    }
}
