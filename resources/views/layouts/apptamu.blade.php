<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @yield('title', 'Konsultasi Digital KUA Kecamatan Karang Baru')
    </title>

    <meta name="description"
          content="@yield('description', 'Layanan Konsultasi Digital KUA Kecamatan Karang Baru')">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">

    <!-- AdminLTE CSS -->
    <link rel="stylesheet"
          href="{{ asset('dist/css/adminlte.min.css') }}">

    <!-- CSS Tambahan -->
    @stack('styles')

</head>

<body class="hold-transition layout-top-nav">

<div class="wrapper">

    <!-- NAVBAR TERPISAH -->
    @include('layouts.tamu.navbar')

    <!-- KONTEN UTAMA -->
    <div class="content-wrapper">

        <div class="content">
            @yield('content')
        </div>

    </div>

    <!-- FOOTER TERPISAH -->
    @include('layouts.tamu.footer')

</div>

<!-- JAVASCRIPT -->
<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>

<script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

<!-- JAVASCRIPT TAMBAHAN -->
@stack('scripts')

</body>
</html>
