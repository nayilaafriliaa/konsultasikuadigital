<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Masyarakat') KUA Konsultasi</title>

    <link rel="icon" type="image/png" href="{{ asset('images/logo/logo-kua.png') }}">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- AdminLTE -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">

    @stack('styles')

    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            font-size: 13px;
            background: #f4f6f9;
        }

        .content-wrapper {
            background: #f4f6f9;
            min-height: calc(100vh - 57px);
        }

        .main-header {
            border-bottom: 1px solid #e9ecef;
        }

        .main-sidebar {
            background: #08744F;
        }

        .brand-link {
            border-bottom: 1px solid rgba(255,255,255,.12) !important;
        }

        .brand-text {
            color: #fff;
            font-weight: 600 !important;
        }

        .nav-sidebar .nav-link {
            color: rgba(255,255,255,.85);
            border-radius: 5px;
            margin: 2px 8px;
            width: auto;
            transition: .2s;
        }

        .nav-sidebar .nav-link:hover {
            background: rgba(255,255,255,.12);
            color: #fff;
        }

        .nav-sidebar .nav-link.active {
            background: #fff;
            color: #08744F;
            font-weight: 600;
            box-shadow: none;
        }

        .content {
            padding: 15px 20px;
        }

        .content-header h1 {
            font-size: 20px;
            font-weight: 600;
            color: #333;
        }

        .card {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,.025);
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #eee;
        }

        .btn-success {
            background: #08744F;
            border-color: #08744F;
        }

        .btn-success:hover {
            background: #065d40;
            border-color: #065d40;
        }

        @media (max-width: 768px) {
            .content {
                padding: 12px;
            }

            .content-header h1 {
                font-size: 18px;
            }
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

    {{-- NAVBAR MASYARAKAT --}}
    @include('layouts.masyarakat.navbar')

    {{-- SIDEBAR MASYARAKAT --}}
    @include('layouts.masyarakat.sidebar')

    {{-- CONTENT --}}
    <div class="content-wrapper">

        <section class="content-header">
            <div class="container-fluid">
                @yield('breadcrumb')
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </section>

    </div>

    {{-- FOOTER --}}
    @include('layouts.masyarakat.footer')

</div>

<!-- JavaScript -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
    $(document).ready(function () {

        $('#toggleSidebar').on('click', function (e) {
            e.preventDefault();

            if ($(window).width() <= 991.98) {
                $('body').toggleClass('sidebar-open');
            } else {
                $('body').toggleClass('sidebar-collapse');
            }
        });

        // Tutup sidebar ketika area konten diklik pada layar kecil
        $('.content-wrapper').on('click', function () {
            if ($(window).width() <= 991.98) {
                $('body').removeClass('sidebar-open');
            }
        });

    });
</script>

@stack('scripts')

</body>
</html>
