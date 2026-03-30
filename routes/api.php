<?php

use App\Http\Controllers\UtilityController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function() {
    Route::get('/users', [UtilityController::class, 'users']);
});
