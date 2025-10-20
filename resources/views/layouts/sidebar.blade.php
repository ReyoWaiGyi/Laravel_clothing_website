<style>
    .sidebar-custom {
        background: linear-gradient(180deg, #000000 0%, #1a1a1a 100%);
        width: 280px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;
        box-shadow: 3px 0 15px rgba(0, 0, 0, 0.3);
        border-right: 3px solid #dc3545;
        overflow-y: auto;
        transition: transform 0.3s ease;
    }

    .sidebar-brand {
        padding: 2rem 1.5rem;
        text-align: center;
        border-bottom: 2px solid #333;
        margin-bottom: 1rem;
    }

    .sidebar-brand h3 {
        color: white;
        font-weight: 700;
        font-size: 1.5rem;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .sidebar-brand .brand-subtitle {
        color: #dc3545;
        font-size: 0.9rem;
        font-weight: 500;
        margin-top: 0.5rem;
    }

    .sidebar-nav {
        padding: 0;
        list-style: none;
        margin: 0;
    }

    .sidebar-nav-item {
        margin-bottom: 0.5rem;
    }

    .sidebar-nav-link {
        display: flex;
        align-items: center;
        padding: 1rem 1.5rem;
        color: #ffffff;
        text-decoration: none;
        font-weight: 500;
        font-size: 1rem;
        transition: all 0.3s ease;
        position: relative;
        border-left: 4px solid transparent;
    }

    .sidebar-nav-link:hover {
        background: rgba(220, 53, 69, 0.1);
        color: #dc3545;
        border-left-color: #dc3545;
        transform: translateX(5px);
        text-decoration: none;
    }

    .sidebar-nav-link.active {
        background: rgba(220, 53, 69, 0.15);
        color: #dc3545;
        border-left-color: #dc3545;
        font-weight: 600;
    }

    .sidebar-nav-link::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 0;
        height: 100%;
        background: linear-gradient(45deg, #dc3545, #ff4757);
        transition: width 0.3s ease;
        z-index: -1;
    }

    .sidebar-nav-link:hover::before {
        width: 100%;
    }

    .sidebar-nav-link:hover {
        color: white;
        border-left-color: #dc3545;
        transform: translateX(0);
    }

    .sidebar-nav-icon {
        width: 20px;
        height: 20px;
        margin-right: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }

    .sidebar-footer {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 1.5rem;
        border-top: 2px solid #333;
        background: rgba(0, 0, 0, 0.5);
    }

    .sidebar-footer-text {
        color: #aaa;
        font-size: 0.8rem;
        text-align: center;
        margin: 0;
    }

    .sidebar-toggle {
        display: none;
        position: fixed;
        top: 20px;
        left: 20px;
        z-index: 1001;
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        font-size: 1.2rem;
        box-shadow: 0 3px 10px rgba(220, 53, 69, 0.4);
        transition: all 0.3s ease;
    }

    .sidebar-toggle:hover {
        background: #c82333;
        transform: scale(1.1);
    }

    /* Admin Dashboard Badge */
    .admin-badge {
        background: linear-gradient(45deg, #dc3545, #ff4757);
        color: white;
        padding: 0.3rem 0.8rem;
        border-radius: 15px;
        font-size: 0.7rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-block;
        margin-top: 0.5rem;
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
        .sidebar-custom {
            transform: translateX(-100%);
            width: 100vw;
            max-width: 300px;
        }

        .sidebar-custom.show {
            transform: translateX(0);
        }

        .sidebar-toggle {
            display: block;
        }

        .sidebar-nav-link {
            padding: 1.2rem 1.5rem;
            font-size: 1.1rem;
        }
    }

    /* Scrollbar Styling */
    .sidebar-custom::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar-custom::-webkit-scrollbar-track {
        background: #333;
    }

    .sidebar-custom::-webkit-scrollbar-thumb {
        background: #dc3545;
        border-radius: 3px;
    }

    .sidebar-custom::-webkit-scrollbar-thumb:hover {
        background: #c82333;
    }
</style>

<!-- Mobile Toggle Button -->
<button class="sidebar-toggle d-md-none" onclick="toggleSidebar()">
    <i class="fas fa-bars"></i>
</button>

<div class="sidebar-custom" id="adminSidebar">
    <!-- Sidebar Brand -->
    <div class="sidebar-brand">
        <h3>Admin Panel</h3>
        <div class="brand-subtitle">Management System</div>
        <span class="admin-badge">Administrator</span>
    </div>

    <!-- Navigation -->
    <ul class="sidebar-nav">
        <li class="sidebar-nav-item">
            <a class="sidebar-nav-link {{ request()->routeIs('showUser') ? 'active' : '' }}"
               href="{{ route('showUser') }}">
                <div class="sidebar-nav-icon">
                    <i class="fas fa-users"></i>
                </div>
                Users
            </a>
        </li>

        <li class="sidebar-nav-item">
            <a class="sidebar-nav-link {{ request()->routeIs('showCategory') ? 'active' : '' }}"
               href="{{ route('showCategory') }}">
                <div class="sidebar-nav-icon">
                    <i class="fas fa-tags"></i>
                </div>
                Categories
            </a>
        </li>

        <li class="sidebar-nav-item">
            <a class="sidebar-nav-link {{ request()->routeIs('showProduct') ? 'active' : '' }}"
               href="{{ route('showProduct') }}">
                <div class="sidebar-nav-icon">
                    <i class="fas fa-box"></i>
                </div>
                Products
            </a>
        </li>

        <!-- Additional Admin Links -->
        <li class="sidebar-nav-item">
            <a class="sidebar-nav-link" href="{{ route('homePage') }}">
                <div class="sidebar-nav-icon">
                    <i class="fas fa-home"></i>
                </div>
                View Website
            </a>
        </li>
    </ul>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <p class="sidebar-footer-text">
            © 2025 Admin Dashboard<br>
            <small>Version 1.0</small>
        </p>
    </div>
</div>

<!-- Overlay for mobile -->
<div class="sidebar-overlay d-md-none" onclick="toggleSidebar()" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.5); z-index: 999;"></div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('adminSidebar');
    const overlay = document.querySelector('.sidebar-overlay');

    if (sidebar.classList.contains('show')) {
        sidebar.classList.remove('show');
        overlay.style.display = 'none';
    } else {
        sidebar.classList.add('show');
        overlay.style.display = 'block';
    }
}

// Close sidebar when clicking outside on mobile
document.addEventListener('click', function(event) {
    const sidebar = document.getElementById('adminSidebar');
    const toggle = document.querySelector('.sidebar-toggle');

    if (window.innerWidth <= 768 &&
        !sidebar.contains(event.target) &&
        !toggle.contains(event.target) &&
        sidebar.classList.contains('show')) {
        toggleSidebar();
    }
});
</script>
