<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Notifications\DatabaseNotification;

class NotificationPolicy
{
    public function read(User $actor, DatabaseNotification $notification): bool
    {
        return $actor->active && $notification->notifiable_type === $actor->getMorphClass()
            && (string) $notification->notifiable_id === (string) $actor->id;
    }
}
