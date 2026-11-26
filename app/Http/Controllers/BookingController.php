<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\Models\Room;
use App\Services\BookingService;
use App\Support\CampusTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Booking::class);
        $filters = $request->validate(['status' => ['nullable', Rule::enum(BookingStatus::class)],
            'from' => 'nullable|date_format:Y-m-d', 'to' => 'nullable|date_format:Y-m-d|after_or_equal:from']);
        $records = Booking::with('room', 'user')
            ->when(! $request->user()->isAdmin(), fn ($query) => $query->whereBelongsTo($request->user()))
            ->when($request->routeIs('cancellations'), fn ($query) => $query->where('status', BookingStatus::CancellationPending))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['from'] ?? null, fn ($query, $date) => $query->where('starts_at', '>=', CampusTime::fromLocal($date)))
            ->when($filters['to'] ?? null, fn ($query, $date) => $query->where('starts_at', '<', CampusTime::fromLocal($date.' +1 day')));

        return view('bookings.index', ['bookings' => $records->latest('id')->paginate(15)->withQueryString()]);
    }

    public function create()
    {
        Gate::authorize('create', Booking::class);

        return view('bookings.create', ['rooms' => Room::availableFacilities()->with('building')->orderBy('name')->get()]);
    }

    public function store(BookingRequest $request, BookingService $service)
    {
        $booking = $service->submit($request->user(), $request->validated());

        return to_route('bookings.show', $booking)->with('message', 'Pengajuan berhasil dikirim.');
    }

    public function show(Booking $booking)
    {
        Gate::authorize('view', $booking);

        return view('bookings.show', ['booking' => $booking->load('room.building', 'user', 'histories')]);
    }

    public function mutate(BookingRequest $request, Booking $booking, BookingService $service)
    {
        $approve = $request->validated('decision') === 'approve';
        $note = $request->validated('note');

        match ($request->route()->getName()) {
            'bookings.cancel' => $service->requestCancellation($request->user(), $booking, $note),
            'bookings.decide' => $service->decide($request->user(), $booking, $approve, $note),
            'cancellations.decide' => $service->decideCancellation($request->user(), $booking, $approve, $note),
        };

        return to_route('bookings.show', $booking)->with('message', 'Perubahan berhasil disimpan.');
    }
}
