<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\KomplainApiController;

Route::get('/komplain', [KomplainApiController::class, 'index']);