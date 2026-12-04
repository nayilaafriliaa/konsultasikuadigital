
{{-- =========================================================
    FOOTER - KUA KONSULTASI
    AdminLTE 3
========================================================= --}}

<footer class="main-footer kua-footer">

    <div class="footer-left">

        <div class="footer-logo">
            <img src="{{ asset('images/logo-kua.png') }}"
                 alt="Logo KUA"
                 onerror="this.style.display='none'">
        </div>

        <div class="footer-text">
            <strong>KUA Konsultasi Karang Baru</strong>
            <span>Sistem Informasi Pelayanan dan Konsultasi</span>
        </div>

    </div>

    <div class="footer-right">

        <span>
            &copy; {{ date('Y') }}
            <strong>KUA Konsultasi.</strong>
            All rights reserved.
        </span>

        <span class="footer-version">
            <i class="fas fa-circle"></i>
            Digital Service
        </span>

    </div>

</footer>

<style>
    .kua-footer {
        min-height: 62px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 12px 22px !important;
        margin-left: 0 !important;
        background: #ffffff;
        border-top: 1px solid #edf1ee;
        color: #94a3b8;
        font-size: 10px;
    }

    .footer-left {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .footer-logo img {
        width: 30px;
        height: 30px;
        object-fit: contain;
    }

    .footer-text {
        display: flex;
        flex-direction: column;
        gap: 3px;
    }

    .footer-text strong {
        color: #475569;
        font-size: 11px;
        font-weight: 700;
    }

    .footer-text span {
        color: #94a3b8;
        font-size: 9px;
    }

    .footer-right {
        display: flex;
        align-items: center;
        gap: 13px;
        flex-wrap: wrap;
    }

    .footer-right strong {
        color: #64748b;
    }

    .footer-version {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        background: #f0f8f3;
        border-radius: 20px;
        color: #08744f;
        font-size: 9px;
        font-weight: 700;
    }

    .footer-version i {
        font-size: 6px;
        color: #16a36a;
    }

    @media(max-width: 767px) {
        .kua-footer {
            justify-content: center;
            text-align: center;
            padding: 14px !important;
        }

        .footer-left,
        .footer-right {
            justify-content: center;
        }
    }
</style>
