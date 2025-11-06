<!doctype html>
<html lang="en">

<head>
    {{-- =======================
        HEAD SECTION
    ======================= --}}
    @include('admin.layout.head') {{-- memanggil head.blade.php --}}
    <title>@yield('title', 'Admin Dashboard')</title>
</head>

<body data-topbar="dark">

    <!-- Begin page -->
    <div id="layout-wrapper">

        {{-- =======================
            HEADER / TOPBAR
        ======================= --}}
        @include('admin.layout.header')

        {{-- =======================
            LEFT SIDEBAR
        ======================= --}}
        @include('admin.layout.sidebar-left')

        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">

            <div class="page-content">
                <div class="container-fluid">
                    {{-- Tempat semua isi halaman admin (Dashboard, Tables, Form, dll) --}}
                    @yield('content')
                </div>
            </div>
            <!-- End Page-content -->

            {{-- =======================
                FOOTER
            ======================= --}}
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <script>document.write(new Date().getFullYear())</script> © Upcube.
                        </div>
                        <div class="col-sm-6">
                            <div class="text-sm-end d-none d-sm-block">
                                Crafted with <i class="mdi mdi-heart text-danger"></i> by Themesdesign
                            </div>
                        </div>
                    </div>
                </div>
            </footer>

        </div>
        <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->


    {{-- =======================
        RIGHT SIDEBAR + OVERLAY
    ======================= --}}
    @include('admin.layout.sidebar-right')

    <div class="rightbar-overlay"></div>

    {{-- =======================
        JAVASCRIPT FILES
    ======================= --}}
    @include('admin.layout.scripts')

</body>

</html>
