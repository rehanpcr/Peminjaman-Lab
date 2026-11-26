<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AuditLogService
{
    public function record(string $event, ?User $actor = null, ?Model $target = null): void
    {
        AuditLog::create([
            'event' => $event,
            'actor_id' => $actor?->id,
            'target_type' => $target?->getMorphClass(),
            'target_id' => $target?->getKey(),
            'created_at' => now(),
        ]);
    }
}
