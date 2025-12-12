<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OperatorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ServiceController;
use App\Models\Service;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Route Breeze untuk login/register/forgot/verify berada di file auth.php.
| Kita hanya menambahkan route aplikasi reservasi di sini.
|
*/

/* -----------------------------
   Halaman Utama
------------------------------*/
Route::get('/', function () {
    return view('welcome');
});

/* -----------------------------
   Dashboard umum setelah login + verifikasi email
------------------------------*/
Route::get('/dashboard', function () {
    $services = Service::all();
    return view('dashboard', compact('services'));
})->middleware(['auth', 'verified'])->name('dashboard');

/* -----------------------------
   Profile (opsional)
------------------------------*/
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/* -----------------------------
   User (Pemesan Layanan)
------------------------------*/
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/services', [ServiceController::class, 'index'])
        ->name('services.index');

    Route::get('/bookings', [BookingController::class,'index'])
        ->name('bookings.index');

    Route::get('/bookings/create', [BookingController::class,'create'])
        ->name('bookings.create');

    Route::post('/bookings', [BookingController::class,'store'])
        ->name('bookings.store');
});

/* -----------------------------
   Admin
------------------------------*/
Route::prefix('admin')
      ->middleware(['auth', 'verified', 'role:admin'])
      ->group(function () {

    Route::get('/dashboard', [AdminController::class,'dashboard'])
        ->name('admin.dashboard');

    Route::post('/bookings/{id}/confirm', [AdminController::class,'confirm'])
        ->name('admin.bookings.confirm');

    Route::post('/bookings/{id}/cancel', [AdminController::class,'cancel'])
        ->name('admin.bookings.cancel');
});

/* -----------------------------
   Operator
------------------------------*/
Route::prefix('operator')
      ->middleware(['auth', 'verified', 'role:operator'])
      ->group(function () {

    Route::get('/dashboard', [OperatorController::class,'dashboard'])
        ->name('operator.dashboard');

    Route::post('/bookings/{id}/start', [OperatorController::class,'startWork'])
        ->name('operator.bookings.start');

    Route::post('/bookings/{id}/finish', [OperatorController::class,'finishWork'])
        ->name('operator.bookings.finish');
});

/* -----------------------------
   Route Breeze (auth routes)
------------------------------*/
require __DIR__.'/auth.php';

/**
 * =============== KALENDER JADWAL ===============
 */
Route::get('/bookings/calendar', [BookingController::class,'calendar'])
    ->middleware(['auth','verified'])
    ->name('bookings.calendar');


/**
 * =============== PEMBAYARAN ===============
 */
Route::get('/bookings/{id}/pay', [BookingController::class,'showPayForm'])
    ->middleware(['auth','verified'])
    ->name('bookings.pay.form');

Route::post('/bookings/{id}/pay', [BookingController::class,'pay'])
    ->middleware(['auth','verified'])
    ->name('bookings.pay');


/**
 * =============== LAPORAN RESERVASI ===============
 */
Route::get('/admin/report/bookings', [AdminController::class,'report'])
    ->middleware(['auth','verified','role:admin'])
    ->name('admin.report.bookings');
