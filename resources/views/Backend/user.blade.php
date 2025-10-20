@extends('layouts.app') {{-- Use the master layout --}}

@section('title', 'User Management') {{-- Optional: set page title --}}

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

    .users-count {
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

    .user-id {
        font-weight: 600;
        color: #dc3545;
        font-size: 1.1rem;
    }

    .user-name {
        font-weight: 600;
        color: #000;
        font-size: 1rem;
    }

    .user-email {
        color: #6c757d;
        font-size: 0.9rem;
    }

    .user-date {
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
        <h1 class="admin-title">User Management</h1>
        <p class="admin-subtitle">Manage system users and administrators</p>
    </div>
</div>

<div class="container">
    <!-- Action Bar -->
    <div class="action-bar">
        <div class="users-count">
            <i class="fas fa-users me-2"></i>
            Total Users: <strong>{{ $users->count() }}</strong>
        </div>
    </div>

    <!-- Users Table -->
    <div class="table-container">
        @if($users->count() > 0)
            <table class="table table-custom">
                <thead>
                    <tr>
                        <th><i class="fas fa-hashtag me-2"></i>ID</th>
                        <th><i class="fas fa-user me-2"></i>Name</th>
                        <th><i class="fas fa-envelope me-2"></i>Email</th>
                        <th><i class="fas fa-calendar me-2"></i>Created At</th>
                        <th><i class="fas fa-cogs me-2"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>
                                <span class="user-id">#{{ $user->id }}</span>
                            </td>
                            <td>
                                <span class="user-name">{{ $user->name }}</span>
                            </td>
                            <td>
                                <span class="user-email">{{ $user->email }}</span>
                            </td>
                            <td>
                                <span class="user-date">{{ $user->created_at->format('M d, Y') }}</span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn-edit">
                                        <i class="fas fa-edit me-1"></i>Edit
                                    </a>
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?')">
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
                <i class="fas fa-users"></i>
                <h3>No Users Found</h3>
                <p>There are currently no users in the system.</p>
            </div>
        @endif
    </div>
</div>

@endsection
