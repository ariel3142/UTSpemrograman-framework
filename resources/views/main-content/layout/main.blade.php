<!DOCTYPE html>
<html lang="id">
<head>
    @include('main-content.partials.head')
</head>

<body>
    <div class="container-xxl bg-white p-0">

        {{-- Spinner --}}
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 
            d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>

        {{-- Navbar --}}
        @include('main-content.partials.header')

        {{-- Main Content (isi halaman seperti hero, service, about, dll) --}}
        <main>
            @yield('content')
        </main>

        {{-- Footer --}}
        @include('main-content.partials.footer')

        {{-- Back to Top Button --}}
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top">
            <i class="bi bi-arrow-up"></i>
        </a>

    </div>

    {{-- Script JS --}}
    @include('main-content.partials.scripts')
</body>
</html>
