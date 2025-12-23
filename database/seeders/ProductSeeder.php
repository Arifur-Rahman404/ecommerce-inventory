<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::firstOrCreate([
            'name' => 'Test Product'
        ], [
            'quantity' => 5
        ]);

        $product->categories()->sync([1]);
    }
}
