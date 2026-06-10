<?php

use App\Http\Controllers\api\LinkController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::apiResource('links', LinkController::class);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
