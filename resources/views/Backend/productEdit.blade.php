@extends('layouts.app') {{-- Use the master layout --}}

@section('title', 'Edit Product') {{-- Optional: set page title --}}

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

    .form-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        padding: 2.5rem;
        border: 2px solid #e9ecef;
    }

    .form-header {
        text-align: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f8f9fa;
    }

    .form-icon {
        background: linear-gradient(45deg, #28a745, #20c997);
        color: white;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.5rem;
    }

    .form-header h3 {
        color: #000;
        font-weight: 600;
        margin: 0;
    }

    .product-info-badge {
        background: rgba(220, 53, 69, 0.1);
        border: 1px solid #dc3545;
        color: #dc3545;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-block;
        margin-top: 0.5rem;
    }

    .form-section-title {
        font-size: 1.2rem;
        font-weight: 600;
        color: #000;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #28a745;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        color: #000;
        font-weight: 600;
        margin-bottom: 0.5rem;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.9rem;
    }

    .form-label .required {
        color: #dc3545;
        margin-left: 0.25rem;
    }

    .form-control-custom, .form-select-custom {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        width: 100%;
        background: #f8f9fa;
    }

    .form-control-custom:focus, .form-select-custom:focus {
        border-color: #dc3545;
        box-shadow: 0 0 15px rgba(220, 53, 69, 0.2);
        background: white;
        outline: none;
    }

    .form-control-custom:hover, .form-select-custom:hover {
        border-color: #dc3545;
        background: white;
    }

    .form-control-disabled {
        background: #e9ecef !important;
        color: #6c757d;
        cursor: not-allowed;
        border-color: #dee2e6;
    }

    .textarea-custom {
        resize: vertical;
        min-height: 120px;
    }

    .current-image-wrapper {
        margin-top: 1rem;
        text-align: center;
        padding: 1rem;
        background: rgba(220, 53, 69, 0.05);
        border-radius: 10px;
        border: 2px dashed #dc3545;
    }

    .current-image {
        max-width: 200px;
        height: auto;
        border-radius: 10px;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
    }

    .current-image-label {
        display: block;
        margin-bottom: 0.5rem;
        color: #dc3545;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .file-input-custom {
        border: 2px dashed #dc3545;
        border-radius: 10px;
        padding: 1.5rem;
        text-align: center;
        background: rgba(220, 53, 69, 0.05);
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .file-input-custom:hover {
        background: rgba(220, 53, 69, 0.1);
        border-color: #c82333;
    }

    .file-input-custom input[type="file"] {
        display: block;
        width: 100%;
        padding: 0.5rem;
        cursor: pointer;
        font-size: 0.9rem;
    }

    .file-upload-icon {
        color: #dc3545;
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .file-upload-text {
        color: #6c757d;
        margin: 0;
        font-weight: 500;
    }

    .button-group {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 2rem;
        padding-top: 1rem;
        border-top: 2px solid #f8f9fa;
    }

    .btn-update {
        background: linear-gradient(45deg, #28a745, #20c997);
        border: none;
        color: white;
        padding: 0.75rem 2.5rem;
        border-radius: 25px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 3px 15px rgba(40, 167, 69, 0.3);
        cursor: pointer;
    }

    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(40, 167, 69, 0.4);
    }

    .btn-cancel {
        background: transparent;
        border: 2px solid #6c757d;
        color: #6c757d;
        padding: 0.75rem 2.5rem;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }

    .btn-cancel:hover {
        background: #6c757d;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
    }

    .help-text {
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 0.25rem;
        font-style: italic;
    }

    .form-divider {
        height: 2px;
        background: linear-gradient(90deg, transparent, #28a745, transparent);
        border: none;
        margin: 2rem 0;
    }

    @media (max-width: 768px) {
        .admin-title {
            font-size: 1.8rem;
        }

        .form-container {
            padding: 1.5rem;
        }

        .button-group {
            flex-direction: column;
        }

        .btn-update, .btn-cancel {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

<!-- Admin Header -->
<div class="admin-header">
    <div class="container">
        <h1 class="admin-title">Edit Product</h1>
        <p class="admin-subtitle">Update product information</p>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="form-container">
                <div class="form-header">
                    <div class="form-icon">
                        <i class="fas fa-edit"></i>
                    </div>
                    <h3>Edit Product Details</h3>
                    <div class="product-info-badge">
                        Editing: {{ $product->name }}
                    </div>
                </div>

                <form method="POST" enctype="multipart/form-data" action="{{ route('products.update', $product->id) }}">
                    @csrf
                    @method('PUT') {{-- Laravel uses PUT for updates --}}

                    <!-- Basic Information Section -->
                    <h4 class="form-section-title"><i class="fas fa-info-circle me-2"></i>Basic Information</h4>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-hashtag me-2"></i>Product ID
                                </label>
                                <input type="text" class="form-control-custom form-control-disabled" value="{{ $product->id }}" disabled>
                                <div class="help-text">Product ID cannot be changed</div>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-tags me-2"></i>Category<span class="required">*</span>
                                </label>
                                <select name="category_id" class="form-select-custom" required>
                                    <option value="">-- Select Category --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ (old('category_id', $product->category_id) == $category->id) ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="help-text">Choose the product category</div>
                                @error('category_id')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-box me-2"></i>Product Name<span class="required">*</span>
                                </label>
                                <input type="text" name="name" class="form-control-custom" value="{{ old('name', $product->name) }}" placeholder="Product name" required>
                                <div class="help-text">Enter the product name</div>
                                @error('name')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-link me-2"></i>URL Slug<span class="required">*</span>
                                </label>
                                <input type="text" name="slug" class="form-control-custom" value="{{ old('slug', $product->slug) }}" placeholder="url-friendly-slug" required>
                                <div class="help-text">URL-friendly version (lowercase, hyphens)</div>
                                @error('slug')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-image me-2"></i>Product Image
                        </label>

                        @if(isset($product) && $product->image)
                            <div class="current-image-wrapper">
                                <span class="current-image-label">Current Image:</span>
                                <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}" class="current-image">
                            </div>
                        @endif

                        <div class="file-input-custom mt-3">
                            <div class="file-upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <p class="file-upload-text mb-2">Upload new image (optional)</p>
                            <input type="file" name="image" accept="image/*" class="form-control">
                            <small class="text-muted">Leave empty to keep current image</small>
                        </div>
                        @error('image')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-align-left me-2"></i>Description
                        </label>
                        <textarea name="description" class="form-control-custom textarea-custom" placeholder="Enter detailed product description...">{{ old('description', $product->description ?? '') }}</textarea>
                        <div class="help-text">Provide a detailed description of the product</div>
                        @error('description')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="form-divider">

                    <!-- Pricing & Inventory Section -->
                    <h4 class="form-section-title"><i class="fas fa-dollar-sign me-2"></i>Pricing & Inventory</h4>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-money-bill-wave me-2"></i>Price ($)<span class="required">*</span>
                                </label>
                                <input type="number" step="0.01" name="price" class="form-control-custom" value="{{ old('price', $product->price) }}" placeholder="0.00" required>
                                <div class="help-text">Product price in USD</div>
                                @error('price')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-warehouse me-2"></i>Stock Quantity<span class="required">*</span>
                                </label>
                                <input type="number" name="stock" class="form-control-custom" value="{{ old('stock', $product->stock) }}" placeholder="0" required>
                                <div class="help-text">Available quantity in stock</div>
                                @error('stock')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="form-divider">

                    <!-- Product Details Section -->
                    <h4 class="form-section-title"><i class="fas fa-list-alt me-2"></i>Product Details</h4>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-certificate me-2"></i>Brand
                                </label>
                                <input type="text" name="brand" class="form-control-custom" value="{{ old('brand', $product->brand ?? '') }}" placeholder="e.g., Nike, Adidas">
                                <div class="help-text">Product brand name</div>
                                @error('brand')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-ruler me-2"></i>Size
                                </label>
                                <input type="text" name="size" class="form-control-custom" value="{{ old('size', $product->size ?? '') }}" placeholder="e.g., S, M, L, XL">
                                <div class="help-text">Product size</div>
                                @error('size')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-palette me-2"></i>Color
                                </label>
                                <input type="text" name="color" class="form-control-custom" value="{{ old('color', $product->color ?? '') }}" placeholder="e.g., Black, White, Red">
                                <div class="help-text">Product color</div>
                                @error('color')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn-update">
                            <i class="fas fa-save me-2"></i>Update Product
                        </button>
                        <a href="{{ route('showProduct') }}" class="btn-cancel">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
