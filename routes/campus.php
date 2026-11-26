<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CampusController;
use App\Http\Controllers\MasterDataController;
use App\Models\BlockedSchedule;
use App\Models\Building;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', [CampusController::class, 'landing'])->name('home');

Route::middleware(['auth', 'auth.session'])->group(function () {
    Route::get('/keamanan', [AccountController::class, 'security'])->name('security');
    Route::get('/keamanan/enrollment', [AccountController::class, 'enrollment'])
        ->middleware(['password.confirm', 'throttle:10,1'])->name('security.enrollment');

    Route::middleware('confirmed.admin')->group(function () {
        Route::get('/dashboard', [CampusController::class, 'dashboard'])->name('dashboard');
        Route::get('/fasilitas', [CampusController::class, 'catalog'])->middleware('throttle:campus-search')->name('catalog');
        Route::get('/kalender', [CampusController::class, 'calendar'])->name('calendar');
        Route::get('/kalender/events', [CampusController::class, 'events'])->middleware('throttle:campus-search')->name('calendar.events');
        Route::get('/peminjaman', [BookingController::class, 'index'])->name('bookings.index');
        Route::get('/peminjaman/baru', [BookingController::class, 'create'])->name('bookings.create');
        Route::post('/peminjaman', [BookingController::class, 'store'])->middleware('throttle:booking-submit')->name('bookings.store');
        Route::get('/peminjaman/{booking}', [BookingController::class, 'show'])->name('bookings.show');
        Route::post('/peminjaman/{booking}/pembatalan', [BookingController::class, 'mutate'])
            ->middleware('throttle:booking-cancel')->name('bookings.cancel');
        Route::get('/profil', [AccountController::class, 'profile'])->name('profile');
        Route::patch('/profil', [AccountController::class, 'update'])->middleware('throttle:10,1')->name('profile.update');
        Route::get('/notifikasi', [AccountController::class, 'notifications'])->name('notifications');
        Route::post('/notifikasi/{notification}', [AccountController::class, 'read'])->whereUuid('notification')->name('notifications.read');

        Route::prefix('admin')->middleware('can:admin')->group(function () {
            Route::get('/pembatalan', [BookingController::class, 'index'])->name('cancellations');
            Route::post('/peminjaman/{booking}/keputusan', [BookingController::class, 'mutate'])->name('bookings.decide');
            Route::post('/pembatalan/{booking}/keputusan', [BookingController::class, 'mutate'])->name('cancellations.decide');
            Route::get('/laporan', [CampusController::class, 'report'])->name('reports');
            Route::get('/audit', [CampusController::class, 'audit'])->name('audit');

            Route::bind('record', function ($id, $route) {
                $model = match ($route->defaults['resource']) {
                    'buildings' => Building::class,
                    'rooms' => Room::class,
                    'blocks' => BlockedSchedule::class,
                };

                return $model::findOrFail($id);
            });

            foreach (['buildings' => 'gedung', 'rooms' => 'ruangan', 'blocks' => 'blokir', 'accounts' => 'pengguna'] as $resource => $path) {
                $parameter = $resource === 'accounts' ? '{account}' : '{record}';
                $route = 'admin.'.$resource;
                Route::get($path, [MasterDataController::class, 'index'])->defaults('resource', $resource)->name($route.'.index');
                Route::get($path.'/baru', [MasterDataController::class, 'form'])->defaults('resource', $resource)->name($route.'.create');
                Route::post($path, [MasterDataController::class, 'save'])->defaults('resource', $resource)->name($route.'.store');
                Route::get($path.'/'.$parameter, [MasterDataController::class, 'form'])->defaults('resource', $resource)->name($route.'.edit');
                Route::patch($path.'/'.$parameter, [MasterDataController::class, 'save'])->defaults('resource', $resource)->name($route.'.update');
            }
            Route::bind('account', fn ($id) => User::findOrFail($id));
            Route::delete('blokir/{block}', [MasterDataController::class, 'removeBlock'])->name('admin.blocks.destroy');
            Route::post('pengguna/{account}/reset', [MasterDataController::class, 'reset'])->middleware('throttle:admin-reset')->name('admin.accounts.reset');
        });
    });
});
