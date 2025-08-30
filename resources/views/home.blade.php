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
<section id="featured-departments" class="section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
    <h2>{{ __('home.section1.title') }}</h2>
    <p>{{ __('home.section1.sub_title') }}</p>
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="departments-showcase">

        <div class="featured-department" data-aos="fade-up" data-aos-delay="200">
        <div class="row align-items-center">
            <div class="col-lg-5 order-lg-1">
            <div class="department-content">
                <div class="department-category"><h4>{{ __('home.section1.category') }}</h4></div>
                @foreach(__('home.section1.description') AS $val)
                <p class="department-description">{{ $val }}</p>
                @endforeach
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
    <h2>{{ __('home.section2.title') }}</h2>
    <p>{{ __('home.section2.sub_title') }}</p>
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="services-grid">
        <div class="row g-4">

        @foreach(__('home.section2.cancer_types') AS $key => $val)
        <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
            <div class="service-card primary-care featured">
            <div class="service-header">
                <div class="service-icon">
                <i class="fas fa-ribbon"></i>
                </div>
            </div>
            <div class="service-body">
                <h4>{{ ucfirst($val['heading']) }}</h4>
                <p>{{ $val['description'] }}</p>
            </div>
            <div class="service-footer">
                <a href="{{ route('cancer.'. $key .'.overview') }}" class="service-btn">
                {{ app()->getLocale() == 'hi' ? 'अधिक देखें' : 'View More' }}
                <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            </div>
        </div>
        @endforeach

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