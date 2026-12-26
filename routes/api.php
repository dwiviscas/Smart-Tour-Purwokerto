<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\KomplainApiController;

Route::get('/komplain', [KomplainApiController::class, 'index']);
Route::get('/komplain/{id}', [KomplainApiController::class, 'show']);
use App\Http\Controllers\Api\ReservasiApiController;

Route::get('/reservasi', [ReservasiApiController::class, 'index']);
Route::get('/reservasi/{id}', [ReservasiApiController::class, 'show']);