<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;   

Route::get('/', function () {
    return view('events.index');
});

Route::get('/events', function () {
    return view('events.index');
});

// Route::get('/events', [EventController::class, 'index'])
//     ->name('events.index');

// Route::get('/events/create', [EventController::class, 'create'])
//     ->name('events.create');

// Route::post('/events', [EventController::class, 'store'])
//     ->name('events.store');

// Route::get('/events/{id}/quota', [EventController::class, 'quota'])
//     ->whereNumber('id')
//     ->name('events.quota');

// Route::get('/events/{id}', [EventController::class, 'show'])
//     ->whereNumber('id')
//     ->name('events.show');
