<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-semibold text-primary" href="{{ route('beranda') }}">
            <i class="bi bi-database-fill me-1"></i>
            Satu Data Pontianak
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#menuUtama" aria-controls="menuUtama"
                aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}"
                       href="{{ route('beranda') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dataset.*') ? 'active' : '' }}"
                       href="{{ route('dataset.index') }}">Dataset</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('opd.*') ? 'active' : '' }}"
                       href="{{ route('opd.index') }}">Perangkat Daerah</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('visualisasi') ? 'active' : '' }}"
                       href="{{ route('visualisasi') }}">Visualisasi</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
