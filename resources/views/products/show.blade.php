<h1>{{ $product->name }}</h1>

@if (session('success'))
    <div style="color:green; margin-bottom:10px;">{{ session('success') }}</div>
@endif

@if($product->image)
    <img src="{{ asset('storage/' . $product->image) }}" width="240" style="object-fit:cover;border-radius:6px;border:1px solid #eee;margin-bottom:8px;" />
@endif

<div>
    <strong>Quantity:</strong> {{ $product->quantity }}
</div>

<div>
    <strong>Categories:</strong> {{ $product->categories->pluck('name')->join(', ') ?: '—' }}
</div>

<div style="margin-top:10px; display:flex; gap:8px;">
    <a href="{{ route('products.edit', $product) }}">Edit</a>

    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?')">
        @csrf
        @method('DELETE')
        <button type="submit">Delete</button>
    </form>

    <form action="{{ route('products.reduce', $product) }}" method="POST">
        @csrf
        <button type="submit">Reduce 1</button>
    </form>

    <a href="{{ route('products.index') }}">Back to list</a>
</div>
