<?php

use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/conversations/{id}/messages', [MessageController::class, 'index']); // fetch messages
Route::post('/conversations/{id}/messages', [MessageController::class, 'store']); // send message
Route::post('/conversations/{id}/read', [MessageController::class, 'markAsRead']); // mark as read

require __DIR__ . '/auth.php';
