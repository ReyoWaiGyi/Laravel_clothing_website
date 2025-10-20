@extends('layouts.app')

@section('title', 'Your Shopping Cart')

@section('content')

<style>
    .cart-header {
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        color: white;
        padding: 3rem 0 2rem 0;
        text-align: center;
        border-bottom: 3px solid #dc3545;
    }

    .cart-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .cart-subtitle {
        font-size: 1.1rem;
        color: #aaa;
    }

    .cart-section {
        padding: 3rem 0;
        min-height: 60vh;
    }

    .empty-cart {
        text-align: center;
        padding: 4rem 2rem;
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        border: 2px dashed #dc3545;
        border-radius: 20px;
    }

    .empty-cart-icon {
        font-size: 5rem;
        color: #dc3545;
        margin-bottom: 1.5rem;
    }

    .empty-cart h3 {
        font-size: 1.8rem;
        color: #000;
        margin-bottom: 1rem;
    }

    .empty-cart p {
        font-size: 1.1rem;
        color: #6c757d;
        margin-bottom: 2rem;
    }

    .btn-shop {
        background: linear-gradient(45deg, #dc3545, #ff4757);
        border: none;
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-block;
    }

    .btn-shop:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
        color: white;
        text-decoration: none;
    }

    .cart-items-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        border: 2px solid #e9ecef;
    }

    .cart-table {
        margin: 0;
    }

    .cart-table thead {
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        color: white;
    }

    .cart-table thead th {
        padding: 1rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.85rem;
        border: none;
    }

    .cart-table tbody tr {
        border-bottom: 1px solid #e9ecef;
        transition: background-color 0.3s ease;
    }

    .cart-table tbody tr:hover {
        background-color: rgba(220, 53, 69, 0.05);
    }

    .cart-table tbody td {
        padding: 1.5rem 1rem;
        vertical-align: middle;
    }

    .product-info-cell {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .product-image {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 10px;
        border: 2px solid #e9ecef;
    }

    .product-details h4 {
        margin: 0 0 0.25rem 0;
        font-size: 1.1rem;
        font-weight: 600;
    }

    .product-details a {
        color: #000;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .product-details a:hover {
        color: #dc3545;
    }

    .product-category {
        font-size: 0.85rem;
        color: #6c757d;
    }

    .price-cell {
        font-weight: 600;
        color: #28a745;
        font-size: 1.1rem;
    }

    .quantity-input {
        width: 70px;
        text-align: center;
        padding: 0.5rem;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        font-weight: 600;
        background: #f8f9fa;
    }

    .quantity-input:disabled {
        cursor: not-allowed;
    }

    .subtotal-cell {
        font-weight: 700;
        color: #dc3545;
        font-size: 1.2rem;
    }

    .btn-remove {
        background: transparent;
        border: 2px solid #dc3545;
        color: #dc3545;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        font-weight: 500;
        font-size: 0.8rem;
        transition: all 0.3s ease;
        cursor: pointer;
        text-transform: uppercase;
    }

    .btn-remove:hover {
        background: #dc3545;
        color: white;
        transform: scale(1.05);
    }

    .order-summary {
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        color: white;
        border-radius: 15px;
        padding: 2rem;
        border: 3px solid #dc3545;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        position: sticky;
        top: 20px;
    }

    .summary-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #333;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
        font-size: 1rem;
    }

    .summary-row.shipping {
        color: #aaa;
    }

    .summary-total {
        display: flex;
        justify-content: space-between;
        margin-top: 1.5rem;
        padding-top: 1.5rem;
        border-top: 2px solid #dc3545;
        font-size: 1.1rem;
    }

    .summary-total .label {
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .summary-total .amount {
        font-weight: 700;
        color: #dc3545;
        font-size: 1.5rem;
    }

    .btn-checkout {
        width: 100%;
        padding: 1rem;
        background: linear-gradient(45deg, #dc3545, #ff4757);
        color: white;
        border: none;
        font-size: 1.1rem;
        font-weight: 700;
        cursor: pointer;
        border-radius: 25px;
        margin-top: 1.5rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
    }

    .btn-checkout:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 20px rgba(220, 53, 69, 0.5);
    }

    .continue-shopping-link {
        display: block;
        text-align: center;
        margin-top: 1rem;
        color: #aaa;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .continue-shopping-link:hover {
        color: #dc3545;
        text-decoration: none;
    }

    @media (max-width: 992px) {
        .cart-title {
            font-size: 2rem;
        }

        .order-summary {
            position: static;
            margin-top: 2rem;
        }

        .cart-table {
            font-size: 0.9rem;
        }

        .product-image {
            width: 60px;
            height: 60px;
        }

        .cart-table thead th,
        .cart-table tbody td {
            padding: 0.75rem 0.5rem;
        }
    }

    @media (max-width: 576px) {
        .product-info-cell {
            flex-direction: column;
            align-items: flex-start;
        }

        .cart-table {
            font-size: 0.85rem;
        }
    }
</style>

<!-- Cart Header -->
<section class="cart-header">
    <div class="container">
        <h1 class="cart-title"><i class="fas fa-shopping-cart me-3"></i>Your Shopping Cart</h1>
        <p class="cart-subtitle">Review your items before checkout</p>
    </div>
</section>

<!-- Cart Content -->
<section class="cart-section">
    <div class="container">
        @if($cartItems->isEmpty())
            <div class="empty-cart">
                <div class="empty-cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3>Your cart is empty!</h3>
                <p>Looks like you haven't added anything to your cart yet.</p>
                <a href="{{ route('shopPage') }}" class="btn-shop">
                    <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                </a>
            </div>
        @else
            <div class="row">
                {{-- Left Column: Cart Items Table --}}
                <div class="col-lg-8 mb-4">
                    <div class="cart-items-container">
                        <table class="table cart-table">
                            <thead>
                                <tr>
                                    <th>Product Details</th>
                                    <th class="text-center">Price</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-end">Subtotal</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cartItems as $item)
                                    @php
                                        $itemTotal = $item->price_at_addition * $item->quantity;
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="product-info-cell">
                                                <img src="{{ asset('images/products/' . ($item->product->image ?? 'placeholder.png')) }}"
                                                     alt="{{ $item->product->name }}"
                                                     class="product-image">
                                                <div class="product-details">
                                                    <h4>
                                                        <a href="{{ route('productDetails', $item->product->slug) }}">
                                                            {{ $item->product->name }}
                                                        </a>
                                                    </h4>
                                                    <div class="product-category">
                                                        <i class="fas fa-tag me-1"></i>{{ $item->product->category->name ?? 'N/A' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center price-cell">
                                            ${{ number_format($item->price_at_addition, 2) }}
                                        </td>
                                        <td class="text-center">
                                            <input type="number"
                                                   value="{{ $item->quantity }}"
                                                   min="1"
                                                   disabled
                                                   class="quantity-input">
                                        </td>
                                        <td class="text-end subtotal-cell">
                                            ${{ number_format($itemTotal, 2) }}
                                        </td>
                                        <td class="text-center">
                                            <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn-remove">
                                                    <i class="fas fa-trash me-1"></i>Remove
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Right Column: Order Summary --}}
                <div class="col-lg-4">
                    <div class="order-summary">
                        <h3 class="summary-title"><i class="fas fa-receipt me-2"></i>Order Summary</h3>

                        <div class="summary-row">
                            <span>Items Subtotal:</span>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </div>

                        <div class="summary-row shipping">
                            <span>Shipping Estimate:</span>
                            <span>$5.00</span>
                        </div>

                        <div class="summary-total">
                            <span class="label">Grand Total:</span>
                            <span class="amount">${{ number_format($subtotal + 5, 2) }}</span>
                        </div>

                        <button class="btn-checkout">
                            <i class="fas fa-lock me-2"></i>Proceed to Checkout
                        </button>

                        <a href="{{ route('shopPage') }}" class="continue-shopping-link">
                            <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

@endsection
