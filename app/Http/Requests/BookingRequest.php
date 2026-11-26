<?php

namespace App\Http\Requests;

use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows(match ($this->route()->getName()) {
            'bookings.store' => 'create',
            'bookings.cancel' => 'cancel',
            default => 'decide',
        }, $this->route('booking') ?? Booking::class);
    }

    public function rules(): array
    {
        $rules = ['status' => 'prohibited', 'user_id' => 'prohibited', 'previous_status' => 'prohibited',
            'approved_by' => 'prohibited', 'decided_by' => 'prohibited'];

        return $rules + match ($this->route()->getName()) {
            'bookings.store' => [
                'room_id' => 'required|integer|exists:rooms,id',
                'starts_at' => 'required|date_format:Y-m-d\TH:i|after:now',
                'ends_at' => 'required|date_format:Y-m-d\TH:i|after:starts_at',
                'purpose' => 'required|string|max:500', 'participants' => 'required|integer|min:1|max:100000',
            ],
            'bookings.cancel' => ['note' => 'required|string|max:500'],
            default => ['decision' => 'required|in:approve,reject', 'note' => 'required_if:decision,reject|nullable|string|max:500'],
        };
    }
}
