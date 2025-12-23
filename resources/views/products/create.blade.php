<h1>Create Product</h1>

@if (session('success'))
    <div style="color:green; margin-bottom:10px;">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div style="color:red; margin-bottom:10px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div>
        <label>Name</label><br>
        <input type="text" name="name" value="{{ old('name') }}" required>
    </div>

    <div>
        <label>Quantity</label><br>
        <input type="number" name="quantity" value="{{ old('quantity', 0) }}" required min="0">
    </div>

    <div>
        <label>Image</label><br>
        <input type="file" name="image" accept="image/*">
    </div>

    <div>
        <label>Categories</label><br>
        <select name="categories[]" multiple>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ in_array($category->id, old('categories', [])) ? 'selected' : '' }}>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div style="margin-top:10px;">
        <button type="submit">Create</button>
    </div>
</form>
