<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GuestController;
use App\Http\Controllers\Api\AdminController;

// Public routes
Route::post('/guests', [GuestController::class, 'store']);

// Admin routes (nanti bisa ditambah middleware auth)
Route::prefix('admin')->group(function () {
    Route::get('/guests', [AdminController::class, 'index']);
    Route::patch('/guests/{id}/toggle-visibility', [AdminController::class, 'toggleVisibility']);
    Route::delete('/guests/{id}', [AdminController::class, 'destroy']);
});