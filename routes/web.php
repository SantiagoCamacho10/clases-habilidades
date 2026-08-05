<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Admin\ActivityController as AdminActivityController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\ScheduleController as AdminScheduleController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('activities.index');
});

Route::get('/actividades', [ActivityController::class, 'index'])->name('activities.index');
Route::get('/actividades/{activity}', [ActivityController::class, 'show'])->name('activities.show');

Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('reservations.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('activities', AdminActivityController::class)->except(['show']);
    Route::resource('activities.schedules', AdminScheduleController::class)->except(['show']);
    Route::get('reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
    Route::get('reservations/{reservation}/edit', [AdminReservationController::class, 'edit'])->name('reservations.edit');
    Route::put('reservations/{reservation}', [AdminReservationController::class, 'update'])->name('reservations.update');
    Route::delete('reservations/{reservation}', [AdminReservationController::class, 'destroy'])->name('reservations.destroy');
    Route::get('users', [AdminUserController::class, 'index'])->name('users.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/mis-reservas', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/historial', [ReservationController::class, 'history'])->name('reservations.history');
    Route::get('/actividades/{activity}/reservar', [ReservationController::class, 'create'])->name('reservations.create');
    Route::post('/actividades/{activity}/reservar', [ReservationController::class, 'store'])->name('reservations.store');
    Route::get('/mis-reservas/{reservation}/editar', [ReservationController::class, 'edit'])->name('reservations.edit');
    Route::put('/mis-reservas/{reservation}', [ReservationController::class, 'update'])->name('reservations.update');
    Route::delete('/mis-reservas/{reservation}', [ReservationController::class, 'destroy'])->name('reservations.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
