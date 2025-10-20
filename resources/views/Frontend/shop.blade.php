@extends('layouts.app') {{-- Use the master layout --}}

@section('title', 'Shop Page') {{-- Optional: set page title --}}

@section('content')

<style>
    .shop-header {
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        color: white;
        padding: 3rem 0 2rem 0;
        text-align: center;
    }

    .shop-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .shop-subtitle {
        font-size: 1.1rem;
        color: #aaa;
        margin-bottom: 0;
    }

    .category-filter-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        padding: 2rem 0;
        border-bottom: 3px solid #dc3545;
    }

    .category-filter-title {
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        text-align: center;
        color: #000;
    }

    .filter-controls {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 1.5rem;
        margin-bottom: 2rem;
        align-items: center;
    }

    .search-box {
        flex: 1;
        min-width: 250px;
        max-width: 400px;
    }

    .search-box input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #ddd;
        border-radius: 25px;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .search-box input:focus {
        outline: none;
        border-color: #dc3545;
        box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
    }

    .price-filter {
        display: flex;
        gap: 1rem;
        align-items: center;
        flex-wrap: wrap;
    }

    .price-input-group {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .price-input-group label {
        font-weight: 600;
        color: #333;
        margin: 0;
        font-size: 0.9rem;
    }

    .price-input-group input {
        width: 100px;
        padding: 0.6rem 0.8rem;
        border: 2px solid #ddd;
        border-radius: 6px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }

    .price-input-group input:focus {
        outline: none;
        border-color: #dc3545;
        box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
    }

    .filter-btn {
        background: linear-gradient(135deg, #dc3545, #ff4757);
        color: white;
        border: none;
        padding: 0.6rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .filter-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
    }

    .filter-btn:active {
        transform: translateY(0);
    }

    .reset-btn {
        background: #6c757d;
        color: white;
        border: none;
        padding: 0.6rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .reset-btn:hover {
        background: #5a6268;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .category-links {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .category-link {
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        color: white;
        padding: 0.6rem 1.2rem;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        position: relative;
    }

    .category-link:hover {
        background: linear-gradient(45deg, #dc3545, #ff4757);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
        color: white;
    }

    .category-link.active {
        background: linear-gradient(45deg, #dc3545, #ff4757);
        box-shadow: 0 3px 10px rgba(220, 53, 69, 0.3);
    }

    .products-section {
        padding: 4rem 0;
        background: linear-gradient(135deg, #1a1a1a 0%, #000000 100%);
        color: white;
        min-height: 60vh;
    }

    .section-title {
        font-size: 2.2rem;
        font-weight: 700;
        text-align: center;
        margin-bottom: 3rem;
        color: white;
        position: relative;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(45deg, #dc3545, #ff4757);
        border-radius: 2px;
    }

    .product-card {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(220, 53, 69, 0.3);
        border-radius: 15px;
        padding: 1.5rem;
        transition: all 0.3s ease;
        height: 100%;
        backdrop-filter: blur(10px);
        position: relative;
        overflow: hidden;
    }

    .product-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(220, 53, 69, 0.1), transparent);
        transition: left 0.5s ease;
    }

    .product-card:hover::before {
        left: 100%;
    }

    .product-card:hover {
        transform: translateY(-8px);
        border-color: #dc3545;
        box-shadow: 0 15px 35px rgba(220, 53, 69, 0.4);
        background: rgba(220, 53, 69, 0.1);
    }

    .product-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 1rem;
        transition: transform 0.3s ease;
    }

    .product-card:hover .product-image {
        transform: scale(1.05);
    }

    .product-card h3 {
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }

    .product-card h3 a {
        color: white;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .product-card h3 a:hover {
        color: #dc3545;
    }

    .product-price {
        font-size: 1.4rem;
        font-weight: 700;
        color: #dc3545;
        margin-bottom: 0.75rem;
    }

    .product-description {
        color: #ccc;
        margin-bottom: 1.5rem;
        font-size: 0.9rem;
        line-height: 1.4;
    }

    .btn-details {
        background: transparent;
        border: 2px solid #dc3545;
        color: #dc3545;
        padding: 0.6rem 1.5rem;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-block;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-details:hover {
        background: #dc3545;
        color: white;
        transform: scale(1.05);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
    }

    .no-products {
        text-align: center;
        padding: 3rem 0;
        color: #aaa;
    }

    .no-products h3 {
        font-size: 1.8rem;
        margin-bottom: 1rem;
        color: #dc3545;
    }

    .no-products p {
        font-size: 1.1rem;
    }

    .pagination-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        padding: 2rem 0;
    }

    .pagination-wrapper {
        display: flex;
        justify-content: center;
    }

    /* Reset and override Bootstrap pagination */
    .pagination {
        margin-bottom: 0 !important;
        padding-left: 0 !important;
        list-style: none !important;
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
    }

    .pagination .page-item {
        display: inline-block !important;
        margin: 0 !important;
    }

    .pagination .page-item:not(:first-child) .page-link {
        margin-left: 0.25rem !important;
    }

    .pagination .page-link {
        position: relative !important;
        display: block !important;
        color: white !important;
        text-decoration: none !important;
        background-color: #000000 !important;
        border: 2px solid #333333 !important;
        padding: 0.6rem 1rem !important;
        font-size: 0.9rem !important;
        font-weight: 500 !important;
        border-radius: 6px !important;
        transition: all 0.3s ease !important;
        min-width: 44px !important;
        text-align: center !important;
    }

    .pagination .page-link:hover {
        z-index: 2 !important;
        color: white !important;
        text-decoration: none !important;
        background-color: #dc3545 !important;
        border-color: #dc3545 !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 3px 8px rgba(220, 53, 69, 0.3) !important;
    }

    .pagination .page-link:focus {
        z-index: 3 !important;
        color: white !important;
        background-color: #dc3545 !important;
        border-color: #dc3545 !important;
        outline: 0 !important;
        box-shadow: 0 0 0 0.15rem rgba(220, 53, 69, 0.25) !important;
    }

    .pagination .page-item.active .page-link {
        z-index: 3 !important;
        color: white !important;
        background-color: #dc3545 !important;
        border-color: #dc3545 !important;
        box-shadow: 0 2px 6px rgba(220, 53, 69, 0.4) !important;
    }

    .pagination .page-item.disabled .page-link {
        color: #666666 !important;
        pointer-events: none !important;
        background-color: #333333 !important;
        border-color: #555555 !important;
        opacity: 0.65 !important;
    }

    @media (max-width: 576px) {
        .pagination .page-link {
            padding: 0.4rem 0.7rem !important;
            font-size: 0.85rem !important;
            min-width: 38px !important;
        }

        .pagination .page-item:not(:first-child) .page-link {
            margin-left: 0.1rem !important;
        }
    }

    @media (max-width: 768px) {
        .shop-title {
            font-size: 2rem;
        }

        .category-links {
            gap: 0.5rem;
        }

        .category-link {
            padding: 0.5rem 1rem;
            font-size: 0.8rem;
        }

        .section-title {
            font-size: 1.8rem;
        }

        .product-image {
            height: 200px;
        }
    }
</style>

<!-- Shop Header -->
<section class="shop-header">
    <div class="container">
        <h1 class="shop-title">Our Products</h1>
        <p class="shop-subtitle">Discover our amazing collection of premium products</p>
    </div>
</section>

<!-- Category Filter Section -->
<section class="category-filter-section">
    <div class="container">
        <h3 class="category-filter-title">Filter by Category</h3>
        <div class="category-links">
            {{-- Loop through the categories collection passed from the controller --}}
            <a href="{{ route('shopPage') }}" class="category-link {{ request('category') ? '' : 'active' }}">
                All Products
            </a>
            @foreach($categories as $category)
                {{-- Pass the category slug as a query string 'category' --}}
                <a href="{{ route('shopPage', ['category' => $category->slug]) }}"
                   class="category-link {{ request('category') == $category->slug ? 'active' : '' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        <!-- Search and Price Filter -->
        <form id="filterForm" method="GET" action="{{ route('shopPage') }}" style="margin-top: 2rem;">
            <div class="filter-controls">
                <!-- Search Box -->
                <div class="search-box">
                    <input 
                        type="text" 
                        id="searchInput" 
                        name="search" 
                        placeholder="Search products..." 
                        value="{{ request('search', '') }}"
                    >
                </div>

                <!-- Price Filter -->
                <div class="price-filter">
                    <div class="price-input-group">
                        <label for="minPrice">Min Price:</label>
                        <input 
                            type="number" 
                            id="minPrice" 
                            name="min_price" 
                            placeholder="0" 
                            min="0" 
                            step="0.01"
                            value="{{ request('min_price', '') }}"
                        >
                    </div>
                    <div class="price-input-group">
                        <label for="maxPrice">Max Price:</label>
                        <input 
                            type="number" 
                            id="maxPrice" 
                            name="max_price" 
                            placeholder="{{ number_format($maxPriceAvailable, 2) }}" 
                            min="0" 
                            step="0.01"
                            value="{{ request('max_price', '') }}"
                        >
                    </div>
                </div>

                <!-- Filter Button -->
                <button type="submit" class="filter-btn">Apply Filters</button>

                <!-- Reset Button -->
                <button type="button" class="reset-btn" onclick="resetFilters()">Reset</button>
            </div>

            <!-- Preserve category filter -->
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
        </form>
    </div>
</section>

<!-- Products Section -->
<section class="products-section">
    <div class="container">
        <h2 class="section-title">Browse Products</h2>

        <div class="row">
            {{-- Loop through the products collection --}}
            @forelse($products as $product)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="product-card">
                        {{-- Link the image to the product detail page --}}
                        <a href="{{ route('productDetails', $product->slug) }}">
                            {{-- Use the path to the product's main image --}}
                            <img src="{{ asset('images/products/' . $product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="product-image">
                        </a>

                        {{-- Product Name --}}
                        <h3>
                            <a href="{{ route('productDetails', $product->slug) }}">
                                {{ $product->name }}
                            </a>
                        </h3>

                        {{-- Price --}}
                        <p class="product-price">
                            ${{ number_format($product->price, 2) }}
                        </p>

                        <p class="product-description">
                            {{ Str::limit($product->description, 60, '...') }}
                        </p>

                        {{-- See Details button --}}
                        <a href="{{ route('productDetails', $product->slug) }}" class="btn-details">
                            See Details
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="no-products">
                        <h3>No Products Found</h3>
                        <p>Sorry, no products are currently available in this category. Please check back soon!</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Pagination Section -->
@if($products->hasPages())
<section class="pagination-section">
    <div class="container">
        <div class="pagination-wrapper">
            {{ $products->appends(request()->query())->links('layouts.custom-pagination') }}
        </div>
    </div>
</section>
@endif

<script>
    /**
     * Reset all filters and redirect to the shop page
     */
    function resetFilters() {
        // Get the current category if it exists
        const currentCategory = new URLSearchParams(window.location.search).get('category');
        
        // Build the redirect URL
        let redirectUrl = "{{ route('shopPage') }}";
        if (currentCategory) {
            redirectUrl += "?category=" + encodeURIComponent(currentCategory);
        }
        
        // Redirect to the reset URL
        window.location.href = redirectUrl;
    }

    /**
     * Optional: Add real-time search functionality
     * Uncomment the code below if you want search to trigger on input change
     */
    /*
    document.getElementById('searchInput').addEventListener('input', function(e) {
        // Optional: Add debouncing for better performance
        clearTimeout(window.searchTimeout);
        window.searchTimeout = setTimeout(() => {
            document.getElementById('filterForm').submit();
        }, 500);
    });
    */
</script>

@endsection
