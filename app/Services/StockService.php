<?php

namespace App\Services;

use App\Models\Product;

class StockService
{
    public function __construct()
    {
        // reserved for dependency injection if needed later
    }

    /**
     * Decrement the product quantity by given amount.
     */
    public function decrement(Product $product, int $qty)
    {
        if ($product->quantity >= $qty) {
            $product->quantity -= $qty;
            $product->save();
        }
    }

    /**
     * Backwards-compatible alias in case of autoload/case oddities.
     */
    public function decrementStock(Product $product, int $qty)
    {
        return $this->decrement($product, $qty);
    }

    /**
     * Allow the service to be invoked directly: (new StockService())($product, 1)
     */
    public function __invoke(Product $product, int $qty)
    {
        return $this->decrement($product, $qty);
    }
}
