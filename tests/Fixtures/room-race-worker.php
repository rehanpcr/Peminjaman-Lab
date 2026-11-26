<?php

use App\Models\BlockedSchedule;
use App\Models\Booking;
use App\Models\User;
use App\Services\BookingService;
use App\Services\FacilityService;
use App\Support\CampusTime;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Validation\ValidationException;

require dirname(__DIR__, 2).'/vendor/autoload.php';
$app = require dirname(__DIR__, 2).'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

if (! app()->environment('testing') || ! str_ends_with(config('database.connections.mysql.database'), '_test')) {
    throw new LogicException('A disposable MySQL test database is required.');
}

[$operation, $adminId, $bookingId] = array_slice($argv, 1);
$admin = User::findOrFail($adminId);
$booking = Booking::findOrFail($bookingId);
echo "ready\n";
fflush(STDOUT);

try {
    if ($operation === 'approve') {
        app(BookingService::class)->decide($admin, $booking, true, null);
    } else {
        app(FacilityService::class)->block($admin, new BlockedSchedule, [
            'room_id' => $booking->room_id,
            'starts_at' => CampusTime::display($booking->starts_at, 'Y-m-d\TH:i'),
            'ends_at' => CampusTime::display($booking->ends_at, 'Y-m-d\TH:i'),
            'reason' => 'Synthetic maintenance',
        ]);
    }
    echo "committed\n";
} catch (ValidationException $error) {
    if (! isset($error->errors()['starts_at'])) {
        throw $error;
    }
    echo "conflict\n";
}
