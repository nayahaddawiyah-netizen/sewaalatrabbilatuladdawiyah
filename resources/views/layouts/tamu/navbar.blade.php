<nav class="main-header navbar navbar-expand-md navbar-light navbar-white shadow-sm">
    <div class="container">

        <a href="{{ route('home') }}" class="navbar-brand">
            <span class="font-weight-bold text-success">SewaAlat</span>
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarCollapse">

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Home</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('daftarkategori') }}" class="nav-link {{ request()->is('daftarkategori') ? 'active' : '' }}">Kategori</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('daftarisi') }}" class="nav-link {{ request()->is('daftarisi') ? 'active' : '' }}">Daftar Isi</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('tentang') }}" class="nav-link {{ request()->is('tentang') ? 'active' : '' }}">Tentang</a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('kontak') }}" class="nav-link {{ request()->is('kontak') ? 'active' : '' }}">Kontak</a>
                </li>
            </ul>

            <ul class="navbar-nav ml-auto align-items-center">

                <li class="nav-item mr-2">
                    <form action="#" class="form-inline">
                        <div class="input-group input-group-sm">
                            <input class="form-control" type="search" placeholder="Cari alat...">
                            <div class="input-group-append">
                                <button class="btn btn-outline-secondary" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </li>

                <li class="nav-item mr-2">
                    <a href="{{ route('auth.penyewa.login') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-user"></i> Penyewa
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('auth.user.login') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-user-shield"></i> User
                    </a>
                </li>
            </ul>

        </div>
    </div>
</nav>