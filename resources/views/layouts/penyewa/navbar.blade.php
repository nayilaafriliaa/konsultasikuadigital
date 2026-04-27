<nav class="main-header navbar navbar-expand navbar-white navbar-light">

    {{-- MENU TOGGLE --}}
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    {{-- TITLE --}}
    <span class="navbar-brand mx-auto font-weight-bold">
        Sewa Alat
    </span>

    {{-- USER DROPDOWN --}}
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="far fa-user-circle"></i>
            </a>

            <div class="dropdown-menu dropdown-menu-right">

                {{-- NAMA PENYEWA (SESSION) --}}
                <span class="dropdown-item-text">
                    {{ session('nama') ?? 'Penyewa' }}
                </span>

                <div class="dropdown-divider"></div>

                {{-- LOGOUT (BENAR) --}}
                <form action="{{ route('auth.penyewa.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>

            </div>
        </li>
    </ul>

</nav>