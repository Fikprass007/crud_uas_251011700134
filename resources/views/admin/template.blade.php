<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - AdTracker')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/2.3.2/css/dataTables.bootstrap5.css" rel="stylesheet">
    <style>
        :root {
            --orange: #f97316;
            --orange-dark: #ea580c;
            --orange-soft: #fff7ed;
            --sidebar-width: 250px;
            --navbar-height: 64px;
        }
        body { background-color: #f6f7fb; font-family: 'Segoe UI', system-ui, -apple-system, sans-serif; }
        .admin-navbar { height: var(--navbar-height); background: #fff; border-bottom: 2px solid #fed7aa; z-index: 1030; }
        .brand-mark { color: var(--orange-dark); font-weight: 800; letter-spacing: .5px; font-size: 1.25rem; text-decoration: none; }
        .brand-mark span { color: #1f2937; }
        .admin-sidebar {
            width: var(--sidebar-width);
            position: fixed; top: var(--navbar-height); bottom: 0; left: 0;
            background: linear-gradient(180deg, #1f2937 0%, #111827 100%);
            padding: 20px 0; overflow-y: auto; z-index: 1020;
        }
        .admin-sidebar .nav-link {
            color: #d1d5db; padding: 12px 20px; margin: 2px 12px; border-radius: 10px;
            display: flex; align-items: center; gap: 10px; font-weight: 500;
        }
        .admin-sidebar .nav-link:hover { background: rgba(249,115,22,.15); color: #fff; }
        .admin-sidebar .nav-link.active { background: var(--orange); color: #fff; }
        .admin-sidebar .sidebar-label { color: #9ca3af; font-size: .72rem; text-transform: uppercase; letter-spacing: .08em; padding: 10px 24px; margin-top: 10px; }
        .admin-content { margin-left: var(--sidebar-width); margin-top: var(--navbar-height); padding: 28px; min-height: calc(100vh - var(--navbar-height)); }
        .btn-orange { background: var(--orange); color: #fff; border: none; }
        .btn-orange:hover { background: var(--orange-dark); color: #fff; }
        .btn-outline-orange { border: 1px solid var(--orange); color: var(--orange-dark); }
        .btn-outline-orange:hover { background: var(--orange); color: #fff; }
        .text-orange { color: var(--orange-dark) !important; }
        .bg-orange-soft { background: var(--orange-soft) !important; }
        .stat-card { border-radius: 14px; }
        .icon-badge { width: 46px; height: 46px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }
        .page-header { margin-bottom: 24px; }
        .card { border-radius: 14px; }
        .table thead th { font-size: .82rem; text-transform: uppercase; letter-spacing: .04em; color: #6b7280; }
        @media (max-width: 991px) {
            .admin-sidebar { position: static; width: 100%; height: auto; }
            .admin-content { margin-left: 0; margin-top: 0; padding: 18px; }
            body { padding-top: var(--navbar-height); }
        }
    </style>
</head>
<body>
    <nav class="navbar admin-navbar fixed-top px-3 px-lg-4">
        <a class="brand-mark d-flex align-items-center gap-2" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-bullseye"></i> AD<span>TRACKER</span>
            <span class="badge bg-orange-soft text-orange ms-2" style="font-size:.65rem;">ADMIN</span>
        </a>
        <div class="d-flex align-items-center gap-3 ms-auto">
            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary d-none d-md-inline-flex" target="_blank">
                <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Website
            </a>
            <div class="dropdown">
                <a class="d-flex align-items-center gap-2 text-decoration-none text-dark dropdown-toggle" href="#" data-bs-toggle="dropdown">
                    <div class="icon-badge bg-orange-soft text-orange" style="width:36px;height:36px;font-size:.9rem;"><i class="bi bi-person-fill"></i></div>
                    <span class="fw-semibold d-none d-sm-inline">{{ Auth::user()?->name ?? 'Admin' }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                    <li class="dropdown-item-text">
                        <div class="fw-semibold">{{ Auth::user()?->name }}</div>
                        <small class="text-muted">{{ Auth::user()?->email }}</small>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <aside class="admin-sidebar">
        <div class="px-4 pb-3 mb-2 border-bottom border-secondary">
            <div class="text-white fw-semibold">Panel Admin</div>
            <small class="text-secondary">Kelola campaign & pengguna</small>
        </div>
        <div class="sidebar-label">Menu</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.campaigns.index') }}" class="nav-link {{ request()->routeIs('admin.campaigns.*') ? 'active' : '' }}">
                    <i class="bi bi-megaphone-fill"></i> Data Campaign
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.users') }}" class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill"></i> Data Users
                </a>
            </li>
        </ul>
        <div class="sidebar-label">Akun</div>
        <ul class="nav flex-column">
            <li class="nav-item">
                <form method="POST" action="{{ route('admin.logout') }}" class="px-2">
                    @csrf
                    <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </aside>

    <main class="admin-content">
        <div class="page-header d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <h3 class="fw-bold mb-1">@yield('page-title', 'Dashboard')</h3>
                <p class="text-muted mb-0">@yield('page-subtitle', 'Panel administrasi AdTracker')</p>
            </div>
            <div class="text-muted small">
                <i class="bi bi-calendar3 me-1"></i>{{ now()->format('d M Y') }}
            </div>
        </div>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.bootstrap5.js"></script>
    @yield('scripts')
</body>
</html>
