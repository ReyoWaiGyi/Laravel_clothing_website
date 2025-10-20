@extends('layouts.app') {{-- Use the master layout --}}

@section('title', 'Log In') {{-- Optional: set page title --}}

@push('styles')

    <style>
        body {
            background: linear-gradient(135deg, #000000 0%, #333333 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 420px;
            width: 100%;
        }

        .login-header {
            background: linear-gradient(135deg, #dc3545 0%, #000000 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .login-header h2 {
            margin: 0;
            font-weight: 600;
            font-size: 1.8rem;
        }

        .login-header .subtitle {
            margin-top: 8px;
            opacity: 0.9;
            font-size: 0.95rem;
        }

        .login-body {
            padding: 40px 30px;
        }

        .form-floating {
            margin-bottom: 20px;
        }

        .form-floating>.form-control {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 12px 15px;
            height: auto;
            transition: all 0.3s ease;
        }

        .form-floating>.form-control:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
        }

        .form-floating>label {
            color: #6c757d;
            font-weight: 500;
        }

        .btn-login {
            background: linear-gradient(135deg, #dc3545 0%, #000000 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(220, 53, 69, 0.4);
            background: linear-gradient(135deg, #000000 0%, #dc3545 100%);
        }

        .error-container {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 25px;
        }

        .error-container ul {
            margin: 0;
            padding-left: 20px;
            color: #721c24;
        }

        .error-container li {
            margin-bottom: 5px;
            font-weight: 500;
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
        }

        .register-link a {
            color: #dc3545;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .register-link a:hover {
            color: #000000;
            text-decoration: underline;
        }

        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            z-index: 10;
        }

        .form-floating {
            position: relative;
        }

        .welcome-text {
            text-align: center;
            margin-bottom: 30px;
            color: #6c757d;
        }

        .welcome-text h3 {
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
        }

        @media (max-width: 576px) {
            .login-card {
                margin: 10px;
                border-radius: 10px;
            }

            .login-header {
                padding: 25px 20px;
            }

            .login-body {
                padding: 30px 20px;
            }
        }
    </style>


@endpush

@section('content')

    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2><i class="fas fa-sign-in-alt me-2"></i>Welcome Back</h2>
                <div class="subtitle">Sign in to your account</div>
            </div>

            <div class="login-body">
                <!-- Show validation errors if any -->
                @if ($errors->any())
                    <div class="error-container">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li><i class="fas fa-exclamation-circle me-1"></i>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="welcome-text">
                    <h3>Sign In</h3>
                    <p class="mb-0">Enter your credentials to access your account</p>
                </div>

                <form method="POST" action="/logIn">
                    @csrf

                    <div class="form-floating">
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}"
                            placeholder="Email Address" required>
                        <label for="email">Email Address</label>
                        <i class="fas fa-envelope input-icon"></i>
                    </div>

                    <div class="form-floating">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password"
                            required>
                        <label for="password">Password</label>
                        <i class="fas fa-lock input-icon"></i>
                    </div>

                    <button type="submit" class="btn btn-danger btn-login">
                        <i class="fas fa-sign-in-alt me-2"></i>Sign In
                    </button>
                </form>

                <div class="register-link">
                    <p class="mb-0">Don't have an account?
                        <a href="{{route('showRegisterForm')}}"><i class="fas fa-user-plus me-1"></i>Register</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

@endsection

