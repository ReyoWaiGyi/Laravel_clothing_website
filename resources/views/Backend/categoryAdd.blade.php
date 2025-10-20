@extends('layouts.app') {{-- Use the master layout --}}

@section('title', 'Add New Category') {{-- Optional: set page title --}}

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
        background: linear-gradient(45deg, #dc3545, #ff4757);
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

    .form-control-custom {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        width: 100%;
        background: #f8f9fa;
    }

    .form-control-custom:focus {
        border-color: #dc3545;
        box-shadow: 0 0 15px rgba(220, 53, 69, 0.2);
        background: white;
        outline: none;
    }

    .form-control-custom:hover {
        border-color: #dc3545;
        background: white;
    }

    .textarea-custom {
        resize: vertical;
        min-height: 120px;
    }

    .button-group {
        display: flex;
        gap: 1rem;
        justify-content: center;
        margin-top: 2rem;
        padding-top: 1rem;
        border-top: 2px solid #f8f9fa;
    }

    .btn-submit {
        background: linear-gradient(45deg, #dc3545, #ff4757);
        border: none;
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 25px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 3px 15px rgba(220, 53, 69, 0.3);
        cursor: pointer;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(220, 53, 69, 0.4);
    }

    .btn-back {
        background: transparent;
        border: 2px solid #6c757d;
        color: #6c757d;
        padding: 0.75rem 2rem;
        border-radius: 25px;
        font-weight: 600;
        text-decoration: none;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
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
        background: linear-gradient(90deg, transparent, #dc3545, transparent);
        border: none;
        margin: 2rem 0;
    }

    @media (max-width: 768px) {
        .admin-title {
            font-size: 1.8rem;
        }

        .form-container {
            padding: 1.5rem;
            margin: 0 1rem;
        }

        .button-group {
            flex-direction: column;
            align-items: center;
        }

        .btn-submit, .btn-back {
            width: 100%;
            margin-bottom: 0.5rem;
        }
    }
</style>
@endpush

@section('content')

<!-- Admin Header -->
<div class="admin-header">
    <div class="container">
        <h1 class="admin-title">Add New Category</h1>
        <p class="admin-subtitle">Create a new product category</p>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="form-container">
                <div class="form-header">
                    <div class="form-icon">
                        <i class="fas fa-plus"></i>
                    </div>
                    <h3>Create New Category</h3>
                </div>

                <form method="POST" action="{{ route('categories.store') }}">
                    @csrf

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-tag me-2"></i>Category Name<span class="required">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               class="form-control-custom"
                               value="{{ old('name') }}"
                               placeholder="Enter category name (e.g., T-Shirts, Jeans)"
                               required>
                        <div class="help-text">Choose a clear, descriptive name for your category</div>
                        @error('name')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-link me-2"></i>URL Slug<span class="required">*</span>
                        </label>
                        <input type="text"
                               name="slug"
                               class="form-control-custom"
                               value="{{ old('slug') }}"
                               placeholder="enter-url-friendly-slug"
                               required>
                        <div class="help-text">URL-friendly version (lowercase, hyphens only)</div>
                        @error('slug')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="form-divider">

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-align-left me-2"></i>Description (Optional)
                        </label>
                        <textarea name="description"
                                  class="form-control-custom textarea-custom"
                                  placeholder="Provide a brief description of this category...">{{ old('description') }}</textarea>
                        <div class="help-text">Help customers understand what products belong in this category</div>
                        @error('description')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save me-2"></i>Create Category
                        </button>
                        <a href="{{ route('showCategory') }}" class="btn-back">
                            <i class="fas fa-arrow-left me-2"></i>Back to Categories
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
