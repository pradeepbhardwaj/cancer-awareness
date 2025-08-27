@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section id="hero" class="hero section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-12">
            <div class="hero-image" data-aos="fade-right" data-aos-delay="100">
                <img src="{{ asset('assets/img/cancer-awareness-banner.jpg') }}" alt="Healthcare Professional" class="img-fluid main-image">
                <div class="floating-card emergency-card" data-aos="fade-up" data-aos-delay="300">
                <div class="card-content">
                    <i class="bi bi-telephone-fill"></i>
                    <div class="text">
                    <span class="label">24/7 Emergency</span>
                    <span class="number">+1 (555) 911-2468</span>
                    </div>
                </div>
                </div>
                
            </div>
            </div>

        </div>
    </div>
</section><!-- /Hero Section -->

<!-- Featured Departments Section -->
<section id="featured-departments" class="featured-departments section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
    <h2>What is Cancer?</h2>
    <p>Understanding the basics in simple terms.</p>
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="departments-showcase">

        <div class="featured-department" data-aos="fade-up" data-aos-delay="200">
        <div class="row align-items-center">
            <div class="col-lg-5 order-lg-1">
            <div class="department-content">
                <div class="department-category">A Simple Explanation</div>
                <p class="department-description">Imagine our body is made of tiny building blocks called cells. Normally, these cells grow and divide in an orderly way. Cancer starts when some cells begin to grow out of control, forming a lump called a tumor.</p>
                <p class="department-description">These abnormal cells can spread to other parts of the body. The good news is, by understanding this, we can learn how to detect it early and treat it effectively.</p>
            </div>
            </div>
            <div class="col-lg-7 order-lg-2">
            <div class="department-visual">
                
                <img src="{{ asset('assets/img/cancer-cells.jpg') }}" alt="Emergency Department" class="img-fluid">
                
            </div>
            </div>
        </div>
        </div>

    </div>
    </div>

</section><!-- /Featured Departments Section -->

<!-- Services Section -->
<section id="services" class="services">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
    <h2>Common Cancers in India</h2>
    <p>Awareness of the most prevalent types is the first step to prevention.</p>
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="services-grid">
        <div class="row g-4">

        <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
            <div class="service-card primary-care featured">
            <div class="service-header">
                <div class="service-icon">
                <i class="fas fa-heartbeat"></i>
                </div>
            </div>
            <div class="service-body">
                <h4>Breast Cancer</h4>
                <p>Leading cancer among Indian women. Regular self-examinations and screenings are vital.</p>
            </div>
            <div class="service-footer">
                <a href="service-details.html" class="service-btn">
                View More
                <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
            <div class="service-card specialty-care featured">
            <div class="service-header">
                <div class="service-icon">
                <i class="fas fa-heart"></i>
                </div>
            </div>
            <div class="service-body">
                <h4>Lung Cancer</h4>
                <p>Primarily caused by smoking. A persistent cough or breathlessness needs attention.</p>
            </div>
            <div class="service-footer">
                <a href="{{ route('cancer.lung.overview') }}" class="service-btn">
                View More
                <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="400">
            <div class="service-card diagnostics featured">
            <div class="service-header">
                <div class="service-icon">
                <i class="fas fa-vials"></i>
                </div>
            </div>
            <div class="service-body">
                <h4>Oral Cancer</h4>
                <p>Strongly linked to tobacco and gutka use. Look for non-healing ulcers in the mouth.</p>
            </div>
            <div class="service-footer">
                <a href="service-details.html" class="service-btn">
                View More
                <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="400">
            <div class="service-card diagnostics featured">
            <div class="service-header">
                <div class="service-icon">
                <i class="fas fa-vials"></i>
                </div>
            </div>
            <div class="service-body">
                <h4>Cervical Cancer</h4>
                <p>Largely preventable with HPV vaccination and regular Pap tests.</p>
            </div>
            <div class="service-footer">
                <a href="service-details.html" class="service-btn">
                View More
                <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            </div>
        </div>

        </div>
    </div>

    <div class="appointment-banner" data-aos="fade-up" data-aos-delay="900">
        <div class="banner-content">
        <div class="banner-text">
            <h3>Need Medical Attention?</h3>
            <p>Book your appointment with our qualified healthcare professionals and get the care you deserve.</p>
        </div>
        <div class="banner-actions">
            <a href="{{ route('contactus') }}" class="btn-secondary">
            <i class="fas fa-phone"></i>
            Call Now
            </a>
        </div>
        </div>
    </div>

    </div>

</section><!-- /Services Section -->


@endsection