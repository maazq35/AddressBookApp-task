<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\AddressController;

Route::group(['middleware' => 'api', 'prefix' => 'auth'], function ($router) {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
    Route::post('me', [AuthController::class, 'me']);
    
});

// Route::post('hello-login', [AuthController::class, 'login']);



Route::group(['middleware' => 'auth:api'], function ($router) {
    Route::apiResource('addresses', AddressController::class);
    Route::patch('addresses/{address}/set-default-from', [AddressController::class, 'setDefaultFrom']);
    Route::patch('addresses/{address}/set-default-to', [AddressController::class, 'setDefaultTo']);
});
