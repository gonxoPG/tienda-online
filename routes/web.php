<?php

use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-productos', function () {
    return Product::with('category:id,name,slug')
        ->orderBy('name')
        ->get();
});
