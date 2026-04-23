<nav class="main-header navbar navbar-expand navbar-white navbar-light">

    <!-- LEFT: TOGGLE SIDEBAR (TOMBOL 3 GARIS) -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="javascript:void(0)" role="button">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    <!-- RIGHT: USER MENU -->
    <ul class="navbar-nav ml-auto">

        <li class="nav-item dropdown">

            <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#">
                <i class="far fa-user"></i>
                {{ session('username') ?? 'User' }}
            </a>

            <div class="dropdown-menu dropdown-menu-right">

                <a href="#" class="dropdown-item">
                    Profil
                </a>

                <div class="dropdown-divider"></div>

                <!-- LOGOUT USER -->
                <a href="{{ route('auth.user.logout') }}"
                   class="dropdown-item text-danger"
                   onclick="return confirm('Yakin ingin logout?')">

                    Logout
                </a>

            </div>
        </li>

    </ul>
</nav>