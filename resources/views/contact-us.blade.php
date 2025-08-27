@extends('layouts.app')

@section('content')
<!-- Page Title -->
<div class="page-title">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-8">
          <h1 class="heading-title">Contact Us</h1>
        </div>
      </div>
    </div>
  </div>
  <nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="{{ route('home') }}">Home</a></li>
        <li class="current">Contact Us</li>
      </ol>
    </div>
  </nav>
</div><!-- End Page Title -->

<!-- Contact Section -->
<section id="contact" class="contact section">

    <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4">
        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
        <div class="info-box">
            <i class="bi bi-geo-alt"></i>
            <h3>Our Address</h3>
            <p>safdarjung Hospital<br>New Delhi, 110029</p>
        </div>
        </div>

        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
        <div class="info-box">
            <i class="bi bi-telephone"></i>
            <h3>Call Us</h3>
            <p>+91 (999) 999-9999<br>+91 (999) 999-9999</p>
        </div>
        </div>

        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
        <div class="info-box">
            <i class="bi bi-envelope"></i>
            <h3>Email Us</h3>
            <p>contact@example.com<br>support@example.com</p>
        </div>
        </div>
    </div>

    <div class="row gy-4 mt-4">
        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="500">
        <div class="map-container">
            <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3504.715318866523!2d77.20654531508098!3d28.5677399824496!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce2a20e8e1439%3A0x3b8665bb6e3f3a8f!2sSafdarjung%20Hospital!5e0!3m2!1sen!2sin!4v1620000000000!5m2!1sen!2sin" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        </div>

        <div class="col-lg-6" data-aos="fade-up" data-aos-delay="600">
        <form action="forms/contact.php" method="post" class="php-email-form">
            <div class="row gy-3">
            <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
            </div>
            <div class="col-md-6">
                <input type="email" class="form-control" name="email" placeholder="Your Email" required="">
            </div>
            <div class="col-md-12">
                <input type="text" class="form-control" name="subject" placeholder="Subject" required="">
            </div>
            <div class="col-md-12">
                <textarea class="form-control" name="message" rows="10" placeholder="Message" required=""></textarea>
            </div>
            <div class="col-md-12 text-center">
                <div class="loading">Loading</div>
                <div class="error-message"></div>
                <div class="sent-message">Your message has been sent. Thank you!</div>
                <button type="submit">Send Message</button>
            </div>
            </div>
        </form>
        </div>
    </div>

    <div class="social-links text-center mt-5" data-aos="zoom-in" data-aos-delay="700">
        <a href="#" class="twitter"><i class="bi bi-twitter"></i></a>
        <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
        <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
        <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
        <a href="#" class="youtube"><i class="bi bi-youtube"></i></a>
    </div>

    </div>

</section><!-- /Contact Section -->
@endsection