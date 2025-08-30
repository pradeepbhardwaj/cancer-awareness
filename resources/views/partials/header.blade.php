<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container position-relative d-flex align-items-center justify-content-between">

      <a href="index.html" class="logo d-flex align-items-center me-auto me-xl-0">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.webp" alt=""> -->
        <h1 class="sitename">Cancer<span>Awarenss</span></h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="{{ route('home') }}" class="active">{{ __('header.menu_item1') }}</a></li>
          <li class="dropdown"><a href="#"><span>{{ __('header.menu_item2') }}</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              @foreach(__('header.sub_menu') AS $key => $val)
              <li><a href="{{ route('cancer.'. $key .'.overview') }}">{{ $val }}</a></li>
              @endforeach
            </ul>
          </li>
          <li><a href="{{ route('prevention.guidelines') }}">{{ __('header.menu_item3') }}</a></li>
          <li><a href="{{ route('treatment.guidelines') }}">{{ __('header.menu_item4') }}</a></li>
          <li><a href="{{ route('contactus') }}">{{ __('header.menu_item5') }}</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <!-- <a class="btn-getstarted" href="{{ route('faqs') }}">FAQs</a> -->
      <form id="form" action="{{ route('language.switch') }}" method="POST">
        @csrf

        <select class="form-field btn-getstarted" name="langugae" onchange="this.form.submit()">
          <option {{ app()->getLocale() == 'hi' ? 'selected' : '' }} value="hi">Hindi</option>
          <option {{ app()->getLocale() == 'en' ? 'selected' : '' }} value="en">English</option>
        </select>
      </form>

    </div>
</header>