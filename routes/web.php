<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
})->name('landing');

// Route for homepage
Route::get('/homepage', function () {
    return view('homepage'); // resources/views/homepage.blade.php
})->name('homepage');

// Route for Lost Something page
Route::get('/lost_items', function () {
    return view('lost_items'); // resources/views/lost.blade.php
})->name('lost_items');

// Route for Found Something page
Route::get('/found_items', function () {
    return view('found_items'); // resources/views/found.blade.php
})->name('found_items');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
