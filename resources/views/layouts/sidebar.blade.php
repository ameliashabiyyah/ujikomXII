
<ul class="nav">

    {{-- Profile --}}
    <li class="nav-item nav-profile">
        <a href="#" class="nav-link">
            <div class="nav-profile-image">
                <img src="{{ asset('assets/images/faces/face1.jpg') }}" alt="profile" />
                <span class="login-status online"></span>
            </div>
            <div class="nav-profile-text d-flex flex-column">
                <span class="font-weight-bold mb-2">David Grey. H</span>
                <span class="text-secondary text-small">Project Manager</span>
            </div>
            <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
        </a>
    </li>

    {{-- Dashboard --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('home.dashboard') }}">
            <span class="menu-title">Dashboard</span>
            <i class="mdi mdi-home menu-icon"></i>
        </a>
    </li>

     {{-- User --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('user.index') }}">
            <span class="menu-title">kasir</span>
            <i class="mdi mdi-account menu-icon"></i>
        </a>
    </li>

    {{-- Barang --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('barang.index') }}">
            <span class="menu-title">Barang</span>
            <i class="mdi mdi-package-variant menu-icon"></i>
        </a>
    </li>

     {{-- jenis --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('jenis.index') }}">
            <span class="menu-title">jenis</span>
            <i class="mdi mdi-tag-multiple menu-icon"></i>
        </a>
    </li>

    {{-- Penjualan --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('penjualan.index') }}">
            <span class="menu-title">Penjualan</span>
            <i class="mdi mdi-cart menu-icon"></i>
        </a>
    </li>

    {{-- Penjualan --}}
    <li class="nav-item">
        <a class="nav-link" href="{{ route('login') }}">
            <span class="menu-title">logout</span>
            <i class="mdi mdi-cart fa-sign-out"></i>
        </a>
    </li>

