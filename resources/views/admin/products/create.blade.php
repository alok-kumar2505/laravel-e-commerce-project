@extends('layouts.admin')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1 style="margin: 0;">Add Product</h1>
        <a href="{{ route('admin.products.index') }}" class="btn" style="background: var(--muted);">Back</a>
    </div>

    <div class="card" style="max-width: 600px;">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="stack" id="productForm">
            @csrf
            
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" required value="{{ old('name') }}">
                @error('name') <span style="color: red; font-size: 0.85rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="category_id">Category</label>
                <select name="category_id" id="category_id" required>
                    <option value="">Select a category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <span style="color: red; font-size: 0.85rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="price">Price (₹)</label>
                <input type="number" step="0.01" name="price" id="price" required value="{{ old('price') }}">
                @error('price') <span style="color: red; font-size: 0.85rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="4">{{ old('description') }}</textarea>
                @error('description') <span style="color: red; font-size: 0.85rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="image">Product Image (Cloudinary)</label>
                <input type="file" name="image" id="image" accept="image/*">
                @error('image') <span style="color: red; font-size: 0.85rem;">{{ $message }}</span> @enderror
                <p style="font-size: 0.85rem; color: var(--muted); margin-top: 4px;">Leave blank if you don't want to upload an image. Requires CLOUDINARY_URL in .env</p>
            </div>

            <button type="submit" class="btn" id="submitBtn">Save Product</button>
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
