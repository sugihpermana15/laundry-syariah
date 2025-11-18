<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;

/*
|----------------------------------------------------------------------
| Web Routes
|----------------------------------------------------------------------
*/

// Rute untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
});

// Rute untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {
    // Tampilan awal: jika user, arahkan ke booking.create
    Route::get('/', function () {
        if (\Illuminate\Support\Facades\Auth::user() && \Illuminate\Support\Facades\Auth::user()->role === 'user') {
            return redirect()->route('booking.create');
        }
        return app(DashboardController::class)->index();
    })->name('index');

    // Profil pengguna
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::post('/update', [ProfileController::class, 'update'])->name('update');
        Route::post('/change-password', [ProfileController::class, 'changePassword'])->name('changePassword');
    });

    // Logout
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Rute untuk Booking
    Route::middleware('role:admin,user,karyawan')
        ->prefix('booking')
        ->name('booking.')
        ->group(function () {
            Route::get('/', [BookingController::class, 'create'])->name('create');
            Route::post('/store', [BookingController::class, 'store'])->name('store');
            Route::get('/success/{id}', [BookingController::class, 'success'])->name('success');
            Route::get('/track', [BookingController::class, 'track'])->name('track');
            Route::get('list', [BookingController::class, 'list'])->name('list');
            Route::get('edit/{id}', [BookingController::class, 'edit'])->name('edit');
            Route::post('update/{id}', [BookingController::class, 'update'])->name('update');
            Route::delete('delete/{id}', [BookingController::class, 'destroy'])->name('delete');
            Route::get('invoice/{id}', [BookingController::class, 'invoice'])->name('invoice');
        });

    // Laundry room card for admin & karyawan
    Route::middleware('role:admin,karyawan')->group(function () {
        Route::get('/laundry-room', [BookingController::class, 'laundryRoom'])->name('laundry.room');
        Route::post('/booking/{id}/status-update', [BookingController::class, 'updateStatus'])->name('booking.status.update');

        // Riwayat Transaksi (Transaction History)
        Route::get('/transaction-history', [\App\Http\Controllers\TransactionHistoryController::class, 'index'])->name('transaction.history');
    });
});

// Rute untuk Admin (misal jika diperlukan nanti)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', App\Http\Controllers\UserController::class);
    Route::get('booking-destroy', [BookingController::class, 'destroyHistory'])->name('booking.destroy.history');
    Route::post('booking-restore/{id}', [BookingController::class, 'restore'])->name('booking.restore');
});
