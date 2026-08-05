<?php

use App\Http\Controllers\Api\ReservationApiController;
use App\Http\Controllers\Api\ScheduleApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/schedules', [ScheduleApiController::class, 'index']);
    Route::get('/schedules/{schedule}', [ScheduleApiController::class, 'show']);

    Route::get('/reservations', [ReservationApiController::class, 'index']);
    Route::post('/reservations', [ReservationApiController::class, 'store']);
    Route::get('/reservations/{reservation}', [ReservationApiController::class, 'show']);
    Route::put('/reservations/{reservation}', [ReservationApiController::class, 'update']);
    Route::patch('/reservations/{reservation}/reschedule', [ReservationApiController::class, 'reschedule']);
    Route::delete('/reservations/{reservation}', [ReservationApiController::class, 'destroy']);
});
