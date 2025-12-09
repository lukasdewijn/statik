<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;

Route::get('/', function () {
    return redirect()->route('reservation.index');
});

Route::get('/reservation', [ReservationController::class, 'index'])
    ->name('reservation.index');

Route::get('/reservation/create', [ReservationController::class, 'create'])
    ->name('reservation.create');

Route::post('/reservation', [ReservationController::class, 'store'])
    ->name('reservation.store');

Route::get('/reservation/success/{id}', [ReservationController::class, 'success'])
    ->name('reservation.success');

