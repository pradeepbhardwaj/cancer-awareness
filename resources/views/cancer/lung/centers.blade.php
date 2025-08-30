@extends('layouts.app')

@section('content')
<!-- Page Title -->
<div class="page-title">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-8">
          <h1 class="heading-title">Lung Cancer - Centers</h1>
        </div>
      </div>
    </div>
  </div>
  <nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="{{ route('home') }}">Home</a></li>
        <li>Lung Cancer</li>
        <li class="current">Centers</li>
      </ol>
    </div>
  </nav>
</div><!-- End Page Title -->

<div class="d-flex">
    @include('partials.sidebar')

    <!-- Departments Section -->
    <section id="departments" class="departments section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <!-- Department Item -->
          <div class="col-lg-6" data-aos="zoom-in" data-aos-delay="100">
            <div class="department-item">
              <div class="department-image">
                <img src="{{ asset('assets/img/centers/aiims.jpg') }}" alt="Cardiology Department" class="img-fluid">
                <div class="department-overlay">
                  <a href="#" class="department-link">
                    <i class="fas fa-arrow-right"></i>
                  </a>
                </div>
              </div>
              <div class="department-content">
                <div class="department-header">
                  <div class="department-icon">
                    <i class="fas fa-heartbeat"></i>
                  </div>
                  <div class="department-info">
                    <a href="https://www.aiims.edu/index.php/en" target="_blank"><h3>All India Institute of Medical Sciences (AIIMS)</h3></a>
                    <span class="department-category">Ansari Nagar, Delhi</span>
                  </div>
                </div>
                <p>Premier medical institute with comprehensive cancer care center offering advanced diagnostics and treatment.</p>
                <div class="department-features">
                  <span class="feature-badge">Robotic surgery</span>
                  <span class="feature-badge">Radiation oncology</span>
                </div>
              </div>
            </div>
          </div><!-- End Department Item -->

          <!-- Department Item -->
          <div class="col-lg-6" data-aos="zoom-in" data-aos-delay="100">
            <div class="department-item">
              <div class="department-image">
                <img src="{{ asset('assets/img/centers/rgcirc.jpg') }}" alt="Cardiology Department" class="img-fluid">
                <div class="department-overlay">
                  <a href="#" class="department-link">
                    <i class="fas fa-arrow-right"></i>
                  </a>
                </div>
              </div>
              <div class="department-content">
                <div class="department-header">
                  <div class="department-icon">
                    <i class="fas fa-heartbeat"></i>
                  </div>
                  <div class="department-info">
                    <a href="https://www.rgcirc.org/" target="_blank"><h3>Rajiv Gandhi Cancer Institute and Research Centre</h3></a>
                    <span class="department-category">Rohini, Delhi</span>
                  </div>
                </div>
                <p>One of Asia's premier dedicated cancer care facilities with state-of-the-art technology.</p>
                <div class="department-features">
                  <span class="feature-badge">Thoracic surgery</span>
                  <span class="feature-badge">CyberKnife radiation</span>
                </div>
              </div>
            </div>
          </div><!-- End Department Item -->

          <!-- Department Item -->
          <div class="col-lg-6" data-aos="zoom-in" data-aos-delay="100">
            <div class="department-item">
              <div class="department-image">
                <img src="{{ asset('assets/img/centers/max.jpg') }}" alt="Cardiology Department" class="img-fluid">
                <div class="department-overlay">
                  <a href="#" class="department-link">
                    <i class="fas fa-arrow-right"></i>
                  </a>
                </div>
              </div>
              <div class="department-content">
                <div class="department-header">
                  <div class="department-icon">
                    <i class="fas fa-heartbeat"></i>
                  </div>
                  <div class="department-info">
                    <a href="https://www.maxhealthcare.in/" target="_blank"><h3>Max Super Specialty Hospital</h3></a>
                    <span class="department-category">Saket, Delhi</span>
                  </div>
                </div>
                <p>Multispecialty hospital with advanced cancer care facilities and internationally trained oncologists.</p>
                <div class="department-features">
                  <span class="feature-badge">PET-CT scanning</span>
                  <span class="feature-badge">Minimally invasive surgery</span>
                </div>
              </div>
            </div>
          </div><!-- End Department Item -->

        </div>

      </div>

    </section><!-- /Departments Section -->
</div>
@endsection