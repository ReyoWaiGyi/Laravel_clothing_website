@extends('layouts.app') {{-- Use the master layout --}}

@section('title', 'Home Page') {{-- Optional: set page title --}}

@section('content')

<style>
    .hero-section {
        position: relative;
        height: 70vh;
        min-height: 500px;
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('{{ asset('images/products/bg image for the home page.jpg') }}');
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
    }

    .hero-content h1 {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
    }

    .hero-content p {
        font-size: 1.2rem;
        margin-bottom: 2rem;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.7);
    }

    .btn-hero {
        background: linear-gradient(45deg, #dc3545, #ff4757);
        border: none;
        color: white;
        padding: 1rem 2.5rem;
        font-size: 1.1rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-radius: 30px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4);
    }

    .btn-hero:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(220, 53, 69, 0.6);
        color: white;
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        text-align: center;
        margin-bottom: 3rem;
        color: #000;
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

    .categories-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        padding: 5rem 0;
    }

    .category-links {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 1rem;
        margin-top: 2rem;
    }

    .category-link {
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .category-link:hover {
        background: linear-gradient(45deg, #dc3545, #ff4757);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
        color: white;
    }

    .sale-link {
        background: linear-gradient(45deg, #dc3545, #ff4757);
        animation: pulse 2s infinite;
    }

    .sale-link:hover {
        background: linear-gradient(45deg, #000000, #1a1a1a);
    }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
    }

    .products-section {
        padding: 5rem 0;
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        color: white;
    }

    .products-section .section-title {
        color: white;
    }

    .product-card {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(220, 53, 69, 0.3);
        border-radius: 15px;
        padding: 1.5rem;
        transition: all 0.3s ease;
        height: 100%;
        backdrop-filter: blur(10px);
    }

    .product-card:hover {
        transform: translateY(-5px);
        border-color: #dc3545;
        box-shadow: 0 10px 30px rgba(220, 53, 69, 0.3);
    }

    .product-card img {
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 1rem;
    }

    .product-card h3 {
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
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
        margin-bottom: 0.5rem;
    }

    .product-description {
        color: #aaa;
        margin-bottom: 1rem;
        font-size: 0.9rem;
        line-height: 1.4;
    }

    .btn-details {
        background: transparent;
        border: 2px solid #dc3545;
        color: #dc3545;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-block;
    }

    .btn-details:hover {
        background: #dc3545;
        color: white;
        transform: scale(1.05);
    }

    .cta-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        padding: 4rem 0;
        text-align: center;
    }

    .btn-large {
        background: linear-gradient(45deg, #000000, #1a1a1a);
        color: white;
        padding: 1rem 3rem;
        font-size: 1.2rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-radius: 30px;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
    }

    .btn-large:hover {
        background: linear-gradient(45deg, #dc3545, #ff4757);
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
        color: white;
    }

    .section-divider {
        height: 3px;
        background: linear-gradient(90deg, transparent, #dc3545, transparent);
        border: none;
        margin: 3rem 0;
    }

    @media (max-width: 768px) {
        .hero-content h1 {
            font-size: 2.5rem;
        }

        .hero-content p {
            font-size: 1rem;
        }

        .section-title {
            font-size: 2rem;
        }

        .category-links {
            gap: 0.5rem;
        }

        .category-link {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
    }
</style>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-content">
        <h1>New Autumn Collection is Here</h1>
        <p>Discover the latest trends and styles for this season. Limited stock available!</p>
        <a href="{{ route('shopPage') }}" class="btn-hero">Shop Now</a>
    </div>
</section>

<hr class="section-divider">

<!-- Categories Section -->
<section class="categories-section">
    <div class="container">
        <h2 class="section-title">Explore Our Collections</h2>
        <div class="category-links">
            {{-- Loop through the categories collection passed from the controller --}}
            @foreach($categories as $category)
                {{-- Pass the category slug as a query string 'category' --}}
                <a href="{{ route('shopPage', ['category' => $category->slug]) }}" class="category-link">
                    {{ $category->name }}
                </a>
            @endforeach

            {{-- You can manually add a "Sale" link outside the loop --}}
            <a href="{{ route('shopPage') }}" class="category-link sale-link">🔥 On Sale!</a>
        </div>
    </div>
</section>

<hr class="section-divider">

<!-- Featured Products Section -->
<section class="products-section">
    <div class="container">
        <h2 class="section-title">New Arrivals</h2>
        <div class="row">
            {{-- Loop through the limited products collection --}}
            @foreach($products as $product)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="product-card">
                        {{-- Link the image and card to the product detail page --}}
                        <a href="{{ route('productDetails', $product->slug) }}">
                            {{-- Use the path to the product's main image --}}
                            <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid">
                        </a>

                        {{-- Product Name --}}
                        <h3>
                            <a href="{{ route('productDetails', $product->slug) }}">
                                {{ $product->name }}
                            </a>
                        </h3>

                        {{-- Price (assuming you have a 'price' column) --}}
                        <p class="product-price">
                            ${{ number_format($product->price, 2) }}
                        </p>

                        <p class="product-description">
                            {{ Str::limit($product->description, 60, '...') }}
                        </p>

                        <a href="{{ route('productDetails', $product->slug) }}" class="btn-details">See Details</a>
                    </div>
                </div>
            @endforeach

            {{-- Optional: If no products are available, show a message --}}
            @empty($products)
                <div class="col-12">
                    <p class="text-center text-white">
                        No new products are currently available. Check back soon!
                    </p>
                </div>
            @endempty
        </div>
    </div>
</section>

<hr class="section-divider">

<!-- Call to Action Section -->
<section class="cta-section">
    <div class="container">
        <h2 class="section-title">Ready to see everything?</h2>
        <a href="{{ route('shopPage') }}" class="btn-large">Browse Our Full Catalog</a>
    </div>
</section>

@endsection
