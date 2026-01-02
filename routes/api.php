<?php

use App\Http\Controllers\api\Products\ProductsController;
use Illuminate\Support\Facades\Route;


Route::apiResource('products', ProductsController::class);
