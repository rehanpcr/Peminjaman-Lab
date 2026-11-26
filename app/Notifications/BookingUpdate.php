<?php

namespace App\Notifications;

use App\Models\Booking;
use Illuminate\Notifications\Notification;

class BookingUpdate extends Notification
{
    public function __construct(private Booking $booking, private string $message) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return ['title' => 'Peminjaman #'.$this->booking->id, 'message' => $this->message, 'booking_id' => $this->booking->id];
    }
}
