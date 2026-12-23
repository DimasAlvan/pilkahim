<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PILKAHIM') - SPK Pemilihan Ketua Himpunan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #F8FAFC; color: #0F172A; }
        .sidebar { min-height: 100vh; background-color: #1E3A8A; color: #ffffff; }
        .sidebar .nav-link { color: rgba(255, 255, 255, 0.8); padding: 12px 20px; border-radius: 8px; margin: 4px 12px; font-weight: 500; transition: all 0.2s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: #0D9488; color: #ffffff; }
        .sidebar .nav-link i { margin-right: 10px; font-size: 1.1rem; }
        .topbar { background-color: #ffffff; border-bottom: 1px solid #E2E8F0; }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04); }
        .btn-primary { background-color: #1E3A8A; border-color: #1E3A8A; }
        .btn-primary:hover { background-color: #172554; border-color: #172554; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse px-0">
            <div class="p-4 text-center border-bottom border-light border-opacity-10">
                <h4 class="fw-bold mb-0"><i class="bi bi-award-fill text-warning me-2"></i>PILKAHIM</h4>
                <small class="text-white-50">SPK Metode SAW</small>
            </div>
            <ul class="nav flex-column mt-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>

                @if(Auth::user()->role === 'admin')
                <li class="nav-item mt-2 px-4">
                    <small class="text-uppercase text-white-50 fw-semibold" style="font-size: 11px;">Data Master</small>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kriteria.*') ? 'active' : '' }}" href="{{ route('kriteria.index') }}">
                        <i class="bi bi-list-check"></i> Data Kriteria
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('sub-kriteria.*') ? 'active' : '' }}" href="{{ route('sub-kriteria.index') }}">
                        <i class="bi bi-sliders"></i> Sub-Kriteria
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kandidat.*') ? 'active' : '' }}" href="{{ route('kandidat.index') }}">
                        <i class="bi bi-people-fill"></i> Data Kandidat
                    </a>
                </li>
                @endif

                <li class="nav-item mt-2 px-4">
                    <small class="text-uppercase text-white-50 fw-semibold" style="font-size: 11px;">Penilaian & SPK</small>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('evaluasi.*') ? 'active' : '' }}" href="{{ route('evaluasi.index') }}">
                        <i class="bi bi-pencil-square"></i> Input Evaluasi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('saw.*') ? 'active' : '' }}" href="{{ route('saw.index') }}">
                        <i class="bi bi-calculator-fill"></i> Perhitungan SAW
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                        <i class="bi bi-file-earmark-pdf-fill"></i> Laporan Hasil
                    </a>
                </li>
            </ul>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-0">
            <header class="topbar py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold text-dark">@yield('page-title', 'Dashboard')</h5>
                <div class="d-flex align-items-center gap-3">
                    <div class="text-end">
                        <div class="fw-semibold" style="font-size: 14px;">{{ Auth::user()->nama }}</div>
                        <span class="badge bg-primary text-uppercase" style="font-size: 10px;">{{ Auth::user()->role }}</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-box-arrow-right"></i> Keluar
                        </button>
                    </form>
                </div>
            </header>

            <div class="p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <ul class="mb-0">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>