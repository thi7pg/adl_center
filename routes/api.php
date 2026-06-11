<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\InstrumentController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\AssignmentController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\SongController;

// Public routes
Route::post('register', [AuthController::class, 'register']);
Route::post('login',    [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me',      [AuthController::class, 'me']);

    Route::apiResource('members',     MemberController::class);
    Route::apiResource('instruments', InstrumentController::class);
    Route::apiResource('services',    ServiceController::class);
    Route::apiResource('assignments', AssignmentController::class);
    Route::apiResource('attendances', AttendanceController::class);
    Route::apiResource('songs',       SongController::class);

    Route::post('members/{member}/instruments', [InstrumentController::class, 'attachToMember']);
    Route::post('services/{service}/songs',   [SongController::class, 'attachToService']);
});