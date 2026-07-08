<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

Route::post('login',[AuthController::class,'login']);
Route::post('register',[AuthController::class,'register']);

Route::get('users',[AuthController::class,'index'])->middleware('auth:api');
Route::get('me',[AuthController::class,'loggedUser']);

Route::get('logout',[AuthController::class,'logout'])->middleware('auth:api');


Route::resource('posts',PostController::class)->middleware('auth:api');
