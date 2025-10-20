<style>
    .navbar-custom {
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        border-bottom: 3px solid #dc3545;
        box-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }

    .navbar-brand img {
        height: 45px;
        width: auto;
        filter: brightness(1.1);
    }

    .navbar-nav .nav-link {
        color: #ffffff !important;
        font-weight: 500;
        padding: 0.75rem 1rem !important;
        transition: all 0.3s ease;
        position: relative;
    }

    .navbar-nav .nav-link:hover {
        color: #dc3545 !important;
        transform: translateY(-2px);
    }

    .navbar-nav .nav-link::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: 0;
        left: 50%;
        background-color: #dc3545;
        transition: all 0.3s ease;
    }

    .navbar-nav .nav-link:hover::after {
        width: 80%;
        left: 10%;
    }

    .dropdown-menu {
        background-color: #1a1a1a;
        border: 1px solid #dc3545;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.4);
    }

    .dropdown-item {
        color: #ffffff !important;
        transition: all 0.3s ease;
        padding: 0.75rem 1.5rem;
    }

    .dropdown-item:hover {
        background-color: #dc3545;
        color: #ffffff !important;
        transform: translateX(5px);
    }

    .dropdown-divider {
        border-color: #dc3545;
        margin: 0.25rem 0;
    }

    .search-form {
        position: relative;
    }

    .search-input {
        background-color: #2a2a2a;
        border: 2px solid #444;
        color: #ffffff;
        border-radius: 25px;
        padding: 0.5rem 1rem;
        width: 250px;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        background-color: #333;
        border-color: #dc3545;
        color: #ffffff;
        box-shadow: 0 0 10px rgba(220, 53, 69, 0.3);
        outline: none;
    }

    .search-input::placeholder {
        color: #aaa;
    }

    .search-btn {
        background-color: #dc3545;
        border: none;
        color: white;
        border-radius: 20px;
        padding: 0.5rem 1rem;
        margin-left: 0.5rem;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .search-btn:hover {
        background-color: #c82333;
        transform: scale(1.05);
        box-shadow: 0 3px 10px rgba(220, 53, 69, 0.4);
    }

    .user-info {
        color: #ffffff;
        margin: 0;
        padding: 0.5rem 0;
        font-weight: 500;
    }

    .user-info strong {
        color: #dc3545;
    }

    .btn-logout {
        background-color: transparent;
        border: 2px solid #dc3545;
        color: #dc3545;
        border-radius: 20px;
        padding: 0.4rem 1rem;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .btn-logout:hover {
        background-color: #dc3545;
        color: #ffffff;
        transform: scale(1.05);
    }

    .login-link {
        color: #ffffff;
        margin: 0;
        padding: 0.5rem 0;
    }

    .login-link a {
        color: #dc3545;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .login-link a:hover {
        color: #ffffff;
        text-shadow: 0 0 5px #dc3545;
    }

    .cart-link {
        background: linear-gradient(45deg, #dc3545, #ff4757);
        color: #ffffff !important;
        border-radius: 25px;
        padding: 0.6rem 1.2rem !important;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 3px 10px rgba(220, 53, 69, 0.3);
    }

    .cart-link:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.5);
        color: #ffffff !important;
    }

    .navbar-toggler {
        border-color: #dc3545;
    }

    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28220, 53, 69, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }

    @media (max-width: 991px) {
        .search-input {
            width: 200px;
        }

        .navbar-nav {
            text-align: center;
            padding-top: 1rem;
        }

        .user-info, .login-link {
            text-align: center;
            padding: 0.75rem 0;
        }
    }
</style>

<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container-fluid">
        <!-- Logo / Site Name -->
        <a class="navbar-brand" href="/">
            <img src="{{asset('images/products/Page logo.png')}}" alt="Logo">
        </a>

        <!-- Mobile Toggle Button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Navigation Links -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="/">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('shopPage') }}">Shop</a>
                </li>

                {{-- Dropdown Structure for cleaner look --}}
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Categories
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('shopPage') }}">View All Products</a></li>
                        <li><hr class="dropdown-divider"></li>
                        @foreach($categories as $category)
                            {{-- Pass the category slug as a query string 'category' --}}
                            <li>
                                <a class="dropdown-item" href="{{ route('shopPage', ['category' => $category->slug]) }}">
                                    {{ $category->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('aboutUs') }}">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('contactUs') }}">Contact Us</a>
                </li>
            </ul>



            <!-- User Authentication Section -->
            <div class="d-flex align-items-center">
                @if(Auth::check())
                    <p class="user-info me-3">Hello, <strong>{{ Auth::user()->name }}</strong>!</p>
                    <form method="POST" action="{{ route('logout') }}" class="me-3">
                        @csrf
                        <button type="submit" class="btn btn-logout">Log out</button>
                    </form>
                @else
                    <p class="login-link me-3">You are not logged in. <a href="{{ route('showLogInForm') }}">Sign In</a></p>
                @endif

                <a href="{{ route('cart.show') }}" class="cart-link">
                    <i class="fas fa-shopping-cart me-1"></i>Cart
                </a>
            </div>
        </div>
    </div>
</nav>
