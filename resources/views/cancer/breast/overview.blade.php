@extends('layouts.app')

@section('content')
<!-- Page Title -->
<div class="page-title">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-8">
          <h1 class="heading-title">Breast Cancer - General Information</h1>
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

<div class="d-flex">
    @include('partials.sidebar')

    <!-- Appointmnet Section -->
    <section id="appointmnet" class="appointmnet section p-5">
        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-4">

                <!-- Appointment Info -->
                <div class="col-lg-6">
                    <div class="appointment-info">
                    <h3>Quick &amp; Easy Online Booking</h3>
                    <p class="mb-4">Book your appointment in just a few simple steps. Our healthcare professionals are ready to provide you with the best medical care tailored to your needs.</p>
                    </div>
                </div><!-- End Appointment Info -->

            </div>
          
        </div><!-- End Process Steps -->
    </section><!-- /Appointmnet Section -->
</div>
@endsection