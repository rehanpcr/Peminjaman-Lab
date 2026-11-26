<?php

namespace App\Services;

use App\Models\BlockedSchedule;
use App\Models\Building;
use App\Models\Room;
use App\Models\User;
use App\Support\CampusTime;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FacilityService
{
    public function __construct(private AvailabilityService $availability, private AuditLogService $audit) {}

    public function building(User $actor, Building $building, array $data): void
    {
        DB::transaction(function () use ($actor, $building, $data) {
            if ($building->exists) {
                $building = Building::query()->lockForUpdate()->findOrFail($building->id);
                if (! $data['active']) {
                    foreach ($building->rooms()->orderBy('id')->lockForUpdate()->get() as $room) {
                        $this->assertNoFutureBookings($room);
                    }
                }
            }
            $building->fill($data)->save();
            $this->audit->record('building.saved', $actor, $building);
        }, 5);
    }

    public function room(User $actor, Room $room, array $data): void
    {
        DB::transaction(function () use ($actor, $room, $data) {
            Building::query()->lockForUpdate()->findOrFail($data['building_id']);
            if ($room->exists) {
                $room = $this->availability->lockRoom($room->id);
                if (! $data['active'] || (int) $data['building_id'] !== $room->building_id) {
                    $this->assertNoFutureBookings($room);
                }
                if ($room->bookings()->blocking()->where('ends_at', '>', now())
                    ->where('participants', '>', $data['capacity'])->lockForUpdate()->first(['id'])) {
                    throw ValidationException::withMessages(['capacity' => 'Kapasitas diperlukan untuk peminjaman aktif.']);
                }
            }
            $room->fill($data)->save();
            $this->audit->record('room.saved', $actor, $room);
        }, 5);
    }

    public function block(User $actor, BlockedSchedule $block, array $data): void
    {
        DB::transaction(function () use ($actor, $block, $data) {
            $roomIds = array_unique(array_map('intval', array_filter([$block->room_id, $data['room_id']])));
            sort($roomIds);
            $rooms = [];
            foreach ($roomIds as $id) {
                $rooms[$id] = $this->availability->lockRoom($id);
            }

            if ($block->exists) {
                $block = $this->reloadBlock($block);
            }
            $room = $rooms[$data['room_id']];
            $start = CampusTime::fromLocal($data['starts_at']);
            $end = CampusTime::fromLocal($data['ends_at']);
            if ($start->year < 1000 || $end->lte($start) || ! $this->availability->isActive($room)
                || $this->availability->conflicts($room, $start, $end, $block->id)) {
                throw ValidationException::withMessages(['starts_at' => 'Jadwal blokir bertabrakan atau fasilitas nonaktif.']);
            }

            $block->fill(array_replace($data, ['starts_at' => $start, 'ends_at' => $end]))->save();
            $this->audit->record('schedule.saved', $actor, $block);
        }, 5);
    }

    public function removeBlock(User $actor, BlockedSchedule $block): void
    {
        DB::transaction(function () use ($actor, $block) {
            $this->availability->lockRoom($block->room_id);
            $block = $this->reloadBlock($block);
            $this->audit->record('schedule.removed', $actor, $block);
            $block->delete();
        }, 5);
    }

    private function reloadBlock(BlockedSchedule $block): BlockedSchedule
    {
        $current = BlockedSchedule::query()->lockForUpdate()->findOrFail($block->id);
        if ($current->room_id !== $block->room_id) {
            throw ValidationException::withMessages(['room_id' => 'Jadwal berubah. Muat ulang dan coba kembali.']);
        }

        return $current;
    }

    private function assertNoFutureBookings(Room $room): void
    {
        if ($room->bookings()->blocking()->where('ends_at', '>', now())->lockForUpdate()->first(['id'])) {
            throw ValidationException::withMessages(['active' => 'Fasilitas memiliki peminjaman aktif.']);
        }
    }
}
