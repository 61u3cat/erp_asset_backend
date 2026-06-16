<?php

use App\Http\Controllers\Api\CategoryController;
use Illuminate\Support\Facades\Route;

Route::apiResource('categories', CategoryController::class);

Route::get(
    '/categories/tree',
    [CategoryController::class, 'tree']
);
Route::apiResource(
    'categories',
    CategoryController::class
);
