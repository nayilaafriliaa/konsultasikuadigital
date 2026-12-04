<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard') | Konsultasi Digital KUA</title>

    <!-- GOOGLE FONT -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,600,700">

    <!-- FONT AWESOME -->
    <link rel="stylesheet"
        href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">

    <!-- ADMINLTE CSS -->
    <link rel="stylesheet"
        href="{{ asset('dist/css/adminlte.min.css') }}">

    <!-- CUSTOM STYLE -->
    <style>
        :root {
            --kua-primary: #087b48;
            --kua-dark: #06452f;
            --kua-light: #eaf6ef;
            --kua-background: #f4f8f5;
        }

        body {
            font-family: 'Source Sans Pro', sans-serif;
            font-size: 15px;
            background: var(--kua-background);
        }

        /* =========================
           NAVBAR
        ========================= */
        .main-header {
            background: #ffffff !important;
            border-bottom: 1px solid #e8eee9;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .035);
            min-height: 57px;
        }

        .main-header .nav-link {
            color: #34483c !important;
        }

        .main-header .nav-link:hover {
            color: var(--kua-primary) !important;
        }

        /* =========================
           SIDEBAR
        ========================= */
        .main-sidebar {
            background: linear-gradient(180deg,
                    #075c3b 0%,
                    #03452e 100%) !important;
        }

        .brand-link {
            background: #06452f !important;
            border-bottom: 1px solid rgba(255, 255, 255, .12) !important;
            min-height: 60px;
        }

        .brand-image {
            background: white;
            padding: 3px;
            object-fit: contain;
        }

        .sidebar-dark-success .nav-sidebar>.nav-item>.nav-link {
            color: #e5f3eb;
            border-radius: 8px;
            margin: 3px 10px;
            padding: 11px 12px;
            transition: .2s ease;
        }

        .sidebar-dark-success .nav-sidebar>.nav-item>.nav-link:hover {
            background: rgba(255, 255, 255, .13);
            color: white;
        }

        .sidebar-dark-success .nav-sidebar>.nav-item>.nav-link.active {
            background: #20a568;
            color: white;
            font-weight: 600;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .12);
        }

        .sidebar .nav-header {
            color: #a6d9bb;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            padding: 15px 15px 7px;
        }

        .sidebar-dark-success .user-panel {
            border-bottom: 1px solid rgba(255, 255, 255, .15);
        }

        /* =========================
           CONTENT
        ========================= */
        .content-wrapper {
            background: var(--kua-background);
        }

        .content-header {
            padding: 18px 20px 5px;
        }

        .content {
            padding: 10px 20px 20px;
        }

        .content-header h1 {
            font-size: 23px;
            font-weight: 600;
            color: #263d30;
        }

        /* =========================
           CARD
        ========================= */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .045);
            margin-bottom: 20px;
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #edf1ee;
            border-radius: 12px 12px 0 0 !important;
        }

        /* =========================
           BUTTON
        ========================= */
        .btn-success {
            background: var(--kua-primary);
            border-color: var(--kua-primary);
        }

        .btn-success:hover {
            background: var(--kua-dark);
            border-color: var(--kua-dark);
        }

        /* =========================
           TABLE
        ========================= */
        .table thead th {
            background: #edf7f0;
            color: #315b42;
            font-weight: 600;
            border-bottom: none;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        /* =========================
           FOOTER
        ========================= */
        .main-footer {
            background: #fff;
            border-top: 1px solid #e8eee9;
            padding: 15px 20px;
            color: #66756b;
            font-size: 13px;
        }

        /* =========================
           RESPONSIVE
        ========================= */
        @media (max-width: 767px) {
            .content {
                padding: 10px;
            }

            .content-header {
                padding: 15px 10px 5px;
            }

            .content-header h1 {
                font-size: 20px;
            }

            .main-footer {
                text-align: center;
            }
        }
    </style>

    @stack('styles')

</head>

<body class="hold-transition sidebar-mini layout-fixed">

    <div class="wrapper">

        <!-- =====================================
         NAVBAR
    ====================================== -->
        @include('layouts.user.navbar')


        <!-- =====================================
         SIDEBAR BERDASARKAN ROLE
    ====================================== -->

        @auth('user')
        @if(auth('user')->user()->role === 'admin')

        @include('layouts.user.sidebaradmin')

        @elseif(auth('user')->user()->role === 'petugas')
        @include('layouts.user.sidebarpetugas')

        @endif

        @endauth


        <!-- =====================================
         CONTENT WRAPPER
    ====================================== -->
        <div class="content-wrapper">

            <!-- NOTIFIKASI -->
            <section class="content-header">

                <div class="container-fluid">

                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle mr-2"></i>
                        {{ session('success') }}

                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                    @endif

                    @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        {{ session('error') }}

                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">

                        <strong>
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            Terjadi kesalahan!
                        </strong>

                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                        <button type="button" class="close" data-dismiss="alert">
                            <span>&times;</span>
                        </button>

                    </div>
                    @endif

                </div>

            </section>


            <!-- ISI HALAMAN -->
            @yield('content')

        </div>


        <!-- =====================================
         FOOTER
    ====================================== -->
        @include('layouts.user.footer')


        <!-- CONTROL SIDEBAR -->
        <aside class="control-sidebar control-sidebar-dark">
        </aside>

    </div>


    <!-- =========================================
     JAVASCRIPT
========================================== -->

    <!-- JQUERY -->
    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>

    <!-- BOOTSTRAP -->
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- ADMINLTE -->
    <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

   {{-- Script notifikasi dinonaktifkan sementara untuk pengujian --}}
@stack('scripts')

</body>

</html>