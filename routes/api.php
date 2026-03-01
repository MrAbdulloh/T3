<?php

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SmsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('projects')->group(function () {
    Route::get('/', [ProjectController::class, 'index']);
    Route::get('/{project}', [ProjectController::class, 'show']);
    Route::post('/', [ProjectController::class, 'store']);
    Route::put('/{project}', [ProjectController::class, 'update']);
    Route::delete('/{project}', [ProjectController::class, 'destroy']);
});

Route::post('/sms/send', [SmsController::class, 'send']);

Route::prefix('sms')->group(function () {
    Route::get('/history', [SmsController::class, 'history']);
    Route::get('/{sms}', [SmsController::class, 'show']);
});
