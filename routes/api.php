<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EligibleUser;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(EligibleUser::class)->group(function () {
    Route::post('/users/login', [App\Http\Controllers\UserController::class, 'login']);
});
    
Route::post('/pictures', [App\Http\Controllers\PicturesController::class, 'UploadPicture'])
    ->middleware(App\Http\Middleware\ApiAuthMiddleware::class);
