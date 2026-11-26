<?php

namespace App\Services;

use App\Enums\BookingStatus as Status;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use App\Notifications\BookingUpdate;
use App\Support\CampusTime;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function __construct(private AvailabilityService $availability, private AuditLogService $audit) {}

    public function submit(User $actor, array $data): Booking
    {
        Gate::forUser($actor)->authorize('create', Booking::class);

        return DB::transaction(function () use ($actor, $data) {
            $room = $this->availability->lockRoom($data['room_id']);
            $booking = new Booking;
            $booking->forceFill([
                'room_id' => $room->id,
                'user_id' => $actor->id,
                'starts_at' => CampusTime::fromLocal($data['starts_at']),
                'ends_at' => CampusTime::fromLocal($data['ends_at']),
                'participants' => $data['participants'],
                'purpose' => $data['purpose'],
            ]);
            $this->assertBookable($room, $booking);
            $this->transition($booking, $actor, Status::Pending, 'booking.submitted');
            $this->notifyAdmins($booking, 'Pengajuan peminjaman baru');
            $this->notifyUser($booking, 'Pengajuan berhasil dikirim');

            return $booking;
        }, 5);
    }

    public function decide(User $actor, Booking $booking, bool $approve, ?string $note): void
    {
        Gate::forUser($actor)->authorize('decide', $booking);
        $this->withLockedBooking($booking, function (Room $room, Booking $booking) use ($actor, $approve, $note) {
            $this->requireStatus($booking, Status::Pending);
            if ($approve) {
                $this->assertBookable($room, $booking);
            }
            $this->recordDecision($booking, $actor, $approve ? Status::Approved : Status::Rejected, $note, 'booking.decided');
        });
    }

    public function requestCancellation(User $actor, Booking $booking, string $note): void
    {
        Gate::forUser($actor)->authorize('cancel', $booking);
        $this->withLockedBooking($booking, function (Room $room, Booking $booking) use ($actor, $note) {
            $this->requireStatus($booking, Status::Pending, Status::Approved);

            if ($booking->starts_at->lte(now())) {
                throw ValidationException::withMessages(['note' => 'Waktu peminjaman sudah dimulai.']);
            }

            $booking->previous_status = $booking->status;
            $booking->cancellation_reason = $note;
            $booking->cancellation_requested_at = now()->toImmutable();
            $booking->cancellation_decided_by = null;
            $booking->cancellation_decided_at = null;
            $booking->cancellation_decision_note = null;
            $this->transition($booking, $actor, Status::CancellationPending, 'cancellation.requested', $note);
            $this->notifyAdmins($booking, 'Permintaan pembatalan baru');
        });
    }

    public function decideCancellation(User $actor, Booking $booking, bool $approve, ?string $note): void
    {
        Gate::forUser($actor)->authorize('decide', $booking);
        $this->withLockedBooking($booking, function (Room $room, Booking $booking) use ($actor, $approve, $note) {
            $this->requireStatus($booking, Status::CancellationPending);
            $previous = $booking->previous_status;
            if (! in_array($previous, [Status::Pending, Status::Approved], true)) {
                throw ValidationException::withMessages(['status' => 'Status sebelumnya tidak valid.']);
            }

            $booking->previous_status = null;
            $booking->cancellation_decided_by = $actor->id;
            $booking->cancellation_decided_at = now()->toImmutable();
            $booking->cancellation_decision_note = $note;
            $this->transition($booking, $actor, $approve ? Status::Cancelled : $previous, 'cancellation.decided', $note);
            $this->notifyUser($booking, $approve ? 'Pembatalan disetujui' : 'Pembatalan ditolak');
        });
    }

    private function withLockedBooking(Booking $booking, callable $operation): void
    {
        DB::transaction(function () use ($booking, $operation) {
            $room = $this->availability->lockRoom($booking->room_id);
            $operation($room, Booking::query()->lockForUpdate()->findOrFail($booking->id));
        }, 5);
    }

    private function assertBookable(Room $room, Booking $booking): void
    {
        if (! $this->availability->isActive($room) || $booking->participants < 1 || $room->capacity < $booking->participants) {
            throw ValidationException::withMessages(['room_id' => 'Ruangan tidak aktif atau kapasitas tidak mencukupi.']);
        }

        if ($booking->starts_at->lte(now()) || $booking->ends_at->lte($booking->starts_at)
            || $this->availability->conflicts($room, $booking->starts_at, $booking->ends_at)) {
            throw ValidationException::withMessages(['starts_at' => 'Waktu peminjaman tidak tersedia.']);
        }
    }

    private function requireStatus(Booking $booking, Status ...$allowed): void
    {
        if (! in_array($booking->status, $allowed, true)) {
            throw ValidationException::withMessages(['status' => 'Status peminjaman sudah berubah.']);
        }
    }

    private function recordDecision(Booking $booking, User $actor, Status $status, ?string $note, string $event): void
    {
        $booking->decided_by = $actor->id;
        $booking->decided_at = now()->toImmutable();
        $booking->decision_note = $note;
        $this->transition($booking, $actor, $status, $event, $note);
        $this->notifyUser($booking, $status->label());
    }

    private function transition(Booking $booking, User $actor, Status $status, string $event, ?string $note = null): void
    {
        $previous = $booking->status;
        $booking->status = $status;
        $booking->save();
        $booking->histories()->create([
            'actor_id' => $actor->id, 'from_status' => $previous, 'to_status' => $status,
            'note' => $note, 'created_at' => now(),
        ]);
        $this->audit->record($event, $actor, $booking);
    }

    private function notifyAdmins(Booking $booking, string $message): void
    {
        DB::afterCommit(fn () => User::where('role', UserRole::Admin)->where('active', true)
            ->each(fn (User $admin) => $admin->notify(new BookingUpdate($booking, $message))));
    }

    private function notifyUser(Booking $booking, string $message): void
    {
        DB::afterCommit(fn () => $booking->user->notify(new BookingUpdate($booking, $message)));
    }
}
