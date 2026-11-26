<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $casts = [
        'status' => BookingStatus::class,
        'previous_status' => BookingStatus::class,
        'starts_at' => 'immutable_datetime',
        'ends_at' => 'immutable_datetime',
        'decided_at' => 'immutable_datetime',
        'cancellation_requested_at' => 'immutable_datetime',
        'cancellation_decided_at' => 'immutable_datetime',
    ];

    /** @return BelongsTo<Room, $this> */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<BookingHistory, $this> */
    public function histories(): HasMany
    {
        return $this->hasMany(BookingHistory::class)->orderBy('id');
    }

    /** @param Builder<Booking> $query @return Builder<Booking> */
    public function scopeBlocking(Builder $query): Builder
    {
        return $query->where(fn ($query) => $query->where('status', BookingStatus::Approved)
            ->orWhere(fn ($query) => $query->where('status', BookingStatus::CancellationPending)
                ->where('previous_status', BookingStatus::Approved)));
    }
}
