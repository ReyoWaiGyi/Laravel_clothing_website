@extends('layouts.app') {{-- Use the master layout --}}

@section('title', 'Category Management') {{-- Optional: set page title --}}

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

    .btn-add-category {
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

    .btn-add-category:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
        color: white;
        text-decoration: none;
    }

    .categories-count {
        font-size: 1rem;
        color: #6c757d;
        font-weight: 500;
    }

    .table-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        border: 2px solid #e9ecef;
    }

    .table-custom {
        margin: 0;
        font-size: 0.95rem;
    }

    .table-custom thead {
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        color: white;
    }

    .table-custom thead th {
        border: none;
        padding: 1rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.85rem;
        vertical-align: middle;
    }

    .table-custom tbody tr {
        border-bottom: 1px solid #e9ecef;
        transition: all 0.3s ease;
    }

    .table-custom tbody tr:hover {
        background-color: rgba(220, 53, 69, 0.05);
        transform: scale(1.01);
    }

    .table-custom tbody td {
        padding: 1rem;
        vertical-align: middle;
        border-top: none;
    }

    .category-id {
        font-weight: 600;
        color: #dc3545;
        font-size: 1.1rem;
    }

    .category-name {
        font-weight: 600;
        color: #000;
        font-size: 1rem;
    }

    .category-slug {
        background: rgba(220, 53, 69, 0.1);
        color: #dc3545;
        padding: 0.3rem 0.8rem;
        border-radius: 15px;
        font-size: 0.85rem;
        font-weight: 500;
        display: inline-block;
    }

    .category-description {
        color: #6c757d;
        max-width: 250px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .category-date {
        color: #6c757d;
        font-size: 0.9rem;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        align-items: center;
    }

    .btn-edit {
        background: transparent;
        border: 2px solid #28a745;
        color: #28a745;
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-weight: 500;
        text-decoration: none;
        font-size: 0.85rem;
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
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-weight: 500;
        font-size: 0.85rem;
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

        .table-container {
            overflow-x: auto;
        }

        .action-buttons {
            flex-direction: column;
            gap: 0.3rem;
        }

        .btn-edit, .btn-delete {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')

<!-- Admin Header -->
<div class="admin-header">
    <div class="container">
        <h1 class="admin-title">Category Management</h1>
        <p class="admin-subtitle">Manage your product categories</p>
    </div>
</div>

<div class="container">
    <!-- Action Bar -->
    <div class="action-bar">
        <div class="categories-count">
            <i class="fas fa-tags me-2"></i>
            Total Categories: <strong>{{ $categories->count() }}</strong>
        </div>
        <a href="{{ route('categories.create') }}" class="btn-add-category">
            <i class="fas fa-plus me-2"></i>Add New Category
        </a>
    </div>

    <!-- Categories Table -->
    <div class="table-container">
        @if($categories->count() > 0)
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag me-2"></i>ID</th>
                        <th><i class="fas fa-tag me-2"></i>Name</th>
                        <th><i class="fas fa-link me-2"></i>Slug</th>
                        <th><i class="fas fa-align-left me-2"></i>Description</th>
                        <th><i class="fas fa-calendar me-2"></i>Created At</th>
                        <th><i class="fas fa-cogs me-2"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td>
                                <span class="category-id">#{{ $category->id }}</span>
                            </td>
                            <td>
                                <span class="category-name">{{ $category->name }}</span>
                            </td>
                            <td>
                                <span class="category-slug">{{ $category->slug }}</span>
                            </td>
                            <td>
                                <span class="category-description" title="{{ $category->description }}">
                                    {{ Str::limit($category->description, 40, '...') }}
                                </span>
                            </td>
                            <td>
                                <span class="category-date">{{ $category->created_at->format('M d, Y') }}</span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('categories.edit', $category->id) }}" class="btn-edit">
                                        <i class="fas fa-edit me-1"></i>Edit
                                    </a>
                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this category?')">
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
                <i class="fas fa-tags"></i>
                <h3>No Categories Found</h3>
                <p>Start by creating your first category to organize your products.</p>
                <a href="{{ route('categories.create') }}" class="btn-add-category mt-3">
                    <i class="fas fa-plus me-2"></i>Create First Category
                </a>
            </div>
        @endif
    </div>
</div>

@endsection
