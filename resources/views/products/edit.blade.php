
@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="container" style="max-width: 850px; margin: 40px auto; padding: 20px;">
    <h1>Edit Product</h1>
    <p>Update the product information in your MUSICAL INSTRUMENTS collection.</p>

    @if ($errors->any())
        <div style="background:#ffe5e5; padding:15px; margin-bottom:20px; border-radius:6px;">
            <strong>Please fix the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="margin-bottom:18px;">
            <label>Product Name</label>
            <input type="text" name="name"
                   value="{{ old('name', $product->name) }}"
                   required
                   style="width:100%; padding:12px; box-sizing:border-box;">
        </div>

        <div style="margin-bottom:18px;">
            <label>Category</label>
            <select name="category_id" required
                    style="width:100%; padding:12px; box-sizing:border-box;">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom:18px;">
            <label>Description</label>
            <textarea name="description" rows="5"
                      style="width:100%; padding:12px; box-sizing:border-box;">{{ old('description', $product->description) }}</textarea>
        </div>

        <div style="display:flex; gap:15px; margin-bottom:18px; flex-wrap:wrap;">
            <div style="flex:1; min-width:180px;">
                <label>Price (&#8369;)</label>
                <input type="number" name="price" step="0.01" min="0"
                       value="{{ old('price', $product->price) }}"
                       required
                       style="width:100%; padding:12px; box-sizing:border-box;">
            </div>

            <div style="flex:1; min-width:180px;">
                <label>Stock</label>
                <input type="number" name="stock" min="0"
                       value="{{ old('stock', $product->stock) }}"
                       required
                       style="width:100%; padding:12px; box-sizing:border-box;">
            </div>
        </div>

        <div style="margin-bottom:20px;">
            <label><strong>Current Product Image</strong></label>

            @if ($product->image)
                <div style="margin:12px 0;">
                    <img
                        src="{{ str_starts_with($product->image, 'image/') ? asset($product->image) : asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                        style="width:180px; height:180px; object-fit:contain; background:#f3f1ec; padding:8px; border-radius:6px;">
                </div>
            @else
                <p>No image uploaded yet.</p>
            @endif

            <label><strong>Choose New Image (Optional)</strong></label>
            <input type="file" name="image" accept="image/*"
                   style="display:block; margin-top:10px;">
            <small>Accepted: JPG, JPEG, PNG, WEBP. Maximum 5MB.</small>
        </div>

        <button type="submit"
                style="background:#c9a45c; color:#1c1c1c; padding:13px 25px; border:0; cursor:pointer; font-weight:bold;">
            UPDATE PRODUCT
        </button>

        <a href="{{ route('products.index') }}"
           style="margin-left:15px; color:#333; text-decoration:none;">
            Cancel
        </a>
    </form>
</div>
@endsection
