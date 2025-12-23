<?php

namespace App\Http\Controllers;

use App\Services\StockService;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('categories')->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image',
            'categories' => 'nullable|array',
            'categories.*' => 'integer|exists:categories,id'
        ]);

        $data = $request->only('name', 'quantity');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);
        $product->categories()->sync($request->input('categories', []));

        return redirect()->route('products.index')->with('success', 'Product created.');
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image',
            'categories' => 'nullable|array',
            'categories.*' => 'integer|exists:categories,id'
        ]);

        $data = $request->only('name', 'quantity');

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);
        $product->categories()->sync($request->input('categories', []));

        return redirect()->route('products.index')->with('success', 'Product updated.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load('categories');
        return view('products.show', compact('product'));
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->categories()->detach();
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted.');
    }

    public function reduceStock(Product $product, StockService $stockService)
    {
        // Use a robust approach: prefer the explicit method, try aliases, otherwise fallback
        if (method_exists($stockService, 'decrement')) {
            $stockService->decrement($product, 1);
        } elseif (method_exists($stockService, 'decrementStock')) {
            $stockService->decrementStock($product, 1);
        } elseif (is_callable($stockService)) {
            $stockService($product, 1);
        } else {
            // fallback directly on the model
            if ($product->quantity >= 1) {
                $product->decrement('quantity', 1);
            }
        }

        return back();
    }

}
