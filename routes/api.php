<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FaskesController;
use App\Http\Controllers\Api\WilayahController;
use App\Http\Controllers\Api\FaskesRequestController;

Route::get('/faskes', [FaskesController::class, 'index']);
Route::get('/faskes/{id}', [FaskesController::class, 'show']);

Route::get('/wilayah', [WilayahController::class, 'index']);

Route::post('/faskes-requests', [FaskesRequestController::class, 'store']);
Route::get('/faskes-requests/{id}', [FaskesRequestController::class, 'show']);