
@extends('layouts.app')

@section('title', 'Shop')

@section('content')

<style>
    :root {
        --cream: #FFF9E9;
        --honey: #E9C85B;
        --charcoal: #292820;
        --pale-yellow: #F8E7A1;
        --white: #FFFFFF;
        --taupe: #77736B;
        --deep-honey: #B18A26;
        --border: #E9DFC8;
    }

    .shop-page {
        background: var(--cream);
        padding: 35px 0;
        color: var(--charcoal);
    }

    .page-heading {
        text-align: center;
        margin: 10px 0 45px;
    }

    .page-heading .eyebrow {
        color: var(--deep-honey);
        font-weight: 800;
        letter-spacing: 3px;
        font-size: 11px;
    }

    .page-heading h1 {
        font-family: 'Playfair Display', serif;
        font-size: clamp(35px, 5vw, 48px);
        margin: 12px 0;
        color: var(--charcoal);
    }

    .page-heading p:last-child {
        color: var(--taupe);
        font-size: 14px;
    }

    .shop-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 35px;
        padding: 20px;
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 8px;
    }

    .shop-search {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .shop-search input,
    .shop-search select {
        padding: 12px 15px;
        border: 1px solid var(--border);
        border-radius: 5px;
        background: var(--cream);
        color: var(--charcoal);
        font-family: inherit;
        outline: none;
    }

    .shop-search input {
        width: 230px;
    }

    .shop-search input:focus,
    .shop-search select:focus {
        border-color: var(--deep-honey);
    }

    .shop-btn {
        display: inline-block;
        border: none;
        padding: 12px 17px;
        border-radius: 4px;
        font-family: inherit;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        text-align: center;
        cursor: pointer;
        transition: .3s;
    }

    .shop-btn-dark {
        background: var(--charcoal);
        color: var(--cream);
    }

    .shop-btn-dark:hover {
        background: var(--honey);
        color: var(--charcoal);
    }

    .shop-btn-gold {
        background: var(--honey);
        color: var(--charcoal);
    }

    .shop-btn-gold:hover {
        background: var(--deep-honey);
        color: var(--white);
    }

    .shop-btn-danger {
        background: #A83B32;
        color: white;
    }

    .shop-btn-danger:hover {
        background: #7E2923;
    }

    .product-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }

    .product-heading h2 {
        font-family: 'Playfair Display', serif;
        font-size: 25px;
    }

    .product-count {
        color: var(--taupe);
        font-size: 13px;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
        gap: 25px;
    }

    .product-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 8px;
        overflow: hidden;
        transition: .3s;
    }

    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 25px rgba(41, 40, 32, .10);
    }

    .product-image {
        height: 215px;
        background: #F5EFDF;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: .4s;
    }

    .product-card:hover .product-image img {
        transform: scale(1.05);
    }

    .no-image {
        color: var(--taupe);
        font-size: 12px;
    }

    .product-info {
        padding: 19px;
    }

    .product-category {
        color: var(--deep-honey);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1px;
        margin-bottom: 9px;
        text-transform: uppercase;
    }

    .product-name {
        font-family: 'Playfair Display', serif;
        font-size: 18px;
        line-height: 1.4;
        min-height: 50px;
        margin-bottom: 9px;
        color: var(--charcoal);
    }

    .product-price {
        font-size: 20px;
        font-weight: 800;
        color: var(--charcoal);
        margin-bottom: 8px;
    }

    .product-stock {
        font-size: 12px;
        color: var(--taupe);
        margin-bottom: 16px;
    }

    .product-actions {
        display: flex;
        gap: 7px;
        flex-wrap: wrap;
        align-items: center;
    }

    .product-actions form {
        margin: 0;
    }

    .product-actions .shop-btn {
        padding: 10px 12px;
    }

    .empty-products {
        grid-column: 1 / -1;
        background: var(--white);
        border: 1px solid var(--border);
        padding: 55px 20px;
        text-align: center;
        border-radius: 8px;
    }

    .empty-products h3 {
        font-family: 'Playfair Display', serif;
        font-size: 25px;
        margin-bottom: 10px;
    }

    .empty-products p {
        color: var(--taupe);
        margin-bottom: 20px;
    }

    .pagination-area {
        margin-top: 35px;
    }

    .pagination-area nav {
        display: flex;
        justify-content: center;
    }

    .pagination-area svg {
        width: 18px;
        height: 18px;
    }

    .pagination-area a,
    .pagination-area span {
        color: var(--charcoal);
    }

    @media(max-width: 600px) {
        .shop-page {
            padding: 25px 0;
        }

        .shop-toolbar {
            align-items: stretch;
        }

        .shop-search {
            width: 100%;
        }

        .shop-search input,
        .shop-search select {
            width: 100%;
        }

        .shop-search button {
            width: 100%;
        }

        .product-heading h2 {
            font-size: 21px;
        }

        .product-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .product-image {
            height: 145px;
        }

        .product-info {
            padding: 12px;
        }

        .product-name {
            font-size: 15px;
            min-height: 42px;
        }

        .product-price {
            font-size: 16px;
        }

        .product-actions .shop-btn {
            font-size: 9px;
            padding: 9px 8px;
        }
    }
