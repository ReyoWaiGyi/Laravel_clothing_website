@extends('layouts.app') {{-- Use the master layout --}}

@section('title', 'Contact Us') {{-- Optional: set page title --}}

@section('content')

<style>
    .contact-header {
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        color: white;
        padding: 4rem 0;
        text-align: center;
        border-bottom: 3px solid #dc3545;
    }

    .contact-title {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .contact-subtitle {
        font-size: 1.2rem;
        color: #aaa;
    }

    .contact-section {
        padding: 5rem 0;
    }

    .contact-card {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border: 2px solid #e9ecef;
        height: 100%;
        transition: all 0.3s ease;
    }

    .contact-card:hover {
        transform: translateY(-5px);
        border-color: #dc3545;
        box-shadow: 0 15px 40px rgba(220, 53, 69, 0.2);
    }

    .contact-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(45deg, #dc3545, #ff4757);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin: 0 auto 1.5rem;
    }

    .contact-card h3 {
        font-size: 1.5rem;
        font-weight: 600;
        color: #000;
        margin-bottom: 1rem;
    }

    .contact-card p {
        color: #6c757d;
        line-height: 1.6;
        margin-bottom: 0.5rem;
    }

    .contact-card a {
        color: #dc3545;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s ease;
    }

    .contact-card a:hover {
        color: #000;
    }

    .form-section {
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        padding: 5rem 0;
        color: white;
    }

    .form-container {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        padding: 3rem;
        backdrop-filter: blur(10px);
        border: 2px solid rgba(220, 53, 69, 0.3);
    }

    .form-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 2rem;
        text-align: center;
        color: white;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        color: white;
        font-weight: 600;
        margin-bottom: 0.5rem;
        display: block;
    }

    .form-control-contact {
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        padding: 0.75rem 1rem;
        background: rgba(255, 255, 255, 0.1);
        color: white;
        transition: all 0.3s ease;
        width: 100%;
    }

    .form-control-contact:focus {
        border-color: #dc3545;
        background: rgba(255, 255, 255, 0.15);
        color: white;
        outline: none;
        box-shadow: 0 0 15px rgba(220, 53, 69, 0.3);
    }

    .form-control-contact::placeholder {
        color: rgba(255, 255, 255, 0.5);
    }

    textarea.form-control-contact {
        min-height: 150px;
        resize: vertical;
    }

    .btn-send {
        background: linear-gradient(45deg, #dc3545, #ff4757);
        border: none;
        color: white;
        padding: 1rem 3rem;
        border-radius: 30px;
        font-weight: 700;
        font-size: 1.1rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        width: 100%;
        cursor: pointer;
    }

    .btn-send:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(220, 53, 69, 0.4);
    }

    .map-section {
        padding: 0;
        background: #f8f9fa;
    }

    .map-placeholder {
        width: 100%;
        height: 400px;
        background: linear-gradient(135deg, #e9ecef 0%, #dee2e6 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6c757d;
        font-size: 1.2rem;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .contact-title {
            font-size: 2rem;
        }

        .form-container {
            padding: 2rem 1.5rem;
        }

        .btn-send {
            padding: 0.85rem 2rem;
            font-size: 1rem;
        }
    }
</style>

<!-- Contact Header -->
<section class="contact-header">
    <div class="container">
        <h1 class="contact-title">Get In Touch</h1>
        <p class="contact-subtitle">We'd love to hear from you! Contact us for any inquiries.</p>
    </div>
</section>

<!-- Contact Information Cards -->
<section class="contact-section">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3>Visit Us</h3>
                    <p>123 Fashion Street</p>
                    <p>New York, NY 10001</p>
                    <p>United States</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h3>Call Us</h3>
                    <p><a href="tel:+1234567890">+1 (234) 567-890</a></p>
                    <p><a href="tel:+1234567891">+1 (234) 567-891</a></p>
                    <p class="text-muted">Mon-Fri: 9AM-6PM</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3>Email Us</h3>
                    <p><a href="mailto:info@fashionstore.com">info@fashionstore.com</a></p>
                    <p><a href="mailto:support@fashionstore.com">support@fashionstore.com</a></p>
                    <p class="text-muted">24/7 Support</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="form-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="form-container">
                    <h2 class="form-title"><i class="fas fa-paper-plane me-3"></i>Send Us a Message</h2>

                    <form>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Your Name *</label>
                                    <input type="text" class="form-control-contact" placeholder="Enter your name" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Your Email *</label>
                                    <input type="email" class="form-control-contact" placeholder="your@email.com" required>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Subject *</label>
                            <input type="text" class="form-control-contact" placeholder="What is this about?" required>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Message *</label>
                            <textarea class="form-control-contact" placeholder="Tell us more about your inquiry..." required></textarea>
                        </div>

                        <button type="submit" class="btn-send">
                            <i class="fas fa-paper-plane me-2"></i>Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="map-section">
    <div class="map-placeholder">
        <div class="text-center">
            <i class="fas fa-map-marked-alt fa-3x mb-3"></i>
            <p>Map Location Placeholder</p>
        </div>
    </div>
</section>

@endsection
