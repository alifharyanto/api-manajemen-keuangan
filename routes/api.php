<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SavingController;
use Illuminate\Http\Request;

Route::get('/hello', function () {
    return response()->json([
        'message' => 'Hello aku dari laravel!'
    ]);
});

Route::get('/test', function () {
    return response()->json([
        'message'=> 'hai dari api laravel test'
    ]);
});

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return response()->json($request->user());
});

Route::post('/test-post', function () {
    return response()->json([
        'status' => 'POST berhasil'
    ]);
});

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/savings', [SavingController::class, 'store']);
    Route::get('/savings', [SavingController::class, 'index']);
    Route::put('/savings/{id}', [SavingController::class, 'update']);
    Route::delete('/savings/{id}', [SavingController::class, 'destroy']);

});