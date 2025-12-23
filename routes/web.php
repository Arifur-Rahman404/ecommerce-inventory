<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;


Route::get('/', function () {
    return view('welcome');
});

Route::resource('products', ProductController::class);

// simple endpoint to decrement stock for a product (uses App\Services\StockService)
Route::post('products/{product}/reduce', [ProductController::class, 'reduceStock'])->name('products.reduce');
// debug GET endpoint (no CSRF) to quickly check stock decrement during development
Route::get('products/{product}/reduce-debug', function (App\Models\Product $product, App\Services\StockService $stockService) {
    $stockService->decrement($product, 1);
    return response()->json(['quantity' => $product->fresh()->quantity]);
})->name('products.reduce.debug');

