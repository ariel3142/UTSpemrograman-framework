<!-- Navbar & Hero Start -->
<div class="container-xxl position-relative p-0">

  <!-- Navbar Start -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4 px-lg-5 py-3 py-lg-0">
    <div class="container-fluid">
      <a href="{{ route('main.index') }}" class="navbar-brand p-0 d-flex align-items-center gap-2">
        <img src="{{ asset('assets/main-content/img/logo.png') }}" alt="Logo" height="40"
             onerror="this.style.display='none'">
        <h1 class="text-primary m-0"><i class="fa fa-utensils me-2"></i>Restoran</h1>
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse"
              aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="fa fa-bars"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto py-0 pe-4">
          <a href="{{ route('main.index') }}" class="nav-item nav-link {{ request()->routeIs('main.index') ? 'active' : '' }}">Home</a>
          <a href="{{ route('main.about') }}" class="nav-item nav-link {{ request()->routeIs('main.about') ? 'active' : '' }}">About</a>
          <a href="{{ route('main.service') }}" class="nav-item nav-link {{ request()->routeIs('main.service') ? 'active' : '' }}">Service</a>
          <a href="{{ route('main.menu') }}" class="nav-item nav-link {{ request()->routeIs('main.menu') ? 'active' : '' }}">Menu</a>

          <div class="nav-item dropdown">
            <a class="nav-link dropdown-toggle {{ request()->routeIs('main.booking') || request()->routeIs('main.team') || request()->routeIs('main.testimonial') ? 'active' : '' }}"
               href="#" id="pagesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Pages
            </a>
            <ul class="dropdown-menu m-0" aria-labelledby="pagesDropdown">
              <li><a class="dropdown-item {{ request()->routeIs('main.booking') ? 'active' : '' }}" href="{{ route('main.booking') }}">Booking</a></li>
              <li><a class="dropdown-item {{ request()->routeIs('main.team') ? 'active' : '' }}" href="{{ route('main.team') }}">Our Team</a></li>
              <li><a class="dropdown-item {{ request()->routeIs('main.testimonial') ? 'active' : '' }}" href="{{ route('main.testimonial') }}">Testimonial</a></li>
            </ul>
          </div>

          <a href="{{ route('main.contact') }}" class="nav-item nav-link {{ request()->routeIs('main.contact') ? 'active' : '' }}">Contact</a>
        </div>

        <a href="{{ route('main.booking') }}" class="btn btn-primary py-2 px-4 {{ request()->routeIs('main.booking') ? 'active' : '' }}">Book A Table</a>
      </div>
    </div>
  </nav>
  <!-- Navbar End -->


  <!-- Hero Header Start -->
  @if (!request()->routeIs('main.index')) {{-- Hero hanya tampil selain halaman home --}}
  <div class="container-xxl py-5 bg-dark hero-header mb-5">
    <div class="container text-center my-5 pt-5 pb-4">
      <h1 class="display-3 text-white mb-3 animated slideInDown">
        {{-- tampilkan nama halaman --}}
        @switch(true)
          @case(request()->routeIs('main.about'))
            About Us
            @break
          @case(request()->routeIs('main.service'))
            Our Services
            @break
          @case(request()->routeIs('main.menu'))
            Our Menu
            @break
          @case(request()->routeIs('main.booking'))
            Book A Table
            @break
          @case(request()->routeIs('main.team'))
            Our Team
            @break
          @case(request()->routeIs('main.testimonial'))
            Testimonials
            @break
          @case(request()->routeIs('main.contact'))
            Contact Us
            @break
          @default
            Welcome
        @endswitch
      </h1>

      <nav aria-label="breadcrumb">
        <ol class="breadcrumb justify-content-center text-uppercase">
          <li class="breadcrumb-item"><a href="{{ route('main.index') }}">Home</a></li>
          <li class="breadcrumb-item text-white active" aria-current="page">
            @switch(true)
              @case(request()->routeIs('main.about')) About @break
              @case(request()->routeIs('main.service')) Service @break
              @case(request()->routeIs('main.menu')) Menu @break
              @case(request()->routeIs('main.booking')) Booking @break
              @case(request()->routeIs('main.team')) Team @break
              @case(request()->routeIs('main.testimonial')) Testimonial @break
              @case(request()->routeIs('main.contact')) Contact @break
              @default Page
            @endswitch
          </li>
        </ol>
      </nav>
    </div>
  </div>
  @endif
  <!-- Hero Header End -->

</div>
<!-- Navbar & Hero End -->
