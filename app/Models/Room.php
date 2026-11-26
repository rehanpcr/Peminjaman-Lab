<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = ['building_id', 'code', 'name', 'floor', 'type', 'capacity', 'equipment', 'description', 'active'];

    protected $casts = ['active' => 'boolean'];

    /** @return BelongsTo<Building, $this> */
    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    /** @return HasMany<Booking, $this> */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /** @return HasMany<BlockedSchedule, $this> */
    public function blocks(): HasMany
    {
        return $this->hasMany(BlockedSchedule::class);
    }

    public function scopeAvailableFacilities(Builder $query): Builder
    {
        return $query->where('active', true)->whereHas('building', fn ($building) => $building->where('active', true));
    }
}
