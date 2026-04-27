<nav class="main-header navbar navbar-expand navbar-white navbar-light">

    {{-- LEFT (kosong / menu toggle) --}}
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    {{-- RIGHT (LOGOUT) --}}
    <ul class="navbar-nav ml-auto">

        <li class="nav-item dropdown">
            <a class="nav-link" data-toggle="dropdown" href="#">
                <i class="fas fa-user"></i>
                {{ auth()->user()->username ?? 'User' }}
            </a>

            <div class="dropdown-menu dropdown-menu-right">

                <form action="{{ route('auth.user.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>

            </div>
        </li>

    </ul>
</nav>