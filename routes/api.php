<?php

use App\Http\Middleware\DecryptRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(DecryptRequest::class)->group(function () {
    Route::apiResource('posts', App\Http\Controllers\PostController::class);
});
