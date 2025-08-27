@extends('layouts.app')

@section('content')
<!-- Page Title -->
<div class="page-title">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-8">
          <h1 class="heading-title">Lung Cancer - General Information</h1>
        </div>
      </div>
    </div>
  </div>
  <nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="{{ route('home') }}">Home</a></li>
        <li>Lung Cancer</li>
        <li class="current">Overview</li>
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
                    <div class="appointment-info">
                    <h3>KEY POINTS</h3>
                    <ul class="my-circle-list">
                        <li>Lung cancer is a disease in which malignant (cancer) cells form in the tissues of the lung.</li>
                        <li>Lung cancer is the leading cause of cancer death in both men and women.</li>
                    </ul>

                    <h4>Lung cancer is a disease in which malignant (cancer) cells form in the tissues of the lung.</h4>
                    <p>The lungs are a pair of cone-shaped breathing organs in the chest. The lungs bring oxygen into the body as you breathe in. They release carbon dioxide, a waste product of the body's cells, as you breathe out. Each lung has sections called lobes. The left lung has two lobes. The right lung is slightly larger, and has three lobes. A thin membrane called the pleura surrounds the lungs. Two tubes called bronchi lead from the trachea (windpipe) to the right and left lungs. The bronchi are sometimes also involved in lung cancer. Tiny air sacs called alveoli and small tubes called bronchioles make up the inside of the lungs.</p>
                    
                    <div class="row department-details">
                        <div class="col-lg-6">
                            <img loading="lazy" class="img-fluid" src="{{ asset('assets/img/lung-cancer.jpg') }}" alt="Lung Cancer" />
                        </div>
                        <div class="col-lg-6">
                            <div class="info-sidebar aos-init aos-animate" data-aos="fade-left" data-aos-delay="700">

                                <div class="info-card">
                                  <h4>Lung Structure</h4>

                                  <div class="info-item">
                                      <h5><i class="fas fa-lungs"></i> Trachea (Windpipe)</h5>
                                      <p>The trachea is a tube that connects the throat to the lungs, allowing air passage.</p>
                                      <p class="hindi-text">श्वासनली एक नली है जो गले को फेफड़ों से जोड़ती है, जिससे हवा का आदान-प्रदान होता है।</p>
                                  </div>

                                  <div class="info-item">
                                      <h5><i class="fas fa-lungs"></i>Bronchi</h5>
                                      <p>The bronchi are the main passageways into the lungs that branch off from the trachea.</p>
                                      <p class="hindi-text">ब्रोंकाई फेफड़ों में जाने वाले मुख्य मार्ग हैं जो श्वासनली से निकलते हैं।</p>
                                  </div>

                                  <div class="info-item">
                                      <h5><i class="fas fa-lungs"></i>Alveoli</h5>
                                      <p>Tiny air sacs in the lungs where oxygen and carbon dioxide are exchanged with blood</p>
                                      <p class="hindi-text">फेफड़ों में छोटी वायु थैलियाँ जहाँ ऑक्सीजन और कार्बन डाइऑक्साइड का रक्त के साथ आदान-प्रदान होता है।</p>
                                  </div>

                                  <div class="info-item">
                                      <h5><i class="fas fa-lungs"></i>Diaphragm</h5>
                                      <p>The diaphragm is a dome-shaped muscle that helps in breathing by contracting and relaxing.</p>
                                      <p class="hindi-text">डायाफ्राम एक गुंबद के आकार की मांसपेशी है जो सिकुड़ने और शिथिल होने से श्वास लेने में मदद करती है।</p>
                                  </div>
                                </div>
                            </div>                            
                        </div>
                    </div>
                    
                    <p>There are two main types of lung cancer: small cell lung cancer and non-small cell lung cancer.</p>
                    
                    <h4>Lung cancer is the leading cause of cancer death in India.</h4>
                    <p>Lung cancer is the second most common type of non-skin cancer in India. Lung cancer is the leading cause of cancer death in men and in women.</p>
                    
                    <h4>Different factors increase or decrease the risk of lung cancer.</h4>
                    <p>Anything that increases your chance of getting a disease is called a risk factor. Anything that decreases your chance of getting a disease is called a protective factor.</p>
                    <p>Tobacco smoking is the most important risk factor for lung cancer. Cigarette, cigar, and pipe smoking all increase the risk of lung cancer. Tobacco smoking causes about 9 out of 10 cases of lung cancer in men and about 8 out of 10 cases of lung cancer in women. The best way to prevent lung cancer is to not smoke.</p>
                    </div>
                </div><!-- End Appointment Info -->
            </div>
          
        </div><!-- End Process Steps -->
    </section><!-- /Appointmnet Section -->
</div>
@endsection