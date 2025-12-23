<h1>Edit Product</h1>

@if ($errors->any())
    <div style="color:red; margin-bottom:10px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div>
        <label>Name</label><br>
        <input type="text" name="name" value="{{ old('name', $product->name) }}" required>
    </div>

    <div>
        <label>Quantity</label><br>
        <input type="number" name="quantity" value="{{ old('quantity', $product->quantity) }}" required min="0">
    </div>

    <div>
        <label>Current Image</label><br>
        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" width="120" style="object-fit:cover;border-radius:6px;border:1px solid #eee;margin-bottom:8px;" />
        @else
            <div style="color:#666;">No image</div>
        @endif
    </div>

    <div>
        <label>New Image (optional)</label><br>
        <input type="file" name="image" accept="image/*">
    </div>

    <div>
        <label>Categories</label><br>
        <select name="categories[]" multiple>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ in_array($category->id, old('categories', $product->categories->pluck('id')->toArray())) ? 'selected' : '' }}>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div style="margin-top:10px;">
        <button type="submit">Save changes</button>
        <a href="{{ route('products.index') }}" style="margin-left:10px;">Cancel</a>
    </div>
</form>
