<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Product;
use App\Services\StockService;

class StockServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_decrement_reduces_quantity()
    {
        $product = Product::create(['name' => 'Test', 'quantity' => 5]);

        $service = new StockService();
        $service->decrement($product, 2);

        $this->assertEquals(3, $product->fresh()->quantity);
    }
}
