
@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 850px; margin: 40px auto;">
    <h1>Add New Product</h1>
    <p>Upload a musical instrument to the SOUNDCRAFT collection.</p>

    @if ($errors->any())
        <div style="background:#ffe5e5; padding:15px; margin-bottom:20px;">
            <strong>Please fix the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST"
          enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom:18px;">
            <label>Product Name</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   required style="width:100%; padding:12px;">
        </div>

        <div style="margin-bottom:18px;">
            <label>Category</label>
            <select name="category_id" required style="width:100%; padding:12px;">
                <option value="">Choose a category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom:18px;">
            <label>Description</label>
            <textarea name="description" rows="5"
                      style="width:100%; padding:12px;">{{ old('description') }}</textarea>
        </div>

        <div style="display:flex; gap:15px; margin-bottom:18px;">
            <div style="flex:1;">
                <label>Price (₱)</label>
                <input type="number" name="price" step="0.01" min="0"
                       value="{{ old('price') }}" required
                       style="width:100%; padding:12px;">
            </div>

            <div style="flex:1;">
                <label>Stock</label>
                <input type="number" name="stock" min="0"
                       value="{{ old('stock', 0) }}" required
                       style="width:100%; padding:12px;">
            </div>
        </div>

        <div style="margin-bottom:25px;">
            <label>Product Image</label>
            <input type="file" name="image" accept="image/*"
                   style="display:block; margin-top:10px;">
            <small>Accepted: JPG, JPEG, PNG, WEBP. Maximum 5MB.</small>
        </div>

        <button type="submit"
                style="background:#c9a45c; padding:13px 25px; border:0; cursor:pointer;">
            Save Product
        </button>

        <a href="{{ route('products.index') }}"
           style="margin-left:15px; color:#333;">Cancel</a>
    </form>
</div>
@endsection
