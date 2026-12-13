<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ItemController;

Route::middleware('throttle:api')->group(function () {

    // API daftar produk
    Route::get('/items', [ItemController::class, 'index'])
        ->name('api.items.index');

    // API detail produk
    Route::get('/items/{item}', [ItemController::class, 'show'])
        ->name('api.items.show');

});