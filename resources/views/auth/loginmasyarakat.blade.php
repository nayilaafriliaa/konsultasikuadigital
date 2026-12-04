
@extends('layouts.apptamu')

@section('title', 'Login Masyarakat')

@section('content')

<style>
    /* Hilangkan footer pada halaman login */
    footer,
    .main-footer {
        display: none !important;
    }

    .login-page {
        min-height: calc(100vh - 78px);
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 35px 18px;
    }

    .login-card {
        width: 100%;
        max-width: 430px;
        background: #ffffff;
        border: 1px solid #e8eee9;
        border-radius: 16px;
        padding: 38px 38px;
        box-shadow: 0 8px 30px rgba(24, 70, 43, .08);
        animation: loginFade .5s ease;
    }

    .login-logo {
        width: 65px;
        height: 65px;
        object-fit: contain;
        margin-bottom: 15px;
    }

    .login-heading {
        color: #183c29;
        font-size: 24px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .login-description {
        color: #65736a;
        font-size: 13px;
        margin-bottom: 28px;
        line-height: 1.6;
    }

    .login-content label {
        font-size: 13px;
        color: #344b3b;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .login-field {
        position: relative;
        margin-bottom: 20px;
    }

    .login-field > i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #718278;
        font-size: 14px;
    }

    .login-input {
        height: 47px;
        width: 100%;
        border: 1px solid #dce5de;
        border-radius: 9px;
        background: #ffffff;
        padding: 10px 40px;
        font-size: 13px;
        color: #344c3d;
        outline: none;
        transition: .2s;
    }

    .login-input:focus {
        border-color: #15945b;
        box-shadow: 0 0 0 3px rgba(21,148,91,.09);
    }

    .login-input::placeholder {
        color: #9ba89f;
    }

    .toggle-password {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #718278;
        cursor: pointer;
        font-size: 14px;
    }

    .toggle-password:hover {
        color: #087743;
    }

    .btn-login {
        width: 100%;
        height: 47px;
        border: none;
        border-radius: 9px;
        background: #087743;
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
        margin-top: 5px;
        cursor: pointer;
    }

    .btn-login:hover {
        background: #045b34;
        box-shadow: 0 5px 15px rgba(8,119,67,.18);
        transform: translateY(-1px);
    }

    .register-text {
        text-align: center;
        margin-top: 21px;
        color: #65736a;
        font-size: 12px;
    }

    .register-text a {
        color: #087743;
        font-weight: 700;
        text-decoration: none;
        transition: .2s;
    }

    .register-text a:hover {
        color: #045b34;
        text-decoration: underline;
    }

    .login-back {
        display: block;
        text-align: center;
        margin-top: 22px;
        color: #087743;
        font-size: 13px;
        font-weight: 700;
    }

    .login-back:hover {
        color: #045b34;
        text-decoration: none;
    }

    .login-copyright {
        text-align: center;
        color: #7b887f;
        font-size: 11px;
        margin-top: 25px;
    }

    .login-alert {
        border-radius: 8px;
        font-size: 12px;
        padding: 10px 12px;
    }

    @keyframes loginFade {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 576px) {
        .login-page {
            min-height: calc(100vh - 70px);
            padding: 25px 15px;
        }

        .login-card {
            padding: 32px 23px;
        }

        .login-heading {
            font-size: 22px;
        }
    }
</style>

<div class="login-page">

    <div class="login-card">

        <div class="login-content">

            <div class="text-center">

                <img src="{{ asset('images/logo/logo-kua.png') }}"
                     alt="Logo KUA"
                     class="login-logo"
                     onerror="this.style.display='none';">

                <h2 class="login-heading">
                    Login Masyarakat
                </h2>

                <p class="login-description">
                    Silakan masuk menggunakan akun masyarakat Anda
                    untuk mengakses layanan KUA.
                </p>

            </div>

            @if(session('success'))
                <div class="alert alert-success login-alert">
                    <i class="fas fa-check-circle mr-1"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger login-alert">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger login-alert">
                    <i class="fas fa-exclamation-circle mr-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ url('/loginmasyarakat') }}" method="POST">
                @csrf

                <div class="form-group mb-0">
                    <label for="username">Username</label>

                    <div class="login-field">
                        <i class="fas fa-user"></i>

                        <input type="text"
                               name="username"
                               id="username"
                               class="login-input"
                               placeholder="Masukkan username"
                               value="{{ old('username') }}"
                               autocomplete="username"
                               required
                               autofocus>
                    </div>
                </div>

                <div class="form-group mb-0">
                    <label for="password">Password</label>

                    <div class="login-field">
                        <i class="fas fa-lock"></i>

                        <input type="password"
                               name="password"
                               id="password"
                               class="login-input"
                               placeholder="Masukkan password"
                               autocomplete="current-password"
                               required>

                        <span class="toggle-password"
                              onclick="toggleLoginPassword()">
                            <i class="fas fa-eye" id="passwordIcon"></i>
                        </span>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Masuk ke Layanan
                </button>

            </form>

            {{-- Pendaftaran Masyarakat --}}
            <div class="register-text">
                Belum memiliki akun?
                <a href="{{ url('/registermasyarakat') }}">
                    Daftar Sekarang
                </a>
            </div>

            <a href="{{ route('home') }}" class="login-back">
                <i class="fas fa-arrow-left mr-1"></i>
                Kembali ke Beranda
            </a>

            <div class="login-copyright">
                &copy; {{ date('Y') }} Konsultasi Digital KUA
                Kecamatan Karang Baru
            </div>

        </div>

    </div>

</div>

<script>
    function toggleLoginPassword() {
        const password = document.getElementById('password');
        const icon = document.getElementById('passwordIcon');

        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>

@endsection
