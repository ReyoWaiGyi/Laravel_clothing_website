@extends('layouts.app') {{-- Use the master layout --}}

@section('title', 'Edit User') {{-- Optional: set page title --}}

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

    .user-info-badge {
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

    .form-control-disabled {
        background: #e9ecef !important;
        color: #6c757d;
        cursor: not-allowed;
        border-color: #dee2e6;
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
        padding: 0.75rem 2rem;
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
        padding: 0.75rem 2rem;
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

    .password-hint {
        background: rgba(255, 193, 7, 0.1);
        border: 1px solid #ffc107;
        color: #856404;
        padding: 0.75rem;
        border-radius: 8px;
        font-size: 0.85rem;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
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
            margin: 0 1rem;
        }

        .button-group {
            flex-direction: column;
            align-items: center;
        }

        .btn-update, .btn-cancel {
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
        <h1 class="admin-title">Edit User</h1>
        <p class="admin-subtitle">Update user information and settings</p>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="form-container">
                <div class="form-header">
                    <div class="form-icon">
                        <i class="fas fa-user-edit"></i>
                    </div>
                    <h3>Edit User Account</h3>
                    <div class="user-info-badge">
                        Editing: {{ $user->name }}
                    </div>
                </div>

                <form method="POST" action="{{ route('users.update', $user->id) }}">
                    @csrf
                    @method('PUT') {{-- Laravel uses PUT for updates --}}

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-hashtag me-2"></i>User ID
                        </label>
                        <input type="text"
                               class="form-control-custom form-control-disabled"
                               value="{{ $user->id }}"
                               disabled>
                        <div class="help-text">User ID cannot be changed</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-user me-2"></i>Full Name<span class="required">*</span>
                        </label>
                        <input type="text"
                               name="name"
                               class="form-control-custom"
                               value="{{ old('name', $user->name) }}"
                               placeholder="Enter user's full name"
                               required>
                        <div class="help-text">User's display name for the account</div>
                        @error('name')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-envelope me-2"></i>Email Address<span class="required">*</span>
                        </label>
                        <input type="email"
                               name="email"
                               class="form-control-custom"
                               value="{{ old('email', $user->email) }}"
                               placeholder="user@example.com"
                               required>
                        <div class="help-text">Used for login and notifications</div>
                        @error('email')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="form-divider">

                    <div class="form-group">
                        <label class="form-label" for="password">
                            <i class="fas fa-lock me-2"></i>New Password (Optional)
                        </label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control-custom"
                               placeholder="Enter new password or leave blank">
                        <div class="password-hint">
                            <i class="fas fa-info-circle"></i>
                            Leave blank to keep the current password unchanged
                        </div>
                        @error('password')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn-update">
                            <i class="fas fa-save me-2"></i>Update User
                        </button>
                        <a href="{{ route('showUser') }}" class="btn-cancel">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
