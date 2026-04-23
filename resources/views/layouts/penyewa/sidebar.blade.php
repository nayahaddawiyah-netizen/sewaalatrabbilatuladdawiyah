<aside class="main-sidebar sidebar-dark-primary elevation-4">

    <!-- BRAND -->
    <a href="{{ url('/zona-penyewa/dashboard') }}" class="brand-link text-center">
        <span class="brand-text font-weight-light">PENYEWA</span>
    </a>

    <div class="sidebar">

        <!-- USER PANEL -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info">
                <a href="#" class="d-block">
                    {{ session('nama') ?? 'Penyewa' }}
                </a>
            </div>
        </div>

        <!-- MENU -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">

                <!-- DASHBOARD -->
                <li class="nav-item">
                    <a href="{{ url('/zona-penyewa/dashboard') }}" class="nav-link">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- PEMESANAN -->
                <li class="nav-item">
                    <a href="{{ url('/penyewa/pemesanan') }}" class="nav-link">
                        <i class="nav-icon fas fa-shopping-cart"></i>
                        <p>Pemesanan Saya</p>
                    </a>
                </li>

                <!-- PEMBAYARAN -->
                <li class="nav-item">
                    <a href="{{ url('/penyewa/pembayaran') }}" class="nav-link">
                        <i class="nav-icon fas fa-money-bill"></i>
                        <p>Pembayaran</p>
                    </a>
                </li>

                <!-- PEMISAH -->
                <li class="nav-header">AKUN</li>

                <!-- LOGOUT -->
                <li class="nav-item">
                    <form action="{{ route('penyewa.logout') }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit"
                            class="nav-link text-danger border-0 bg-transparent w-100 text-left"
                            onclick="return confirm('Apakah Anda yakin ingin logout?')">

                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Logout</p>
                        </button>
                    </form>
                </li>

            </ul>
        </nav>

    </div>
</aside>