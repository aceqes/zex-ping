<?php

use App\Http\Controllers\PingController;
use Illuminate\Support\Facades\Route;

Route::post('/ping', [PingController::class, 'store']);
