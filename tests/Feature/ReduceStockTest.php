<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Product;

class ReduceStockTest extends TestCase
{
    use RefreshDatabase;

    public function test_reduce_stock_route_decrements_quantity()
    {
        $product = Product::create(['name' => 'Reduce Test', 'quantity' => 3]);

        $response = $this->post(route('products.reduce', $product));

        $response->assertStatus(302); // redirect back
        $this->assertEquals(2, $product->fresh()->quantity);
    }
}
