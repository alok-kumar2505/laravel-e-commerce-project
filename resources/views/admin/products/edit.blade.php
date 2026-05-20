@extends('layouts.admin')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1 style="margin: 0; font-size: 1.8rem;">Edit Product</h1>
        <a href="{{ route('admin.products.index') }}" style="color: var(--muted); text-decoration: underline;">Back to Products</a>
    </div>

    <div class="card" style="max-width: 600px;">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="stack" id="productForm">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" required value="{{ old('name', $product->name) }}">
                @error('name') <span style="color: red; font-size: 0.85rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="category_id">Category</label>
                <select name="category_id" id="category_id" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <span style="color: red; font-size: 0.85rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="price">Price (₹)</label>
                <input type="number" step="0.01" name="price" id="price" required value="{{ old('price', $product->price) }}">
                @error('price') <span style="color: red; font-size: 0.85rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="4">{{ old('description', $product->description) }}</textarea>
                @error('description') <span style="color: red; font-size: 0.85rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="image">Product Image</label>
                @if($product->image_url)
                    <div style="margin-bottom: 12px;">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px; border: 1px solid var(--line);">
                    </div>
                @endif
                <input type="file" name="image" id="image" accept="image/*">
                @error('image') <span style="color: red; font-size: 0.85rem; display: block; margin-top: 4px;">{{ $message }}</span> @enderror
                <p style="font-size: 0.85rem; color: var(--muted); margin-top: 4px;">Upload a new image to replace the current one. Requires CLOUDINARY_URL in .env</p>
            </div>

            <button type="submit" class="btn" id="submitBtn">Update Product</button>
        </form>
    </div>

    <script>
        document.getElementById('productForm').addEventListener('submit', function() {
            var btn = document.getElementById('submitBtn');
            btn.innerHTML = 'Processing Upload... Please wait';
            btn.style.opacity = '0.7';
            btn.style.pointerEvents = 'none';
        });
    </script>
@endsection
