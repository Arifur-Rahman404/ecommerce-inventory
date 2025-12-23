<h1>Product List</h1>

@if (session('success'))
    <div style="color:green; margin-bottom:10px;">{{ session('success') }}</div>
@endif

<p><a href="{{ route('products.create') }}">Create new product</a></p>

@foreach($products as $product)
    <div style="margin-bottom: 12px; display:flex; gap:12px; align-items:center;">
        @if($product->image)
            <a href="{{ route('products.show', $product) }}">
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" width="80" height="80" style="object-fit:cover; border-radius:6px; border:1px solid #eee;" />
            </a>
        @endif
        <div style="flex:1;">
            <a href="{{ route('products.show', $product) }}"><strong>{{ $product->name }}</strong></a>
            —
            <x-status-badge :quantity="$product->quantity" />
            <div style="font-size:0.9rem; color:#555; margin-top:4px;">
                Categories: {{ $product->categories->pluck('name')->join(', ') ?: '—' }}
            </div>
        </div>
        <div style="display:flex; gap:8px; align-items:center;">
            <a href="{{ route('products.edit', $product) }}" style="align-self:center;">Edit</a>

            <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product?')" style="display:inline-flex; margin:0;">
                @csrf
                @method('DELETE')
                <button type="submit" style="padding:4px 8px;">Delete</button>
            </form>

            <form action="{{ route('products.reduce', $product) }}" method="POST" style="display:inline-flex; margin:0;">
                @csrf
                <button type="submit" style="padding:4px 8px;">Reduce 1</button>
            </form>
        </div>
    </div>
@endforeach
