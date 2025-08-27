@extends('layouts.app')

@section('content')
<!-- Page Title -->
<div class="page-title">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-8">
          <h1 class="heading-title">Prevention is Your Best Protection</h1>
        </div>
      </div>
    </div>
  </div>
  <nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="{{ route('home') }}">Home</a></li>
        <li class="current">Prevention</li>
      </ol>
    </div>
  </nav>
</div><!-- End Page Title -->

<section id="departments" class="departments section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Understanding Cancer Risk Factors</h2>
    <p>Knowing these risk factors can help you make informed decisions about your health</p>
  </div><!-- End Section Title -->

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4">

      <!-- Department Item -->
      <div class="col-lg-6" data-aos="zoom-in" data-aos-delay="100">
        <div class="department-item">
          <div class="department-content">
            <div class="department-header">
              <div class="department-icon">
                <i class="fas fa-ban"></i>
              </div>
              <div class="department-info">
                <h3>Avoidable Risks</h3>
              </div>
            </div>
            
            <ul>
              <li>Tobacco use (smoking and chewing)</li>
              <li>Excessive alcohol consumption</li>
              <li>Excessive UV radiation exposure</li>
              <li>Environmental carcinogens</li>
              <li>Processed and red meat consumption</li>
            </ul>
            
          </div>
          <div class="department-image">
            <img src="assets/img/health/cardiology-2.webp" alt="Cardiology Department" class="img-fluid">
            <div class="department-overlay">
              <a href="#" class="department-link">
                <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      </div><!-- End Department Item -->

      <!-- Department Item -->
      <div class="col-lg-6" data-aos="zoom-in" data-aos-delay="200">
        <div class="department-item">
          <div class="department-content">
            <div class="department-header">
              <div class="department-icon">
                <i class="fas fa-brain"></i>
              </div>
              <div class="department-info">
                <h3>Modifiable Risks</h3>
              </div>
            </div>
            <ul>
              <li>Obesity and overweight</li>
              <li>Physical inactivity</li>
              <li>Unhealthy diet</li>
              <li>Certain infections (HPV, Hepatitis)</li>
              <li>Hormone replacement therapy</li>
            </ul>
          </div>
          <div class="department-image">
            <img src="assets/img/health/neurology-3.webp" alt="Neurology Department" class="img-fluid">
            <div class="department-overlay">
              <a href="#" class="department-link">
                <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      </div><!-- End Department Item -->

      <!-- Department Item -->
      <div class="col-lg-6" data-aos="zoom-in" data-aos-delay="300">
        <div class="department-item">
          <div class="department-content">
            <div class="department-header">
              <div class="department-icon">
                <i class="fas fa-hourglass"></i>
              </div>
              <div class="department-info">
                <h3>Non-Modifiable Risks</h3>
              </div>
            </div>
            <ul>
              <li>Age</li>
              <li>Family history and genetics</li>
              <li>Gender</li>
              <li>Genetic mutations</li>
              <li>Ethnicity</li>
            </ul>
          </div>
          <div class="department-image">
            <img src="assets/img/health/orthopedics-4.webp" alt="Orthopedics Department" class="img-fluid">
            <div class="department-overlay">
              <a href="#" class="department-link">
                <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      </div><!-- End Department Item -->

    </div>

  </div>

</section><!-- /Departments Section -->

<!-- Screening Guidelines Section -->
<section id="faq" class="faq section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>Cancer Screening Guidelines</h2>
    <p>Early detection through regular screening can significantly improve outcomes</p>
  </div><!-- End Section Title -->

  <div class="container">
    <div class="row justify-content-center">

      <div class="col-lg-10 aos-init aos-animate">
        <div class="faq-container">

          <div class="faq-item faq-active">
            <h3>Brest Cancer</h3>
            <div class="faq-content">
              <p>Feugiat pretium nibh ipsum consequat. Tempus iaculis urna id volutpat lacus laoreet non curabitur gravida. Venenatis lectus magna fringilla urna porttitor rhoncus dolor purus non.</p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

          <div class="faq-item">
            <h3>Feugiat scelerisque varius morbi enim nunc faucibus?</h3>
            <div class="faq-content">
              <p>Dolor sit amet consectetur adipiscing elit pellentesque habitant morbi. Id interdum velit laoreet id donec ultrices. Fringilla phasellus faucibus scelerisque eleifend donec pretium. Est pellentesque elit ullamcorper dignissim. Mauris ultrices eros in cursus turpis massa tincidunt dui.</p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

          <div class="faq-item">
            <h3>Dolor sit amet consectetur adipiscing elit pellentesque?</h3>
            <div class="faq-content">
              <p>Eleifend mi in nulla posuere sollicitudin aliquam ultrices sagittis orci. Faucibus pulvinar elementum integer enim. Sem nulla pharetra diam sit amet nisl suscipit. Rutrum tellus pellentesque eu tincidunt. Lectus urna duis convallis convallis tellus. Urna molestie at elementum eu facilisis sed odio morbi quis</p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

          <div class="faq-item">
            <h3>Ac odio tempor orci dapibus. Aliquam eleifend mi in nulla?</h3>
            <div class="faq-content">
              <p>Dolor sit amet consectetur adipiscing elit pellentesque habitant morbi. Id interdum velit laoreet id donec ultrices. Fringilla phasellus faucibus scelerisque eleifend donec pretium. Est pellentesque elit ullamcorper dignissim. Mauris ultrices eros in cursus turpis massa tincidunt dui.</p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

          <div class="faq-item">
            <h3>Tempus quam pellentesque nec nam aliquam sem et tortor?</h3>
            <div class="faq-content">
              <p>Molestie a iaculis at erat pellentesque adipiscing commodo. Dignissim suspendisse in est ante in. Nunc vel risus commodo viverra maecenas accumsan. Sit amet nisl suscipit adipiscing bibendum est. Purus gravida quis blandit turpis cursus in</p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

          <div class="faq-item">
            <h3>Perspiciatis quod quo quos nulla quo illum ullam?</h3>
            <div class="faq-content">
              <p>Enim ea facilis quaerat voluptas quidem et dolorem. Quis et consequatur non sed in suscipit sequi. Distinctio ipsam dolore et.</p>
            </div>
            <i class="faq-toggle bi bi-chevron-right"></i>
          </div><!-- End Faq item-->

        </div>
      </div><!-- End Faq Column-->

    </div>
  </div>
</section><!-- /Screening Guidelines Section -->

@endsection