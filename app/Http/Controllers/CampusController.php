<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Models\AuditLog;
use App\Models\BlockedSchedule;
use App\Models\Booking;
use App\Models\Building;
use App\Models\Room;
use App\Services\AvailabilityService;
use App\Support\CampusTime;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CampusController extends Controller
{
    public function landing()
    {
        return view('landing', ['rooms' => Room::availableFacilities()->with('building')->orderBy('name')->limit(6)->get()]);
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();
        $admin = $user->isAdmin();
        $query = Booking::query()->when(! $admin, fn ($query) => $query->whereBelongsTo($user));
        $counts = $this->counts($query);
        $today = (clone $query)->blocking()->where('starts_at', '<', CampusTime::dayStart(1))
            ->where('ends_at', '>', CampusTime::dayStart())->with('room')->orderBy('starts_at')->limit(6)->get();
        $upcoming = (clone $query)->whereIn('status', [BookingStatus::Pending, BookingStatus::Approved, BookingStatus::CancellationPending])
            ->where('starts_at', '>', now())->with('room')->orderBy('starts_at')->limit(6)->get();
        $latest = (clone $query)->with('room')->latest('id')->limit(6)->get();
        $months = collect(range(5, 0))->map(fn ($offset) => today(CampusTime::ZONE)->startOfMonth()->subMonths($offset));
        $trend = $admin ? $months->mapWithKeys(fn ($month) => [
            $month->format('M Y') => Booking::where('created_at', '>=', $month->copy()->utc())->where('created_at', '<', $month->copy()->addMonth()->utc())->count(),
        ]) : [];
        $popular = $admin ? Room::withCount(['bookings as times_used' => fn ($query) => $query->blocking()->where('ends_at', '<=', now())])
            ->orderByDesc('times_used')->orderBy('name')->limit(5)->get() : [];
        $activities = $admin ? AuditLog::whereNotNull('actor_id')->latest('id')->limit(5)->get() : [];
        $notifications = $user->notifications()->limit(4)->get();
        $activeRooms = $admin ? Room::availableFacilities()->count() : 0;

        return view('dashboard', compact('admin', 'counts', 'today', 'upcoming', 'latest', 'trend', 'popular', 'activities', 'notifications', 'activeRooms'));
    }

    public function catalog(Request $request, AvailabilityService $availability)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:120', 'building_id' => 'nullable|integer',
            'type' => 'nullable|in:ruang,laboratorium', 'capacity' => 'nullable|integer|min:1',
            'date' => 'nullable|required_with:start,end|date_format:Y-m-d',
            'start' => 'nullable|required_with:date,end|date_format:H:i',
            'end' => 'nullable|required_with:date,start|date_format:H:i|after:start',
        ]);
        $rooms = Room::availableFacilities()->with('building')
            ->when($filters['q'] ?? null, fn ($query, $search) => $query->whereLike('name', '%'.$search.'%'))
            ->when($filters['building_id'] ?? null, fn ($query, $id) => $query->where('building_id', $id))
            ->when($filters['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->when($filters['capacity'] ?? null, fn ($query, $capacity) => $query->where('capacity', '>=', $capacity));
        if (isset($filters['date'], $filters['start'], $filters['end'])) {
            $start = CampusTime::fromLocal($filters['date'].' '.$filters['start']);
            $end = CampusTime::fromLocal($filters['date'].' '.$filters['end']);
            $rooms->whereDoesntHave('bookings', fn ($query) => $availability->overlapping($query->blocking(), $start, $end))
                ->whereDoesntHave('blocks', fn ($query) => $availability->overlapping($query, $start, $end));
        }

        return view('catalog', ['rooms' => $rooms->orderBy('name')->paginate(12)->withQueryString(),
            'buildings' => Building::where('active', true)->orderBy('name')->get()]);
    }

    public function calendar()
    {
        return view('calendar', ['rooms' => Room::availableFacilities()->orderBy('name')->get()]);
    }

    public function events(Request $request, AvailabilityService $availability)
    {
        $data = $request->validate([
            'start' => 'required|date_format:Y-m-d\TH:i:sP', 'end' => 'required|date_format:Y-m-d\TH:i:sP|after:start',
            'room_id' => 'nullable|integer',
        ]);
        $start = Carbon::parse($data['start'])->utc();
        $end = Carbon::parse($data['end'])->utc();
        abort_if($start->diffInDays($end) > 45, 422);
        $bookings = $availability->overlapping(Booking::blocking(), $start, $end)
            ->whereHas('room', fn ($rooms) => $rooms->availableFacilities())->with('room');
        $blocks = $availability->overlapping(BlockedSchedule::query(), $start, $end)
            ->whereHas('room', fn ($rooms) => $rooms->availableFacilities())->with('room');
        $results = collect();
        foreach ([$bookings, $blocks] as $query) {
            $results = $results->concat($query->when($data['room_id'] ?? null, fn ($query, $id) => $query->where('room_id', $id))->get()->map(function ($item) {
                [$label, $color] = match (true) {
                    $item instanceof BlockedSchedule => ['Blokir', '#964615'],
                    $item->status === BookingStatus::CancellationPending => ['Pembatalan diproses', '#6751a0'],
                    default => ['Terpakai', '#08766d'],
                };

                return [
                    'title' => $item->room->name.' · '.$label,
                    'start' => $item->starts_at->toIso8601String(),
                    'end' => $item->ends_at->toIso8601String(),
                    'color' => $color,
                ];
            }));
        }

        return response()->json($results);
    }

    public function report(Request $request)
    {
        Gate::authorize('admin');
        $filters = $request->validate([
            'from' => 'nullable|date_format:Y-m-d', 'to' => 'nullable|date_format:Y-m-d|after_or_equal:from',
            'building_id' => 'nullable|integer', 'room_id' => 'nullable|integer',
            'type' => 'nullable|in:ruang,laboratorium', 'status' => ['nullable', Rule::enum(BookingStatus::class)],
        ]);
        $query = Booking::query()
            ->when($filters['from'] ?? null, fn ($query, $date) => $query->where('starts_at', '>=', CampusTime::fromLocal($date)))
            ->when($filters['to'] ?? null, fn ($query, $date) => $query->where('starts_at', '<', CampusTime::fromLocal($date.' +1 day')))
            ->when($filters['room_id'] ?? null, fn ($query, $id) => $query->where('room_id', $id))
            ->when($filters['building_id'] ?? null, fn ($query, $id) => $query->whereHas('room', fn ($room) => $room->where('building_id', $id)))
            ->when($filters['type'] ?? null, fn ($query, $type) => $query->whereHas('room', fn ($room) => $room->where('type', $type)))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status));
        $counts = $this->counts($query);
        $usage = (clone $query)->blocking()->selectRaw('room_id, COUNT(*) as total')
            ->groupBy('room_id')->with('room')->orderByDesc('total')->limit(10)->get();

        return view('admin.report', ['bookings' => $query->with('room', 'user')->latest('starts_at')->paginate(20)->withQueryString(),
            'counts' => $counts, 'usage' => $usage, 'buildings' => Building::orderBy('name')->get(), 'rooms' => Room::orderBy('name')->get()]);
    }

    public function audit(Request $request)
    {
        Gate::authorize('admin');
        $filters = $request->validate(['event' => 'nullable|string|max:80', 'actor_id' => 'nullable|integer|min:1',
            'from' => 'nullable|date_format:Y-m-d', 'to' => 'nullable|date_format:Y-m-d|after_or_equal:from']);
        $logs = AuditLog::query()
            ->when($filters['event'] ?? null, fn ($query, $event) => $query->where('event', $event))
            ->when($filters['actor_id'] ?? null, fn ($query, $id) => $query->where('actor_id', $id))
            ->when($filters['from'] ?? null, fn ($query, $date) => $query->where('created_at', '>=', CampusTime::fromLocal($date)))
            ->when($filters['to'] ?? null, fn ($query, $date) => $query->where('created_at', '<', CampusTime::fromLocal($date.' +1 day')));

        return view('admin.audit', ['logs' => $logs->latest('id')->paginate(25)->withQueryString()]);
    }

    private function counts($query): array
    {
        $counts = (clone $query)->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return collect(BookingStatus::cases())->mapWithKeys(fn ($status) => [$status->value => (int) ($counts[$status->value] ?? 0)])->all();
    }
}
