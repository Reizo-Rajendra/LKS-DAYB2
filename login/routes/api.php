<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;


Route::middleware(["authaja"])->group(function () {
    Route::get('/user', [AuthController::class,'getMe']);
    Route::post('/logout', [AuthController::class,'logout']);
});

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class,'login']);
Route::patch('/reset', [AuthController::class, 'updatePassword']);