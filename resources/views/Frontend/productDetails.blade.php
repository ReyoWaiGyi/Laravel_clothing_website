@extends('layouts.app') {{-- Use the master layout --}}

@section('title', $product->name) {{-- Optional: set page title --}}

@section('content')

<style>
    .breadcrumb-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        padding: 1.5rem 0;
        border-bottom: 1px solid #e9ecef;
    }

    .breadcrumb-custom {
        background: transparent;
        padding: 0;
        margin: 0;
        font-size: 0.95rem;
    }

    .breadcrumb-custom .breadcrumb-item a {
        color: #000;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.3s ease;
    }

    .breadcrumb-custom .breadcrumb-item a:hover {
        color: #dc3545;
    }

    .breadcrumb-custom .breadcrumb-item.active {
        color: #dc3545;
        font-weight: 600;
    }

    .product-detail-section {
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        padding: 4rem 0;
        color: white;
    }

    .product-image-container {
        position: relative;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    }

    .product-image {
        width: 100%;
        height: 500px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .product-image:hover {
        transform: scale(1.05);
    }

    .product-info {
        padding-left: 2rem;
    }

    .product-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: white;
    }

    .product-price {
        font-size: 2rem;
        font-weight: 700;
        color: #dc3545;
        margin-bottom: 1.5rem;
    }

    .specs-list {
        list-style: none;
        padding: 0;
        margin-bottom: 2rem;
    }

    .specs-list li {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(220, 53, 69, 0.3);
        border-radius: 8px;
        padding: 0.75rem 1rem;
        margin-bottom: 0.5rem;
        backdrop-filter: blur(10px);
    }

    .specs-list strong {
        color: #dc3545;
    }

    .stock-in {
        color: #28a745;
        font-weight: 600;
    }

    .stock-out {
        color: #dc3545;
        font-weight: 600;
    }

    .actions-section {
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid rgba(220, 53, 69, 0.3);
        border-radius: 15px;
        padding: 2rem;
        margin: 2rem 0;
        backdrop-filter: blur(10px);
    }

    .quantity-input {
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid #dc3545;
        color: white;
        border-radius: 8px;
        padding: 0.75rem;
        width: 100px;
        margin-right: 1rem;
        font-weight: 600;
    }

    .quantity-input:focus {
        background: rgba(255, 255, 255, 0.2);
        border-color: #ff4757;
        outline: none;
        box-shadow: 0 0 10px rgba(220, 53, 69, 0.3);
    }

    .add-to-cart-btn {
        background: linear-gradient(45deg, #dc3545, #ff4757);
        border: none;
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 25px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .add-to-cart-btn:hover:not(:disabled) {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
    }

    .add-to-cart-btn:disabled {
        background: #666;
        cursor: not-allowed;
    }

    .description-section {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 15px;
        padding: 2rem;
        margin: 2rem 0;
    }

    .description-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: #dc3545;
        margin-bottom: 1rem;
    }

    .back-to-shop {
        display: inline-block;
        background: transparent;
        border: 2px solid #dc3545;
        color: #dc3545;
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        margin-top: 2rem;
    }

    .back-to-shop:hover {
        background: #dc3545;
        color: white;
        transform: translateY(-2px);
    }

    .section-divider {
        height: 3px;
        background: linear-gradient(90deg, transparent, #dc3545, transparent);
        border: none;
        margin: 3rem 0;
    }

    .review-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        padding: 4rem 0;
    }

    .review-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .review-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #000;
        margin-bottom: 1rem;
    }

    .rating-summary {
        font-size: 1.5rem;
        color: #dc3545;
        font-weight: 600;
    }

    .alert-custom {
        border-radius: 10px;
        padding: 1rem 1.5rem;
        margin: 1rem 0;
        font-weight: 500;
    }

    .alert-success {
        background: rgba(40, 167, 69, 0.1);
        border: 1px solid #28a745;
        color: #28a745;
    }

    .alert-error {
        background: rgba(220, 53, 69, 0.1);
        border: 1px solid #dc3545;
        color: #dc3545;
    }

    .review-form-section {
        background: rgba(0, 0, 0, 0.05);
        border-radius: 15px;
        padding: 2rem;
        margin: 2rem 0;
    }

    .review-form-title {
        font-size: 1.8rem;
        font-weight: 600;
        color: #000;
        margin-bottom: 1.5rem;
    }

    .star-rating {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }

    .star-rating input[type="radio"] {
        display: none;
    }

    .star-rating label {
        background: #e9ecef;
        color: #6c757d;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        cursor: pointer;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .star-rating input[type="radio"]:checked + label {
        background: linear-gradient(45deg, #dc3545, #ff4757);
        color: white;
    }

    .star-rating label:hover {
        background: #dc3545;
        color: white;
    }

    .form-control-custom {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 0.75rem;
        transition: border-color 0.3s ease;
    }

    .form-control-custom:focus {
        border-color: #dc3545;
        box-shadow: 0 0 10px rgba(220, 53, 69, 0.1);
        outline: none;
    }

    .btn-submit-review {
        background: linear-gradient(45deg, #dc3545, #ff4757);
        border: none;
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-submit-review:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
    }

    .login-prompt {
        text-align: center;
        padding: 2rem;
        background: rgba(220, 53, 69, 0.1);
        border-radius: 10px;
        color: #000;
    }

    .login-prompt a {
        color: #dc3545;
        font-weight: 600;
        text-decoration: none;
    }

    .login-prompt a:hover {
        text-decoration: underline;
    }

    .reviews-list {
        margin-top: 3rem;
    }

    .reviews-list-title {
        font-size: 1.8rem;
        font-weight: 600;
        color: #000;
        margin-bottom: 2rem;
    }

    .review-item {
        background: white;
        border: 2px solid #e9ecef;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }

    .review-item:hover {
        border-color: #dc3545;
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.1);
    }

    .review-header-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .reviewer-name {
        font-weight: 600;
        color: #000;
        font-size: 1.1rem;
    }

    .review-date {
        color: #6c757d;
        font-size: 0.9rem;
    }

    .review-rating {
        background: linear-gradient(45deg, #dc3545, #ff4757);
        color: white;
        padding: 0.3rem 0.8rem;
        border-radius: 15px;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-block;
        margin-bottom: 1rem;
    }

    .review-body {
        color: #333;
        line-height: 1.6;
        margin: 0;
    }

    .no-reviews {
        text-align: center;
        padding: 3rem;
        color: #6c757d;
        font-size: 1.1rem;
    }

    @media (max-width: 768px) {
        .product-info {
            padding-left: 0;
            margin-top: 2rem;
        }

        .product-title {
            font-size: 2rem;
        }

        .product-price {
            font-size: 1.5rem;
        }

        .actions-section {
            padding: 1.5rem;
        }

        .quantity-input {
            width: 80px;
            margin-bottom: 1rem;
        }

        .star-rating {
            flex-wrap: wrap;
        }
    }
</style>

<!-- Breadcrumb Section -->
<section class="breadcrumb-section">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item">
                    <a href="{{ route('shopPage', ['category' => $product->category->slug]) }}">
                        {{ $product->category->name }}
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Product Detail Section -->
<section class="product-detail-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="product-image-container">
                    <img src="{{ asset('images/products/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         class="product-image">
                </div>
            </div>

            <div class="col-lg-6">
                <div class="product-info">
                    <h1 class="product-title">{{ $product->name }}</h1>

                    <p class="product-price">${{ number_format($product->price, 2) }}</p>

                    <ul class="specs-list">
                        @if($product->brand)
                            <li><strong>Brand:</strong> {{ $product->brand }}</li>
                        @endif
                        @if($product->size)
                            <li><strong>Size:</strong> {{ $product->size }}</li>
                        @endif
                        @if($product->color)
                            <li><strong>Color:</strong> {{ $product->color }}</li>
                        @endif
                        <li>
                            <strong>Availability:</strong>
                            @if($product->stock > 0)
                                <span class="stock-in">In Stock ({{ $product->stock }} items)</span>
                            @else
                                <span class="stock-out">Out of Stock</span>
                            @endif
                        </li>
                    </ul>

                    <!-- Add to Cart Section -->
                    <div class="actions-section">
                        <form action="{{ route('cart.add') }}" method="POST" class="d-flex align-items-center flex-wrap">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                                   class="quantity-input" @if($product->stock === 0) disabled @endif>

                            <button type="submit" class="add-to-cart-btn" @if($product->stock === 0) disabled @endif>
                                @if($product->stock > 0)
                                    Add to Cart
                                @else
                                    Sold Out
                                @endif
                            </button>
                        </form>
                    </div>

                    <!-- Product Description -->
                    <div class="description-section">
                        <h2 class="description-title">Product Description</h2>
                        <p>{!! nl2br(e($product->description)) !!}</p>
                    </div>

                    <a href="{{ route('shopPage') }}" class="back-to-shop">
                        <i class="fas fa-arrow-left me-2"></i>Back to Shop
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<hr class="section-divider">

<!-- Review Section -->
<section class="review-section">
    <div class="container">
        <div class="review-header">
            <h2 class="review-title">Customer Reviews</h2>
            <p class="rating-summary">
                {{ number_format($product->reviews->avg('rating'), 1) ?? '0.0' }} / 5 Stars
                (Based on {{ $product->reviews->count() }} reviews)
            </p>
        </div>

        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="alert-custom alert-success">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert-custom alert-error">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            </div>
        @endif

        <!-- Review Form -->
        <div class="review-form-section">
            <h3 class="review-form-title">Write a Review</h3>

            @auth
                <form action="{{ route('reviewStore', $product->id) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold">Your Rating:</label>
                        <div class="star-rating">
                            @for($i = 5; $i >= 1; $i--)
                                <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" required>
                                <label for="star{{ $i }}">{{ $i }} Star{{ $i > 1 ? 's' : '' }}</label>
                            @endfor
                        </div>
                        @error('rating')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="review-body" class="form-label fw-bold">Your Comments:</label>
                        <textarea id="review-body" name="body" rows="4" class="form-control form-control-custom"
                                  placeholder="Share your thoughts about this product..."></textarea>
                        @error('body')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn-submit-review">
                        <i class="fas fa-paper-plane me-2"></i>Submit Review
                    </button>
                </form>
            @else
                <div class="login-prompt">
                    <p class="mb-0">Please <a href="{{ route('showLogInForm') }}">log in</a> to submit a review.</p>
                </div>
            @endauth
        </div>

        <!-- Existing Reviews -->
        <div class="reviews-list">
            <h3 class="reviews-list-title">All Reviews ({{ $product->reviews->count() }})</h3>

            @forelse($product->reviews as $review)
                <div class="review-item">
                    <div class="review-header-info">
                        <span class="reviewer-name">{{ $review->user->name ?? 'User Deleted' }}</span>
                        <span class="review-date">{{ $review->created_at->format('M d, Y') }}</span>
                    </div>

                    <div class="review-rating">
                        <i class="fas fa-star me-1"></i>{{ $review->rating }} / 5
                    </div>

                    <p class="review-body">{{ $review->body }}</p>
                </div>
            @empty
                <div class="no-reviews">
                    <i class="fas fa-comments fa-3x mb-3 text-muted"></i>
                    <p>No reviews yet. Be the first to share your thoughts!</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection
