<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <a href="{{ route('user.dashboard.petugas') }}" class="brand-link text-center">
        <span class="brand-text font-weight-bold">PETUGAS PANEL</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column">

                <li class="nav-item">
                    <a href="{{ route('user.dashboard.petugas') }}" class="nav-link">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">TRANSAKSI</li>

                <li class="nav-item">
                    <a href="{{ route('user.transaksi.pemesanan.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>Pemesanan</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('user.transaksi.pembayaran.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-money-bill"></i>
                        <p>Pembayaran</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('user.transaksi.denda.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-exclamation-triangle"></i>
                        <p>Denda</p>
                    </a>
                </li>

                <li class="nav-header">KONTEN</li>

                <li class="nav-item">
                    <a href="{{ route('user.artikel.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-newspaper"></i>
                        <p>Artikel</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('user.komentar.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-comments"></i>
                        <p>Komentar</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>