</style>

<div class="shop-page">

    {{-- PAGE HEADING --}}
    <div class="page-heading">
        <p class="eyebrow">EXPLORE OUR COLLECTION</p>
        <h1>Find Your Sound.</h1>
        <p>Discover quality musical instruments for every musician.</p>
    </div>

    {{-- SEARCH AND CATEGORY FILTER --}}
    <div class="shop-toolbar">

        <form action="{{ route('products.index') }}" method="GET"
              class="shop-search">

            <input
                type="text"
                name="search"
                placeholder="Search instruments..."
                value="{{ request('search') }}"
            >

            <select name="category">
                <option value="">All Categories</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="shop-btn shop-btn-dark">
                SEARCH
            </button>

        </form>

        <a href="{{ route('products.create') }}"
           class="shop-btn shop-btn-gold">
            + ADD NEW PRODUCT
        </a>

    </div>

    {{-- PRODUCT COUNT --}}
    <div class="product-heading">
        <h2>Our Instruments</h2>

        <span class="product-count">
            {{ $products->total() }} Products Found
        </span>
    </div>

    {{-- PRODUCT GRID --}}
    <div class="product-grid">

        @forelse($products as $product)

            <div class="product-card">

                {{-- PRODUCT IMAGE --}}
                <div class="product-image">

                    @if($product->image)

                        <img
                            src="{{ str_starts_with($product->image, 'image/') ? asset($product->image) : asset('storage/' . $product->image) }}"
                            alt="{{ $product->name }}"
                            loading="lazy"
                        >

                    @else

                        <span class="no-image">NO PRODUCT IMAGE</span>

                    @endif

                </div>

                {{-- PRODUCT INFORMATION --}}
                <div class="product-info">

                    <p class="product-category">
                        {{ $product->category->name ?? 'Uncategorized' }}
                    </p>

                    <h3 class="product-name">
                        {{ $product->name }}
                    </h3>

                    <p class="product-price">
                        &#8369;{{ number_format($product->price, 2) }}
                    </p>

                    <p class="product-stock">
                        Stock: {{ $product->stock }}
                    </p>

                    {{-- CRUD BUTTONS --}}
                    <div class="product-actions">

                        <a href="{{ route('products.show', $product) }}"
                           class="shop-btn shop-btn-dark">
                            VIEW
                        </a>

                        <a href="{{ route('products.edit', $product) }}"
                           class="shop-btn shop-btn-gold">
                            EDIT
                        </a>

                        <form action="{{ route('products.destroy', $product) }}"
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this product?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="shop-btn shop-btn-danger">
                                DELETE
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        @empty

            <div class="empty-products">
                <h3>No Products Yet</h3>

                <p>
                    Start building your collection by adding your first musical instrument.
                </p>

                <a href="{{ route('products.create') }}"
                   class="shop-btn shop-btn-gold">
                    ADD FIRST PRODUCT
                </a>
            </div>

        @endforelse

    </div>

    {{-- PAGINATION --}}
    <div class="pagination-area">
        {{ $products->links() }}
    </div>

</div>

@endsection
