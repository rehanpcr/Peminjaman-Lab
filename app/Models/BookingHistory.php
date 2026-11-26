<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Model;

class BookingHistory extends Model
{
    public $timestamps = false;

    protected $fillable = ['actor_id', 'from_status', 'to_status', 'note', 'created_at'];

    protected $casts = ['from_status' => BookingStatus::class, 'to_status' => BookingStatus::class, 'created_at' => 'immutable_datetime'];
}
