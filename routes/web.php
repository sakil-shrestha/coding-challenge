<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('api/login',[AuthController::class,'login']);

Route::get('api/users',[AuthController::class,'index'])->middleware('auth:api');
Route::get('api/me',[AuthController::class,'loggedUser']);

Route::get('api/logout',[AuthController::class,'logout'])->middleware('auth:api');
