@extends('layouts.app') {{-- Use the master layout --}}

@section('title', 'Product Management') {{-- Optional: set page title --}}

@push('styles')
<style>
    .admin-header {
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        color: white;
        padding: 2rem 0;
        margin-bottom: 2rem;
        border-bottom: 3px solid #dc3545;
    }

    .admin-title {
        font-size: 2.2rem;
        font-weight: 700;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .admin-subtitle {
        color: #dc3545;
        font-size: 1rem;
        font-weight: 500;
        margin-top: 0.5rem;
    }

    .action-bar {
        background: rgba(248, 249, 250, 0.8);
        padding: 1.5rem;
        border-radius: 10px;
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border: 2px solid #e9ecef;
    }

    .btn-add-product {
        background: linear-gradient(45deg, #dc3545, #ff4757);
        border: none;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 3px 10px rgba(220, 53, 69, 0.3);
    }

    .btn-add-product:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
        color: white;
        text-decoration: none;
    }

    .products-count {
        font-size: 1rem;
        color: #6c757d;
        font-weight: 500;
    }

    .table-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        overflow-x: auto;
        border: 2px solid #e9ecef;
    }

    .table-custom {
        margin: 0;
        font-size: 0.9rem;
        min-width: 1200px;
    }

    .table-custom thead {
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        color: white;
    }

    .table-custom thead th {
        border: none;
        padding: 1rem 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.8rem;
        vertical-align: middle;
        white-space: nowrap;
    }

    .table-custom tbody tr {
        border-bottom: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .table-custom tbody tr:hover {
        background-color: rgba(220, 53, 69, 0.05);
    }

    .table-custom tbody td {
        padding: 0.75rem;
        vertical-align: middle;
        border-top: none;
    }

    .product-id {
        font-weight: 600;
        color: #dc3545;
        font-size: 1rem;
    }

    .product-name {
        font-weight: 600;
        color: #000;
        font-size: 0.95rem;
    }

    .category-badge {
        background: rgba(220, 53, 69, 0.1);
        color: #dc3545;
        padding: 0.25rem 0.75rem;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 500;
        display: inline-block;
    }

    .product-thumb {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid #e9ecef;
        transition: transform 0.3s ease;
    }

    .product-thumb:hover {
        transform: scale(2);
        z-index: 10;
        border-color: #dc3545;
    }

    .product-description {
        color: #6c757d;
        font-size: 0.85rem;
        max-width: 200px;
    }

    .price-display {
        font-weight: 700;
        color: #28a745;
        font-size: 1rem;
    }

    .stock-badge {
        padding: 0.3rem 0.7rem;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .stock-high {
        background: rgba(40, 167, 69, 0.1);
        color: #28a745;
    }

    .stock-low {
        background: rgba(255, 193, 7, 0.1);
        color: #ffc107;
    }

    .stock-out {
        background: rgba(220, 53, 69, 0.1);
        color: #dc3545;
    }

    .active-badge {
        background: rgba(40, 167, 69, 0.1);
        color: #28a745;
        padding: 0.25rem 0.6rem;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .inactive-badge {
        background: rgba(108, 117, 125, 0.1);
        color: #6c757d;
        padding: 0.25rem 0.6rem;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        align-items: center;
        flex-wrap: wrap;
    }

    .btn-edit {
        background: transparent;
        border: 2px solid #28a745;
        color: #28a745;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-weight: 500;
        text-decoration: none;
        font-size: 0.8rem;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-edit:hover {
        background: #28a745;
        color: white;
        text-decoration: none;
        transform: scale(1.05);
    }

    .btn-delete {
        background: transparent;
        border: 2px solid #dc3545;
        color: #dc3545;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-weight: 500;
        font-size: 0.8rem;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        cursor: pointer;
    }

    .btn-delete:hover {
        background: #dc3545;
        color: white;
        transform: scale(1.05);
    }

    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #6c757d;
    }

    .empty-state i {
        font-size: 4rem;
        color: #dc3545;
        margin-bottom: 1rem;
    }

    .empty-state h3 {
        color: #000;
        margin-bottom: 0.5rem;
    }

    @media (max-width: 768px) {
        .admin-title {
            font-size: 1.8rem;
        }

        .action-bar {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')

<!-- Admin Header -->
<div class="admin-header">
    <div class="container-fluid">
        <h1 class="admin-title">Product Management</h1>
        <p class="admin-subtitle">Manage your clothing products inventory</p>
    </div>
</div>

<div class="container-fluid">
    <!-- Action Bar -->
    <div class="action-bar">
        <div class="products-count">
            <i class="fas fa-box me-2"></i>
            Total Products: <strong>{{ $products->count() }}</strong>
        </div>
        <a href="{{ route('products.create') }}" class="btn-add-product">
            <i class="fas fa-plus me-2"></i>Add New Product
        </a>
    </div>

    <!-- Products Table -->
    <div class="table-container">
        @if($products->count() > 0)
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag me-1"></i>ID</th>
                        <th><i class="fas fa-tags me-1"></i>Category</th>
                        <th><i class="fas fa-box me-1"></i>Name</th>
                        <th><i class="fas fa-image me-1"></i>Image</th>
                        <th><i class="fas fa-align-left me-1"></i>Description</th>
                        <th><i class="fas fa-dollar-sign me-1"></i>Price</th>
                        <th><i class="fas fa-warehouse me-1"></i>Stock</th>
                        <th><i class="fas fa-ruler me-1"></i>Size</th>
                        <th><i class="fas fa-toggle-on me-1"></i>Active</th>
                        <th><i class="fas fa-calendar me-1"></i>Created</th>
                        <th><i class="fas fa-cogs me-1"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>
                                <span class="product-id">#{{ $product->id }}</span>
                            </td>
                            <td>
                                <span class="category-badge">{{ $product->category->name ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="product-name">{{ $product->name }}</span>
                            </td>
                            <td>
                                @if($product->image)
                                    <img src="{{ asset('images/products/' . $product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="product-thumb">
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="product-description">
                                    {{ Str::limit($product->description, 60, '...') }}
                                </span>
                            </td>
                            <td>
                                <span class="price-display">${{ number_format($product->price, 2) }}</span>
                            </td>
                            <td>
                                <span class="stock-badge {{ $product->stock == 0 ? 'stock-out' : ($product->stock < 10 ? 'stock-low' : 'stock-high') }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td>{{ $product->size ?? '—' }}</td>
                            <td>
                                <span class="{{ $product->is_active ? 'active-badge' : 'inactive-badge' }}">
                                    {{ $product->is_active ? 'Yes' : 'No' }}
                                </span>
                            </td>
                            <td>
                                <span class="text-muted small">{{ $product->created_at->format('M d, Y') }}</span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('products.edit', $product->id) }}" class="btn-edit">
                                        <i class="fas fa-edit me-1"></i>Edit
                                    </a>
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete">
                                            <i class="fas fa-trash me-1"></i>Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <h3>No Products Found</h3>
                <p>Start by adding your first product to the inventory.</p>
                <a href="{{ route('products.create') }}" class="btn-add-product mt-3">
                    <i class="fas fa-plus me-2"></i>Add First Product
                </a>
            </div>
        @endif
    </div>
</div>

@endsection
