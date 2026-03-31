<?php

use App\Http\Controllers\ApiCategoryController;
use App\Http\Controllers\ApiFormationController;
use Illuminate\Support\Facades\Route;

Route::get('/categories', [ApiCategoryController::class, 'index']);
Route::get('/formations', [ApiFormationController::class, 'index']);
Route::get('/formations/{formation}', [ApiFormationController::class, 'show']);
