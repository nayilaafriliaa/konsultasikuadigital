<aside class="main-sidebar sidebar-dark-primary elevation-4">

    {{-- Brand --}}
    <a href="{{ route('user.dashboard.admin') }}" class="brand-link">
        <span class="brand-text font-weight-bold">Admin SewaAlat</span>
    </a>

    <div class="sidebar">

        {{-- User Panel --}}
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info">
                <a href="#" class="d-block">
                    {{ auth()->user()->username }}
                    <br>
                    <small class="text-muted">
                        {{ strtoupper(auth()->user()->role) }}
                    </small>
                </a>
            </div>
        </div>

        {{-- Menu --}}
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column">

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a href="{{ route('user.dashboard.admin') }}" class="nav-link">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-header">MASTER DATA</li>

                <li class="nav-item">
                    <a href="{{ route('user.master.user.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Manajemen User</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('user.master.penyewa.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-user-tag"></i>
                        <p>Penyewa</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('user.master.kategori.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-tags"></i>
                        <p>Kategori</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('user.master.merk.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-copyright"></i>
                        <p>Merk</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('user.master.kondisi.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-clipboard-check"></i>
                        <p>Kondisi</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('user.master.alat.index') }}" class="nav-link">
                        <i class="nav-icon fas fa-tools"></i>
                        <p>Alat</p>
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

            </ul>
        </nav>
    </div>
</aside>