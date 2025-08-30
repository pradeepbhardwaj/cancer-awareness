@extends('layouts.app')

@section('content')
<!-- Page Title -->
<div class="page-title">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-8">
          <h1 class="heading-title">Lung Cancer - Prevention</h1>
        </div>
      </div>
    </div>
  </div>
  <nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="{{ route('home') }}">Home</a></li>
        <li>Lung Cancer</li>
        <li class="current">Prevention</li>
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

                    <h4>What Is Prevention?</h4>
                    <p>Cancer prevention is action taken to lower the chance of getting cancer. By preventing cancer, the number of new cases of cancer in a group or population is lowered. Hopefully, this will lower the number of deaths caused by cancer.</p>
                    <p>To prevent new cancers from starting, scientists look at risk factors and protective factors. Anything that increases your chance of developing cancer is called a cancer risk factor; anything that decreases your chance of developing cancer is called a cancer protective factor.</p>
                    <p>Some risk factors for cancer can be avoided, but many cannot. For example, both smoking and inheriting certain genes are risk factors for some types of cancer, but only smoking can be avoided. Regular exercise and a healthy diet may be protective factors for some types of cancer. Avoiding risk factors and increasing protective factors may lower your risk, but it does not mean that you will not get cancer.</p>
                    <p>Different ways to prevent cancer are being studied, including:</p>

                    <ul class="my-circle-list">
                        <li>Avoiding risk factors and increasing protective factors may help prevent lung cancer.</li>
                        <li>
                            The following are risk factors for lung cancer:
                            <ul class="my-circle-list">
                                <li>Cigarette, cigar, and pipe smoking</li>
                                <li>Secondhand smoke</li>
                                <li>Family history</li>
                                <li>HIV infection</li>
                                <li>Environmental risk factors</li>
                                <li>Beta carotene supplements in heavy smokers</li>
                            </ul>
                        </li>
                        <li>
                            The following are protective factors for lung cancer:
                            <ul class="my-circle-list">
                                <li>Not smoking</li>
                                <li>Quitting smoking</li>
                                <li>Lower exposure to workplace risk factors</li>
                                <li>Lower exposure to radon</li>
                            </ul>
                        </li>
                    </ul>

                    <h4>The following are risk factors for lung cancer:</h4>
                    <h4>Cigarette, cigar, and pipe smoking</h4>
                    <p>Tobacco smoking is the most important risk factor for lung cancer. Cigarette, cigar, and pipe smoking all increase the risk of lung cancer. Tobacco smoking causes about 9 out of 10 cases of lung cancer in men and about 8 out of 10 cases of lung cancer in women.</p>
                    <p>Studies have shown that smoking low tar or low nicotine cigarettes does not lower the risk of lung cancer.</p>
                    <p>Studies also show that the risk of lung cancer from smoking cigarettes increases with the number of cigarettes smoked per day and the number of years smoked. People who smoke have about 20 times the risk of lung cancer compared to those who do not smoke.</p>
                    
                    
                </div><!-- End Appointment Info -->
            </div>
          
        </div><!-- End Process Steps -->
    </section><!-- /Appointmnet Section -->
</div>
@endsection