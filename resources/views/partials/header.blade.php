<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container position-relative d-flex align-items-center justify-content-between">

      <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.webp" alt=""> -->
        <h1 class="sitename">Cancer<span>Awarenss</span></h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="{{ route('home') }}" class="active">Home</a></li>
          <li class="dropdown"><a href="#"><span>Cancer Types</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="{{ route('cancer.lung.overview') }}">Lung</a></li>
              <li><a href="{{ route('cancer.breast.prevention') }}">Breast</a></li>
              <li><a href="{{ route('cancer.breast.prevention') }}">Cervical</a></li>
              <li><a href="{{ route('cancer.breast.prevention') }}">Oral</a></li>
            </ul>
          </li>
          <li><a href="{{ route('prevention.guidelines') }}">Research</a></li>
          <li><a href="{{ route('treatment.guidelines') }}">Grants & Training</a></li>
          <li><a href="{{ route('contactus') }}">Contact Us</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="{{ route('faqs') }}">FAQs</a>

    </div>
</header>