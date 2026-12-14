<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | Admin Jadwal Kereta</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('DataTables/datatables.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <script src="{{ asset('DataTables/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('DataTables/datatables.min.js') }}"></script>
</head>

<body>
    <aside class="admin-sidebar shadow">
        <div class="sidebar-brand">
            <i class="bi bi-train-front-fill"></i>
            <h5>JADWAL KERETA</h5>
            <small>ADMIN PANEL</small>
        </div>

        <div class="sidebar-title">MENU UTAMA</div>

        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.home') ? 'active' : '' }}" href="{{ route('admin.home') }}">
                    <i class="bi bi-grid-1x2-fill"></i> <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}" href="{{ route('admin.jadwal.index') }}">
                    <i class="bi bi-calendar2-week-fill"></i> <span>Data Jadwal Kereta</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}" target="_blank">
                    <i class="bi bi-globe2"></i> <span>Lihat Website</span>
                </a>
            </li>
        </ul>

        <div class="sidebar-logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm w-100 py-2">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <div class="admin-content">
        <div class="admin-navbar">
            <div>
                <h5><i class="bi bi-speedometer2 me-2"></i>@yield('title', 'Dashboard')</h5>
                <small class="text-muted">Sistem Informasi Jadwal Kereta Api</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="admin-avatar"><i class="bi bi-person-fill"></i></span>
                <div class="lh-sm">
                    <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                    <small class="text-muted">{{ '@' . auth()->user()->username }}</small>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
