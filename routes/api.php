<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;

// Route publik (tanpa token)
Route::post('registerUser', [AuthController::class, 'registerUser']);
Route::post('loginUser', [AuthController::class, 'loginUser']);

// GET products — hanya token dengan ability 'product-list'
Route::get('products', [ProductController::class, 'index'])
    ->middleware('auth:sanctum', 'ability:product-list');

// POST products — hanya token dengan ability 'product-store'
Route::post('products', [ProductController::class, 'store'])
    ->middleware('auth:sanctum', 'ability:product-store');
    
// Redirect jika tidak punya token
Route::get('/', function () {
    return response()->json(['status' => false, 'message' => 'akses ditolak'], 401);
})->name('login');