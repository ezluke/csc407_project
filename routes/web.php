<?php

use App\Http\Controllers\DonationController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PeopleController;
use App\Http\Controllers\PersonController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('people.index');
})->name('home');

Route::get('/people', [PeopleController::class, 'index'])->name('people.index');
Route::get('/people/{contact}', [PersonController::class, 'show'])->name('people.show');

Route::get('/people/{contact}/register', [EventController::class, 'create'])->name('events.create');
Route::post('/people/{contact}/register', [EventController::class, 'store'])->name('events.store');
Route::get('/people/{contact}/donate', [DonationController::class, 'create'])->name('donations.create');
Route::post('/people/{contact}/donate', [DonationController::class, 'store'])->name('donations.store');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/donations', [DonationController::class, 'index'])->name('donations.index');
