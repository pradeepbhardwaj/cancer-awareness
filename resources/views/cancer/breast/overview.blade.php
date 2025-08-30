@extends('layouts.app')

@section('content')
<!-- Page Title -->
<div class="page-title">
  <div class="heading">
    <div class="container">
      <div class="row d-flex justify-content-center text-center">
        <div class="col-lg-8">
          <h1 class="heading-title">{{ __('cancer/breast/overview.title') }}</h1>
        </div>
      </div>
    </div>
  </div>
  <nav class="breadcrumbs">
    <div class="container">
      <ol>
        <li><a href="{{ route('home') }}">{{ __('cancer/breast/overview.sub_title1') }}</a></li>
        <li>{{ __('cancer/breast/overview.sub_title2') }}</li>
        <li class="current">{{ __('cancer/breast/overview.sub_title3') }}</li>
      </ol>
    </div>
  </nav>
</div><!-- End Page Title -->

<div class="d-flex">
    @include('partials.sidebar')

    <!-- Appointmnet Section -->
    <section id="department-details" class="department-details section p-5 w-100">
        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-4">

                <!-- Appointment Info -->
                <div class="col-lg-12">
                    <div class="appointment-info">
                    <h3>{{ app()->getLocale() == 'en' ? 'KEY POINTS' : 'प्रमुख बिंदु' }}</h3>
                    <ul class="my-circle-list">
                      @foreach(__('cancer/breast/overview.key_points') AS $val)
                        <li>{{ $val }}</li>
                      @endforeach
                    </ul>

                    <h4>Breast cancer is a disease in which malignant (cancer) cells form in the tissues of the breast.</h4>
                    <p>The breast is made up of lobes and ducts. Each breast has 15 to 20 sections called lobes. Each lobe has many smaller sections called lobules. Lobules end in dozens of tiny bulbs that can make milk. The lobes, lobules, and bulbs are linked by thin tubes called ducts.</p>
                    <p>Each breast also has blood vessels and lymph vessels. The lymph vessels carry an almost colorless, watery fluid called lymph. Lymph vessels carry lymph between lymph nodes. Lymph nodes are small, bean-shaped structures found throughout the body. They filter lymph and store white blood cells that help fight infection and disease. Groups of lymph nodes are found near the breast in the axilla (under the arm), above the collarbone, and in the chest.</p>
                    <p>The most common type of breast cancer is ductal carcinoma, which begins in the cells of the ducts and makes up about 70% to 80% of all breast cancer cases. The second most common type of breast cancer is lobular carcinoma, which begins in the lobes or lobules and makes up 10% to 15% of all breast cancer cases. Lobular carcinoma is more often found in both breasts at the same time than are other types of breast cancer. Inflammatory breast cancer is a rare type of fast-growing breast cancer in which cancer cells block lymph vessels in the skin of the breast.</p>

                    <div class="row">
                        <div class="col-lg-10">
                            <img loading="lazy" class="img-fluid" src="{{ asset('assets/img/cancer/breast.svg') }}" alt="Breast Cancer" />
                        </div>                        
                    </div>
                    
                    <h4>A family history of breast cancer and other factors increase the risk of breast cancer.</h4>
                    <p>Anything that increases your chance of getting a disease is called a risk factor. Having a risk factor does not mean that you will get cancer; not having risk factors doesn't mean that you will not get cancer. Talk to your doctor if you think you may be at risk for breast cancer.</p>
                    <p>Risk factors for breast cancer include the following:</p>
                    <ul class="my-circle-list">
                      <li>A personal history of invasive breast cancer, ductal carcinoma in situ (DCIS), or lobular carcinoma in situ (LCIS).</li>
                      <li>A personal history of benign (noncancer) breast disease.</li>
                      <li>A family history of breast cancer in a first-degree relative (mother, daughter, or sister).</li>
                      <li>Inherited changes in the BRCA1 or BRCA2 genes or in other genes that increase the risk of breast cancer.</li>
                      <li>Breast tissue that is dense on a mammogram.</li>
                      <li>Taking hormones such as estrogen combined with progestin for symptoms of menopause.</li>
                      <li>Treatment with radiation therapy to the breast/chest.</li>
                      <li>Drinking alcohol.</li>
                      <li>Obesity.</li>
                    </ul>

                    <h4>Breast cancer is sometimes caused by inherited gene mutations (changes).</h4>
                    <p>The genes in cells carry the hereditary information that is received from a person’s parents. Hereditary breast cancer makes up about 5% to 10% of all breast cancer. Some mutated genes related to breast cancer are more common in certain ethnic groups.</p>
                    <p>Women who have certain gene mutations, such as a BRCA1 or BRCA2 mutation, have an increased risk of breast cancer. These women also have an increased risk of ovarian cancer, and may have an increased risk of other cancers. Men who have a mutated gene related to breast cancer also have an increased risk of breast cancer. </p>
                    <p>There are tests that can detect (find) mutated genes. These genetic tests are sometimes done for members of families with a high risk of cancer. </p>

                    <h4>The use of certain medicines and other factors decrease the risk of breast cancer.</h4>
                    <p>Anything that decreases your chance of getting a disease is called a protective factor. Protective factors for breast cancer include the following:</p>
                    <ul class="my-circle-list">
                      <li>
                          Taking any of the following:
                          <ul class="my-circle-list">
                            <li>Estrogen-only hormone therapy after a hysterectomy.</li>
                            <li>Selective estrogen receptor modulators (SERMs).</li>
                            <li>Aromatase inhibitors.</li>
                          </ul>
                      </li>
                    </ul>
                    </div>
                </div><!-- End Appointment Info -->
            </div>
          
        </div><!-- End Process Steps -->
    </section><!-- /Appointmnet Section -->    

</div>
@endsection