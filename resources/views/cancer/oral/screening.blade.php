@extends('layouts.app')

@section('content')
<!-- Page Title -->
<div class="page-title">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-8">
          <h1 class="heading-title">Lung Cancer - Screening</h1>
        </div>
      </div>
    </div>
  </div>
  <nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="{{ route('home') }}">Home</a></li>
        <li>Lung Cancer</li>
        <li class="current">Screening</li>
      </ol>
    </div>
  </nav>
</div><!-- End Page Title -->

<div class="d-flex">
    @include('partials.sidebar')

    <!-- Appointmnet Section -->
    <section id="department-details" class="department-details section p-5">
        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-4">

                <!-- Appointment Info -->
                <div class="col-lg-12">
                    
                    <h4>KEY POINTS</h4>
                    <ul class="my-circle-list">
                        <li>Tests are used to screen for different types of cancer when a person does not have symptoms.</li>
                        <li>Three screening tests have been studied to see if they decrease the risk of dying from lung cancer.</li>
                        <li>Screening with LDCT scans has been shown to decrease the risk of dying from lung cancer in heavy smokers.</li>
                        <li>Screening with chest x-rays and/or sputum cytology does not decrease the risk of dying from lung cancer.</li>
                        <li>Screening tests for lung cancer are being studied in clinical trials.</li>
                    </ul>

                    <h4>Tests are used to screen for different types of cancer when a person does not have symptoms.</h4>
                    <p>Scientists study screening tests to find those with the fewest harms and most benefits. Cancer screening trials also are meant to show whether early detection (finding cancer before it causes symptoms) helps a person live longer or decreases a person's chance of dying from the disease. For some types of cancer, the chance of recovery is better if the disease is found and treated at an early stage.</p>
                    
                    <h4>Three screening tests have been studied to see if they decrease the risk of dying from lung cancer.</h4>
                    <p>The following screening tests have been studied to see if they decrease the risk of dying from lung cancer:</p>

                    <ul class="my-circle-list">
                        <li><strong>Low-dose computed tomography (LDCT):</strong> A procedure that uses low-dose radiation to make a series of very detailed pictures of areas inside the body using an x-ray machine that scans the body in a spiral path. This procedure is also called spiral scan or helical scan.</li>
                        <li><strong>Chest x-ray:</strong> An x-ray of the organs and bones inside the chest. An x-ray is a type of energy beam that can go through the body and onto film, making a picture of areas inside the body.</li>
                        <li><strong>Sputum cytology:</strong> Sputum cytology is a procedure in which a sample of sputum (mucus that is coughed up from the lungs) is viewed under a microscope to check for cancer cells.</li>
                    </ul>
                    
                    <h4>Screening with LDCT scans has been shown to decrease the risk of dying from lung cancer in heavy smokers.</h4>
                    <p>The National Lung Screening Trial studied people aged 55 years to 74 years who had smoked at least 1 pack of cigarettes per day for 30 years or more. Participants were either current smokers or former smokers who had quit within the last 15 years. The trial used chest x-rays or LDCT scans to check for signs of lung cancer.</p>
                    <p>Screening with LDCT once a year for three years was better than chest x-rays at finding early-stage lung cancer and decreased the risk of dying from lung cancer in current and former heavy smokers.</p>
                    <p>Current smokers whose LDCT scan result shows possible signs of cancer may be more likely to quit smoking.</p>
                    <p>Screening with LDCT can cause possible harms, including:</p>
                    <ul class="my-circle-list">
                        <li>false-positive test results, which may lead to invasive procedures which are not needed</li>
                        <li>overdiagnosis of some lung cancers, though it is not clear how often this happens</li>
                    </ul>
                    
                </div><!-- End Appointment Info -->
            </div>

            <div class="row gy-4 pt-5">
                <h2>Risks of Lung Cancer Screening</h2>
                <h4>The risks of lung cancer screening tests include the following</h4>
                <ul class="my-circle-list">
                    <li>Finding lung cancer may not improve health or help you live longer.</li>
                    <li>False-negative test results can occur.</li>
                    <li>False-positive test results can occur.</li>
                    <li>Chest x-rays and CT scans expose the chest to radiation.</li>
                    <li>Talk to your doctor about your risk for lung cancer and your need for screening tests.</li>
                </ul>

                <h4>Screening tests have risks.</h4>
                <p>Decisions about screening tests can be difficult. Not all screening tests are helpful and most have risks. Before having any screening test, you may want to discuss the test with your doctor. It is important to know the risks of the test and whether it has been proven to reduce the risk of dying from cancer.</p>
            </div>
          
        </div><!-- End Process Steps -->
    </section><!-- /Appointmnet Section -->
</div>
@endsection