<nav class="main-header navbar navbar-expand-md navbar-light navbar-white">
    <div class="container">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="navbar-brand">
            <span class="brand-text font-weight-bold">SewaAlat</span>
        </a>

        {{-- Toggle --}}
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Menu --}}
        <div class="collapse navbar-collapse" id="navbarCollapse">

            <ul class="navbar-nav ml-auto">

                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link">Home</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('daftarkategori') }}" class="nav-link">Kategori</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('tentang') }}" class="nav-link">Tentang</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kontak') }}" class="nav-link">Kontak</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('daftarisi') }}" class="nav-link">Daftar Isi</a>
                </li>

                {{-- AUTH BUTTON --}}
                <li class="nav-item ml-2">
                    <a href="{{ route('auth.user.login') }}" class="btn btn-primary btn-sm">
                        Login User
                    </a>
                </li>

                <li class="nav-item ml-2">
                   <a href="{{ route('auth.penyewa.login') }}" class="btn btn-success btn-sm">
                        Login Penyewa
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>