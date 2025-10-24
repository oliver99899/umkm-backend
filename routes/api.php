<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('api')->group(function () {
    Route::get('/test', function () {
        return response()->json([
            ['id' => 1, 'nama' => 'Produk A', 'harga' => 15000],
            ['id' => 2, 'nama' => 'Produk B', 'harga' => 25000],
        ]);
    });
});
