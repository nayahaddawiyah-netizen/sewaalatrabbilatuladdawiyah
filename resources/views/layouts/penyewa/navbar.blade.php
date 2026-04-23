<nav class="main-header navbar navbar-expand navbar-white navbar-light">

    <!-- TOGGLE SIDEBAR -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="javascript:void(0)">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    <!-- USER MENU -->
    <ul class="navbar-nav ml-auto">

        <li class="nav-item dropdown">

            <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="javascript:void(0)">
                <i class="far fa-user"></i>
                <span class="ml-1">{{ session('nama') ?? 'Penyewa' }}</span>
            </a>

            <div class="dropdown-menu dropdown-menu-right shadow">

                <!-- DASHBOARD -->
                <a href="{{ route('zonaPenyewa.dashboard') }}" class="dropdown-item">
                    <i class="fas fa-home mr-2"></i> Dashboard
                </a>

                <!-- PROFIL -->
                <a href="{{ route('penyewa.profil') }}" class="dropdown-item">
                    <i class="fas fa-user-circle mr-2"></i> Profil
                </a>

                <div class="dropdown-divider"></div>

                <!-- LOGOUT (FINAL FIX) -->
                <form action="{{ route('penyewa.logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit"
                        class="dropdown-item text-danger"
                        onclick="return confirm('Apakah Anda yakin ingin logout?')">

                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </button>
                </form>

            </div>

        </li>

    </ul>

</nav>