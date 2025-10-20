@extends('layouts.app') {{-- Use the master layout --}}

@section('title', 'About Us') {{-- Optional: set page title --}}

@section('content')

<style>
    .about-header {
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        color: white;
        padding: 5rem 0;
        text-align: center;
        border-bottom: 3px solid #dc3545;
    }

    .about-title {
        font-size: 3rem;
        font-weight: 700;
        margin-bottom: 1rem;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .about-subtitle {
        font-size: 1.3rem;
        color: #dc3545;
        font-weight: 500;
    }

    .story-section {
        padding: 5rem 0;
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        text-align: center;
        margin-bottom: 1rem;
        color: #000;
    }

    .section-subtitle {
        text-align: center;
        color: #dc3545;
        font-size: 1.1rem;
        margin-bottom: 3rem;
        font-weight: 500;
    }

    .story-content {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #333;
        text-align: justify;
    }

    .story-image {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        border: 3px solid #dc3545;
    }

    .values-section {
        padding: 5rem 0;
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        color: white;
    }

    .values-section .section-title {
        color: white;
    }

    .values-section .section-subtitle {
        color: #dc3545;
    }

    .value-card {
        background: rgba(255, 255, 255, 0.1);
        border: 2px solid rgba(220, 53, 69, 0.3);
        border-radius: 15px;
        padding: 2rem;
        text-align: center;
        height: 100%;
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
    }

    .value-card:hover {
        transform: translateY(-10px);
        border-color: #dc3545;
        box-shadow: 0 15px 40px rgba(220, 53, 69, 0.3);
        background: rgba(220, 53, 69, 0.1);
    }

    .value-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(45deg, #dc3545, #ff4757);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin: 0 auto 1.5rem;
    }

    .value-card h3 {
        font-size: 1.4rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: white;
    }

    .value-card p {
        color: #ccc;
        line-height: 1.6;
        margin: 0;
    }

    .team-section {
        padding: 5rem 0;
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    }

    .team-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
        height: 100%;
    }

    .team-card:hover {
        transform: translateY(-10px);
        border-color: #dc3545;
        box-shadow: 0 15px 40px rgba(220, 53, 69, 0.2);
    }

    .team-image {
        width: 100%;
        height: 300px;
        object-fit: cover;
        background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 5rem;
    }

    .team-content {
        padding: 2rem;
        text-align: center;
    }

    .team-name {
        font-size: 1.4rem;
        font-weight: 700;
        color: #000;
        margin-bottom: 0.5rem;
    }

    .team-role {
        color: #dc3545;
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .team-bio {
        color: #6c757d;
        line-height: 1.6;
        margin-bottom: 1rem;
    }

    .cta-section {
        background: linear-gradient(135deg, #dc3545 0%, #ff4757 100%);
        padding: 5rem 0;
        text-align: center;
        color: white;
    }

    .cta-title {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .cta-text {
        font-size: 1.2rem;
        margin-bottom: 2rem;
    }

    .btn-cta {
        background: white;
        color: #dc3545;
        padding: 1rem 3rem;
        border-radius: 30px;
        font-weight: 700;
        font-size: 1.1rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-block;
        border: 3px solid white;
    }

    .btn-cta:hover {
        background: transparent;
        color: white;
        transform: scale(1.05);
        text-decoration: none;
    }

    @media (max-width: 768px) {
        .about-title {
            font-size: 2rem;
        }

        .section-title {
            font-size: 2rem;
        }

        .story-image {
            height: 250px;
            margin-top: 2rem;
        }

        .team-image {
            height: 250px;
        }

        .cta-title {
            font-size: 2rem;
        }
    }
</style>

<!-- About Header -->
<section class="about-header">
    <div class="container">
        <h1 class="about-title">About Us</h1>
        <p class="about-subtitle">Discover Our Story & Values</p>
    </div>
</section>

<!-- Our Story Section -->
<section class="story-section">
    <div class="container">
        <h2 class="section-title">Our Story</h2>
        <p class="section-subtitle">Fashion with Purpose</p>

        <div class="row align-items-center">
            <div class="col-lg-6 mb-4">
                <div class="story-content">
                    <p>Founded in 2020, we started with a simple mission: to bring quality, style, and affordability together in perfect harmony. What began as a small passion project has grown into a beloved fashion destination for customers worldwide.</p>

                    <p>Our team of dedicated fashion enthusiasts works tirelessly to curate the latest trends and timeless classics, ensuring every piece in our collection meets our high standards of quality and style.</p>

                    <p>We believe fashion should be accessible to everyone, which is why we're committed to offering premium products at prices that won't break the bank. From our carefully selected fabrics to our attention to detail, every aspect of our business reflects our commitment to excellence.</p>
                </div>
            </div>

            <div class="col-lg-6">
                <img src="{{ asset('images/products/bg image for the home page.jpg') }}" alt="Our Story" class="story-image">
            </div>
        </div>
    </div>
</section>

<!-- Our Values Section -->
<section class="values-section">
    <div class="container">
        <h2 class="section-title">Our Values</h2>
        <p class="section-subtitle">What Drives Us Forward</p>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>Quality First</h3>
                    <p>We never compromise on quality. Every product is carefully selected and tested to ensure it meets our rigorous standards.</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Customer Love</h3>
                    <p>Our customers are at the heart of everything we do. Your satisfaction and happiness are our ultimate goals.</p>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Sustainability</h3>
                    <p>We're committed to sustainable practices, from eco-friendly materials to responsible manufacturing processes.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="team-section">
    <div class="container">
        <h2 class="section-title">Meet Our Team</h2>
        <p class="section-subtitle">The People Behind Your Style</p>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="team-card">
                    <div class="team-image">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="team-content">
                        <h3 class="team-name">Sarah Johnson</h3>
                        <p class="team-role">Founder & CEO</p>
                        <p class="team-bio">With 15+ years in fashion retail, Sarah leads our vision to make quality fashion accessible to everyone.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="team-card">
                    <div class="team-image">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="team-content">
                        <h3 class="team-name">Michael Chen</h3>
                        <p class="team-role">Creative Director</p>
                        <p class="team-bio">Michael's keen eye for trends and timeless style guides our product selections and brand aesthetic.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="team-card">
                    <div class="team-image">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="team-content">
                        <h3 class="team-name">Emily Rodriguez</h3>
                        <p class="team-role">Customer Experience Lead</p>
                        <p class="team-bio">Emily ensures every customer interaction exceeds expectations with personalized service and care.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="cta-section">
    <div class="container">
        <h2 class="cta-title">Ready to Explore Our Collection?</h2>
        <p class="cta-text">Discover the latest trends and timeless classics in our shop</p>
        <a href="{{ route('shopPage') }}" class="btn-cta">
            <i class="fas fa-shopping-bag me-2"></i>Shop Now
        </a>
    </div>
</section>

@endsection
