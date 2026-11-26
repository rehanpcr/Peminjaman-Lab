<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\BlockedSchedule;
use App\Models\Booking;
use App\Models\Building;
use App\Models\User;
use App\Services\AvailabilityService;
use App\Services\BookingService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Process\Process;
use Tests\TestCase;

class RoomConcurrencyTest extends TestCase
{
    public function test_two_approvals_serialize_for_the_same_room(): void
    {
        $this->race('approve');
    }

    public function test_booking_approval_and_schedule_block_serialize_for_the_same_room(): void
    {
        $this->race('block');
    }

    private function race(string $operation): void
    {
        if (DB::getDriverName() !== 'mysql' || ! str_ends_with(DB::getDatabaseName(), '_test')) {
            $this->markTestSkipped('Requires a disposable MySQL database ending in _test.');
        }
        Artisan::call('migrate:fresh');

        $admin = User::factory()->create([
            'role' => UserRole::Admin, 'two_factor_secret' => encrypt('synthetic-test-material'),
            'two_factor_confirmed_at' => now(),
        ]);
        $room = Building::create(['name' => 'Gedung Sintetis', 'code' => 'TEST'])->rooms()->create([
            'name' => 'Ruang Uji', 'code' => 'ROOM', 'floor' => '2', 'type' => 'ruang', 'capacity' => 20,
        ]);
        $day = today('Asia/Jakarta')->addDay();
        $data = ['room_id' => $room->id, 'starts_at' => $day->copy()->setTime(9, 0)->format('Y-m-d\TH:i'),
            'ends_at' => $day->copy()->setTime(10, 0)->format('Y-m-d\TH:i'), 'participants' => 5, 'purpose' => 'Uji'];
        $first = app(BookingService::class)->submit(User::factory()->create(), $data);
        $second = $operation === 'approve' ? app(BookingService::class)->submit(User::factory()->create(), $data) : $first;
        $workers = [$this->worker('approve', $admin, $first), $this->worker($operation, $admin, $second)];

        try {
            DB::beginTransaction();
            try {
                app(AvailabilityService::class)->lockRoom($room->id);
                foreach ($workers as $worker) {
                    $worker->start();
                }
                foreach ($workers as $worker) {
                    $this->assertTrue($worker->waitUntil(fn ($type, $output) => str_contains($output, 'ready')), $worker->getErrorOutput());
                    $this->assertTrue($worker->isRunning());
                }
            } finally {
                DB::commit();
            }

            $outcomes = [];
            foreach ($workers as $worker) {
                $this->assertSame(0, $worker->wait(), $worker->getErrorOutput());
                $outcomes[] = trim(str_replace('ready', '', $worker->getOutput()));
            }
            $this->assertEqualsCanonicalizing(['committed', 'conflict'], $outcomes);
            $this->assertSame(1, Booking::blocking()->count() + BlockedSchedule::count());
        } finally {
            foreach ($workers as $worker) {
                $worker->stop();
            }
            Artisan::call('migrate:reset');
        }
    }

    private function worker(string $operation, User $admin, Booking $booking): Process
    {
        $database = config('database.connections.mysql');

        return new Process([PHP_BINARY, base_path('tests/Fixtures/room-race-worker.php'), $operation, $admin->id, $booking->id],
            base_path(), [
                'APP_ENV' => 'testing', 'APP_KEY' => config('app.key'), 'DB_CONNECTION' => 'mysql',
                'DB_HOST' => $database['host'], 'DB_PORT' => $database['port'], 'DB_DATABASE' => $database['database'],
                'DB_USERNAME' => $database['username'], 'DB_PASSWORD' => $database['password'], 'DB_URL' => '',
            ], timeout: 15);
    }
}
