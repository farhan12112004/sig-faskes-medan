<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FaskesController;
use App\Http\Controllers\Api\WilayahController;

Route::apiResource('faskes', FaskesController::class);
Route::get('/wilayah', [WilayahController::class, 'index']);