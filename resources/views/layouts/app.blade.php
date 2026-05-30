<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Coffee Shop Transaction Management System' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div class="layout-shell">
        <aside class="sidebar bg-dark text-white p-3">
            <div class="mb-4">
                <h4 class="mb-1">Coffee Shop</h4>
                <small class="text-white-50">Transaction System</small>
            </div>

            <nav class="nav flex-column gap-1">
                <a class="nav-link sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>

                @if(auth()->user()->isAdmin())
                    <div class="text-uppercase small text-white-50 mt-3 mb-1">Master Data</div>
                    <a class="nav-link sidebar-link {{ request()->routeIs('kasir.*') ? 'active' : '' }}" href="{{ route('kasir.index') }}">
                        <i class="bi bi-people"></i> Kasir
                    </a>
                    <a class="nav-link sidebar-link {{ request()->routeIs('member.*') ? 'active' : '' }}" href="{{ route('member.index') }}">
                        <i class="bi bi-person-badge"></i> Member
                    </a>
                    <a class="nav-link sidebar-link {{ request()->routeIs('menu.*') ? 'active' : '' }}" href="{{ route('menu.index') }}">
                        <i class="bi bi-cup-hot"></i> Menu
                    </a>
                @endif

                <div class="text-uppercase small text-white-50 mt-3 mb-1">Transaksi</div>
                <a class="nav-link sidebar-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}" href="{{ route('transaksi.create') }}">
                    <i class="bi bi-cart-plus"></i> Transaksi Baru
                </a>
                <a class="nav-link sidebar-link {{ request()->routeIs('riwayat-transaksi.*') ? 'active' : '' }}" href="{{ route('riwayat-transaksi.index') }}">
                    <i class="bi bi-clock-history"></i> Riwayat Transaksi
                </a>

                @if(auth()->user()->isAdmin())
                    <div class="text-uppercase small text-white-50 mt-3 mb-1">Laporan</div>
                    <a class="nav-link sidebar-link {{ request()->routeIs('reports.daily') ? 'active' : '' }}" href="{{ route('reports.daily') }}">
                        <i class="bi bi-calendar-day"></i> Harian
                    </a>
                    <a class="nav-link sidebar-link {{ request()->routeIs('reports.monthly') ? 'active' : '' }}" href="{{ route('reports.monthly') }}">
                        <i class="bi bi-calendar-month"></i> Bulanan
                    </a>
                    <a class="nav-link sidebar-link {{ request()->routeIs('reports.yearly') ? 'active' : '' }}" href="{{ route('reports.yearly') }}">
                        <i class="bi bi-calendar3"></i> Tahunan
                    </a>

                    <div class="text-uppercase small text-white-50 mt-3 mb-1">Manajemen</div>
                    <a class="nav-link sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                        <i class="bi bi-person-gear"></i> User
                    </a>
                @endif
            </nav>
        </aside>

        <main class="main-content">
            <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
                <div class="container-fluid">
                    <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                        <i class="bi bi-list"></i>
                    </button>
                    <div>
                        <h5 class="mb-0">{{ $pageTitle ?? 'Dashboard' }}</h5>
                        <small class="text-muted">{{ now()->translatedFormat('l, d F Y H:i') }}</small>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
                            {{ auth()->user()->name }} <span class="badge text-bg-dark text-uppercase ms-1">{{ auth()->user()->role }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <div class="container-fluid p-4">
                @include('partials.alerts')
                @yield('content')
            </div>

            <footer class="px-4 py-3 text-center text-muted small border-top bg-white">
                Coffee Shop Transaction Management System
            </footer>
        </main>
    </div>

    <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileSidebar">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Coffee Shop</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <div class="nav flex-column gap-1">
                <a class="nav-link text-white" href="{{ route('dashboard') }}">Dashboard</a>
                @if(auth()->user()->isAdmin())
                    <a class="nav-link text-white" href="{{ route('kasir.index') }}">Kasir</a>
                    <a class="nav-link text-white" href="{{ route('member.index') }}">Member</a>
                    <a class="nav-link text-white" href="{{ route('menu.index') }}">Menu</a>
                @endif
                <a class="nav-link text-white" href="{{ route('transaksi.create') }}">Transaksi Baru</a>
                <a class="nav-link text-white" href="{{ route('riwayat-transaksi.index') }}">Riwayat Transaksi</a>
                @if(auth()->user()->isAdmin())
                    <a class="nav-link text-white" href="{{ route('reports.daily') }}">Laporan</a>
                    <a class="nav-link text-white" href="{{ route('users.index') }}">User</a>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
