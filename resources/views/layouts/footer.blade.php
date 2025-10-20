<style>
    .footer-custom {
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        border-top: 3px solid #dc3545;
        color: #ffffff;
        margin-top: 5rem;
    }

    .footer-section {
        padding: 2rem 0 1rem 0;
    }

    .footer-title {
        color: #ffffff;
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .social-newsletter-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 2rem;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
    }

    .social-links {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .social-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        background: linear-gradient(45deg, #dc3545, #ff4757);
        color: #ffffff;
        border-radius: 50%;
        text-decoration: none;
        font-size: 1.2rem;
        transition: all 0.3s ease;
        box-shadow: 0 3px 10px rgba(220, 53, 69, 0.3);
    }

    .social-link:hover {
        transform: translateY(-3px) scale(1.1);
        box-shadow: 0 5px 20px rgba(220, 53, 69, 0.5);
        color: #ffffff;
    }

    .newsletter-section {
        background-color: rgba(220, 53, 69, 0.1);
        border: 1px solid #dc3545;
        border-radius: 15px;
        padding: 1.5rem;
        text-align: center;
        flex: 1;
        max-width: 500px;
    }

    .newsletter-text {
        color: #ffffff;
        font-size: 1rem;
        margin-bottom: 1rem;
        line-height: 1.4;
    }

    .newsletter-btn {
        background: linear-gradient(45deg, #dc3545, #ff4757);
        border: none;
        color: #ffffff;
        padding: 0.6rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
        box-shadow: 0 3px 15px rgba(220, 53, 69, 0.4);
        font-size: 0.9rem;
    }

    .newsletter-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 25px rgba(220, 53, 69, 0.6);
        color: #ffffff;
    }

    .footer-logo-section {
        padding: 2rem 0;
        border-top: 1px solid #333;
        border-bottom: 1px solid #333;
    }

    .footer-logo {
        max-height: 80px;
        width: auto;
        filter: brightness(1.2);
        margin-bottom: 1.5rem;
    }

    .footer-links {
        display: flex;
        justify-content: center;
        gap: 2rem;
        flex-wrap: wrap;
        margin-top: 1rem;
    }

    .footer-link {
        color: #ffffff;
        text-decoration: none;
        font-weight: 500;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        transition: all 0.3s ease;
        position: relative;
    }

    .footer-link:hover {
        color: #dc3545;
        background-color: rgba(220, 53, 69, 0.1);
        transform: translateY(-2px);
    }

    .footer-link::after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: 0;
        left: 50%;
        background-color: #dc3545;
        transition: all 0.3s ease;
    }

    .footer-link:hover::after {
        width: 80%;
        left: 10%;
    }

    .footer-copyright {
        background-color: #000000;
        padding: 1.5rem 0;
        margin: 0;
        font-size: 0.9rem;
        color: #aaa;
        border-top: 1px solid #333;
    }

    .footer-copyright strong {
        color: #dc3545;
    }

    @media (max-width: 768px) {
        .footer-title {
            font-size: 1.5rem;
        }

        .social-newsletter-row {
            flex-direction: column;
            gap: 1.5rem;
        }

        .social-links {
            gap: 1rem;
            justify-content: center;
        }

        .social-link {
            width: 45px;
            height: 45px;
            font-size: 1rem;
        }

        .newsletter-section {
            padding: 1.5rem;
            max-width: 100%;
        }

        .newsletter-text {
            font-size: 0.9rem;
        }

        .footer-links {
            gap: 1rem;
            flex-direction: column;
            align-items: center;
        }

        .footer-link {
            padding: 0.4rem 0.8rem;
        }
    }
</style>

<footer class="footer-custom">
    <div class="container">
        <!-- Social Media and Newsletter Section -->
        <div class="footer-section text-center">
            <h2 class="footer-title">Connect with us</h2>

            <div class="social-newsletter-row">
                <div class="social-links">
                    <a href="#" class="social-link" title="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="social-link" title="Twitter/X">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="social-link" title="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="social-link" title="Pinterest">
                        <i class="fab fa-pinterest"></i>
                    </a>
                    <a href="#" class="social-link" title="LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>

                <div class="newsletter-section">
                    <div class="newsletter-text">
                        <strong>Want $20 off?</strong> Sign up for our Newsletter.<br>
                        Sign up for SMS alerts and be the first to know!
                    </div>
                    <a href="{{ route('showRegisterForm') }}" class="newsletter-btn">
                        <i class="fas fa-envelope me-2"></i>Get in the Loop
                    </a>
                </div>
            </div>
        </div>

        <!-- Logo and Links Section -->
        <div class="footer-logo-section text-center">
            <div class="mb-4">
                <img src="{{ asset('images/products/Page logo.png') }}" alt="Company Logo" class="footer-logo">
            </div>

            <div class="footer-links">
                <a href="#" class="footer-link">Privacy Policy</a>
                <a href="#" class="footer-link">Terms and Conditions</a>
                <a href="#" class="footer-link">Accessibility Statement</a>
            </div>
        </div>
    </div>

    <!-- Copyright Section -->
    <div class="footer-copyright text-center">
        <div class="container">
            <p>&copy; 2025 <strong>Reyo Clothing</strong>. All rights reserved. | Designed with ❤️</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
