
@extends('layouts.apptamu')

@section('title', 'Registrasi Masyarakat')

@section('content')

<style>
    /* SEMBUNYIKAN FOOTER */
    footer,
    .main-footer,
    .footer,
    .footer-tamu {
        display: none !important;
    }

    /* HALAMAN REGISTRASI */
    .register-page {
        width: 100%;
        min-height: calc(100vh - 78px);
        background: linear-gradient(135deg, #f5faf6, #ffffff, #edf7f0);

        display: flex;
        justify-content: center;
        align-items: flex-start;

        padding: 45px 18px 50px;
        box-sizing: border-box;
    }

    /* FORM CARD */
    .register-card {
        width: 100%;
        max-width: 490px;
        margin: 0 auto;

        background: #ffffff;
        border: 1px solid #e6eee9;
        border-radius: 18px;
        padding: 35px 38px;

        box-shadow: 0 12px 40px rgba(25, 80, 48, 0.09);

        animation: registerAppear .6s ease;
        box-sizing: border-box;
    }

    @keyframes registerAppear {
        from {
            opacity: 0;
            transform: translateY(18px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* LOGO */
    .register-logo-wrapper {
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 16px;
    }

    .register-logo {
        width: 85px;
        height: 85px;
        object-fit: contain;
        display: block;
    }

    /* HEADING */
    .register-heading {
        width: 100%;
        text-align: center;
        margin-bottom: 27px;
    }

    .register-heading h3 {
        color: #174d39;
        font-size: 25px;
        font-weight: 700;
        margin: 0 0 8px;
    }

    .register-heading p {
        color: #849188;
        font-size: 13px;
        margin: 0;
        line-height: 1.6;
    }

    /* FORM */
    .register-form {
        width: 100%;
        display: block;
    }

    .register-form .form-group {
        width: 100%;
        margin-bottom: 17px;
    }

    .register-form label {
        display: block;
        width: 100%;
        color: #34483c;
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 7px;
    }

    /* INPUT */
    .register-input {
        width: 100%;
        position: relative;
        display: block;
    }

    .register-input .input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #82968a;
        font-size: 14px;
        z-index: 2;
    }

    .register-input input,
    .register-input textarea {
        display: block;
        width: 100%;
        box-sizing: border-box;

        border: 1px solid #dfe8e1;
        border-radius: 9px;
        background: #fbfdfb;

        color: #34483c;
        font-size: 13px;
        outline: none;

        transition: .25s ease;
    }

    .register-input input {
        height: 45px;
        padding: 10px 42px 10px 40px;
    }

    .register-input textarea {
        min-height: 78px;
        padding: 12px 12px 12px 40px;
        resize: vertical;
    }

    .register-input input:focus,
    .register-input textarea:focus {
        border-color: #16834d;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(22, 131, 77, .09);
    }

    .register-input input::placeholder,
    .register-input textarea::placeholder {
        color: #a6b2aa;
    }

    /* PASSWORD */
    .password-toggle {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: #82968a;
        cursor: pointer;
        padding: 5px;
        z-index: 3;
    }

    .password-toggle:hover {
        color: #087743;
    }

    /* HINT DAN ERROR */
    .register-hint {
        display: block;
        color: #89978e;
        font-size: 11px;
        margin-top: 5px;
    }

    .register-error {
        color: #dc3545;
        font-size: 11px;
        margin-top: 5px;
    }

    .register-alert {
        border-radius: 9px;
        font-size: 12px;
        padding: 11px 13px;
        margin-bottom: 18px;
    }

    /* BUTTON */
    .register-button {
        width: 100%;
        height: 47px;
        display: block;

        border: none;
        border-radius: 9px;
        background: #087743;
        color: #ffffff;

        font-size: 14px;
        font-weight: 650;
        margin-top: 7px;

        cursor: pointer;
        transition: .25s ease;
        box-shadow: 0 5px 13px rgba(8, 119, 67, .15);
    }

    .register-button:hover {
        background: #066237;
        transform: translateY(-2px);
        box-shadow: 0 7px 17px rgba(8, 119, 67, .22);
    }

    /* LOGIN LINK */
    .register-login {
        width: 100%;
        text-align: center;
        margin-top: 22px;
        color: #849087;
        font-size: 12px;
    }

    .register-login a {
        color: #087743;
        font-weight: 700;
        text-decoration: none;
    }

    .register-login a:hover {
        color: #045c31;
        text-decoration: underline;
    }

    /* COPYRIGHT */
    .register-copyright {
        text-align: center;
        margin-top: 22px;
        color: #a0aaa3;
        font-size: 10px;
        line-height: 1.6;
    }

    /* RESPONSIVE */
    @media (max-width: 576px) {
        .register-page {
            padding: 35px 13px 35px;
        }

        .register-card {
            padding: 28px 22px;
        }

        .register-heading h3 {
            font-size: 22px;
        }

        .register-logo {
            width: 76px;
            height: 76px;
        }
    }
</style>


<div class="register-page">

    <div class="register-card">

        {{-- LOGO --}}
        <div class="register-logo-wrapper">
            <img
                src="{{ asset('images/logo/logo-kua.png') }}"
                alt="Logo KUA"
                class="register-logo"
            >
        </div>

        {{-- JUDUL --}}
        <div class="register-heading">
            <h3>Registrasi Masyarakat</h3>
            <p>
                Buat akun untuk menggunakan layanan
                Konsultasi Digital KUA.
            </p>
        </div>

        {{-- ERROR --}}
        @if ($errors->any())
            <div class="alert alert-danger register-alert">
                <i class="fas fa-exclamation-circle mr-1"></i>
                Periksa kembali data yang kamu masukkan.
            </div>
        @endif

        {{-- FORM --}}
        <form
            action="{{ route('register.masyarakat.process') }}"
            method="POST"
            class="register-form"
        >
            @csrf

            {{-- NAMA LENGKAP --}}
            <div class="form-group">
                <label for="nama">Nama Lengkap</label>

                <div class="register-input">
                    <i class="fas fa-user input-icon"></i>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama lengkap"
                        autocomplete="name"
                        required
                    >
                </div>

                @error('nama')
                    <div class="register-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- USERNAME --}}
            <div class="form-group">
                <label for="username">Username</label>

                <div class="register-input">
                    <i class="fas fa-at input-icon"></i>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Contoh: ahmadfauzi"
                        autocomplete="username"
                        required
                    >
                </div>

                <small class="register-hint">
                    Username digunakan untuk login dan tidak boleh memakai spasi.
                </small>

                @error('username')
                    <div class="register-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- EMAIL --}}
            <div class="form-group">
                <label for="email">
                    Email <span class="text-muted">(Opsional)</span>
                </label>

                <div class="register-input">
                    <i class="fas fa-envelope input-icon"></i>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan alamat email"
                        autocomplete="email"
                    >
                </div>

                @error('email')
                    <div class="register-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- NOMOR HP --}}
            <div class="form-group">
                <label for="noHp">
                    Nomor HP <span class="text-muted">(Opsional)</span>
                </label>

                <div class="register-input">
                    <i class="fas fa-phone input-icon"></i>
                    <input
                        type="tel"
                        id="noHp"
                        name="noHp"
                        value="{{ old('noHp') }}"
                        placeholder="Contoh: 081234567890"
                        autocomplete="tel"
                    >
                </div>

                @error('noHp')
                    <div class="register-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- ALAMAT --}}
            <div class="form-group">
                <label for="alamat">
                    Alamat <span class="text-muted">(Opsional)</span>
                </label>

                <div class="register-input">
                    <i
                        class="fas fa-map-marker-alt input-icon"
                        style="top: 18px; transform: none;"
                    ></i>
                    <textarea
                        id="alamat"
                        name="alamat"
                        placeholder="Masukkan alamat tempat tinggal"
                    >{{ old('alamat') }}</textarea>
                </div>

                @error('alamat')
                    <div class="register-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- PASSWORD --}}
            <div class="form-group">
                <label for="password">Password</label>

                <div class="register-input">
                    <i class="fas fa-lock input-icon"></i>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword('password', 'eyePassword')"
                    >
                        <i class="fas fa-eye" id="eyePassword"></i>
                    </button>
                </div>

                @error('password')
                    <div class="register-error">{{ $message }}</div>
                @enderror
            </div>

            {{-- KONFIRMASI PASSWORD --}}
            <div class="form-group">
                <label for="password_confirmation">
                    Konfirmasi Password
                </label>

                <div class="register-input">
                    <i class="fas fa-lock input-icon"></i>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Ulangi password"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword('password_confirmation', 'eyeConfirmation')"
                    >
                        <i class="fas fa-eye" id="eyeConfirmation"></i>
                    </button>
                </div>
            </div>

            {{-- TOMBOL --}}
            <button type="submit" class="register-button">
                <i class="fas fa-user-plus mr-1"></i>
                Daftar Sekarang
            </button>

        </form>

        {{-- LOGIN --}}
        <div class="register-login">
            Sudah memiliki akun?
            <a href="{{ route('login.masyarakat') }}">
                Login Sekarang
            </a>
        </div>

        {{-- COPYRIGHT TANPA FOOTER --}}
        <div class="register-copyright">
            &copy; {{ date('Y') }}
            Konsultasi Digital KUA Kecamatan Karang Baru
        </div>

    </div>

</div>

<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>

@endsection
