<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GeocalizacionController;

Route::apiResource('geocalizaciones', GeocalizacionController::class);
