
@extends('layouts.app')

@section('title', $product->name)

@section('content')

<div style="max-width:1100px; margin:20px auto; padding:20px;">

    {{-- BACK BUTTON --}}
    <a href="{{ route('products.index') }}"
       style="color:#8b6b32; text-decoration:none; font-weight:700; display:inline-block; margin-bottom:25px;">

        &larr; BACK TO SHOP

    </a>

    {{-- PRODUCT DETAILS --}}
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:40px; background:white; padding:30px; border-radius:10px; box-shadow:0 3px 15px rgba(0,0,0,.06);">

        {{-- PRODUCT IMAGE --}}
        <div style="background:#f3f1ec; min-height:350px; display:flex; align-items:center; justify-content:center; border-radius:8px; overflow:hidden;">

            @if($product->image)

                <img
                    src="{{ str_starts_with($product->image, 'image/') ? asset($product->image) : asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    style="width:100%; height:100%; max-height:500px; object-fit:contain;"
                >

            @else

                <span style="color:#999;">
                    NO PRODUCT IMAGE
                </span>

            @endif

        </div>

        {{-- PRODUCT INFORMATION --}}
        <div style="padding:10px 0;">

            <p style="color:#a47a2c; font-size:12px; font-weight:800; letter-spacing:2px; margin-bottom:15px;">

                {{ $product->category->name ?? 'Uncategorized' }}

            </p>

            <h1 style="font-family:'Playfair Display', serif; font-size:34px; margin-bottom:18px;">

                {{ $product->name }}

            </h1>

            <h2 style="font-size:28px; color:#a47a2c; margin-bottom:20px;">

                &#8369;{{ number_format($product->price, 2) }}

            </h2>

            <div style="border-top:1px solid #eee; border-bottom:1px solid #eee; padding:18px 0; margin-bottom:20px;">

                <p style="margin-bottom:10px; color:#555;">
                    <strong>Category:</strong>
                    {{ $product->category->name ?? 'Uncategorized' }}
                </p>

                <p style="color:#555;">
                    <strong>Available Stock:</strong>
                    {{ $product->stock }} units
                </p>

            </div>

            <h3 style="font-size:17px; margin-bottom:10px;">
                Product Description
            </h3>

            <p style="color:#666; line-height:1.8; margin-bottom:25px;">

                {{ $product->description ?: 'No product description available.' }}

            </p>

            {{-- ACTION BUTTONS --}}
            <div style="display:flex; gap:10px; flex-wrap:wrap;">

                <a href="{{ route('products.edit', $product) }}"
                   class="btn btn-gold">
                    EDIT PRODUCT
                </a>

                <form action="{{ route('products.destroy', $product) }}"
                      method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this product?');">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        DELETE PRODUCT
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection
