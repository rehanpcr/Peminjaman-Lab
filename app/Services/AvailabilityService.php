<?php

namespace App\Services;

use App\Models\Room;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AvailabilityService
{
    /**
     * @template TModel of Model
     *
     * @param  Builder<TModel>  $query
     * @return Builder<TModel>
     */
    public function overlapping(Builder $query, DateTimeInterface $start, DateTimeInterface $end): Builder
    {
        return $query->where('starts_at', '<', $end)->where('ends_at', '>', $start);
    }

    public function conflicts(Room $room, DateTimeInterface $start, DateTimeInterface $end, ?int $exceptBlock = null): bool
    {
        // Locking reads see the latest committed state even under InnoDB REPEATABLE READ.
        return $this->overlapping($room->bookings()->getQuery()->blocking(), $start, $end)->lockForUpdate()->first(['id']) !== null
            || $this->overlapping($room->blocks()->getQuery(), $start, $end)
                ->when($exceptBlock, fn ($query) => $query->whereKeyNot($exceptBlock))
                ->lockForUpdate()->first(['id']) !== null;
    }

    public function lockRoom(int $id): Room
    {
        return Room::query()->lockForUpdate()->findOrFail($id);
    }

    public function isActive(Room $room): bool
    {
        return $room->active && $room->building()->where('active', true)->exists();
    }
}
