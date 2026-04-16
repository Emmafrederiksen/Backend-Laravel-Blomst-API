<?php

use App\Http\Controllers\FlowerController;
use App\Http\Controllers\CategoryController;

Route::apiResource('flowers', FlowerController::class);

Route::apiResource('categories', CategoryController::class);
