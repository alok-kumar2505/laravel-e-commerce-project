@extends('layouts.admin')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h1 style="margin: 0;">Add Category</h1>
        <a href="{{ route('admin.categories.index') }}" class="btn" style="background: var(--muted);">Back</a>
    </div>

    <div class="card" style="max-width: 600px;">
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" required value="{{ old('name') }}">
                @error('name') <span style="color: red; font-size: 0.85rem;">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea name="description" id="description" rows="4">{{ old('description') }}</textarea>
                @error('description') <span style="color: red; font-size: 0.85rem;">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="btn">Save Category</button>
        </form>
    </div>
@endsection
