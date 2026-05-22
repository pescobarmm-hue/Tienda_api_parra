<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoriesController;
use App\Http\Controllers\Api\ClientsController;
use App\Http\Controllers\Api\OrdersController;
use App\Http\Controllers\Api\ProductsController;


Route::apiResource('categories', CategoriesController::class);
Route::apiResource('clients',    ClientsController::class);
Route::apiResource('products',   ProductsController::class);
Route::apiResource('orders',     OrdersController::class);
