<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\BarangayController;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\ElectionController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::post('login', [AuthController::class, 'login']);
Route::post('register', [AuthController::class, 'register']);
Route::post('admin/login', [AuthController::class, 'adminLogin']);

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // ========================
    // Resident Routes
    // ========================
    Route::prefix('resident')->group(function () {
        Route::get('me', [ResidentController::class, 'me']);
        Route::post('vote', [VoteController::class, 'castVote']);
        Route::get('votes', [VoteController::class, 'myVotes']);
    });

    // ========================
    // Admin Routes
    // ========================
    Route::prefix('admin')->group(function () {
        Route::get('residents', [ResidentController::class, 'index']);
        Route::get('residents/{resident}', [ResidentController::class, 'show']);
        Route::put('residents/{resident}', [ResidentController::class, 'update']);
        Route::delete('residents/{resident}', [ResidentController::class, 'destroy']);

        Route::apiResource('cities', CityController::class);
        Route::apiResource('barangays', BarangayController::class);
        Route::apiResource('positions', PositionController::class);
        Route::apiResource('candidates', CandidateController::class);
        Route::apiResource('elections', ElectionController::class);
        Route::apiResource('admins', AdminUserController::class);

        // Admin vote tally (new)
        Route::get('tally/national', [VoteController::class, 'tallyNational']);
        Route::get('tally/city', [VoteController::class, 'tallyCity']);
        Route::get('tally/barangay', [VoteController::class, 'tallyBarangay']);

    });
});
