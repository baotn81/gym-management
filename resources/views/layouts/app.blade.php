<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Quản lý Phòng Gym')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #111827 0%, #1f2937 100%);
            color: #e5e7eb;
        }
        .sidebar .brand {
            padding: 1.25rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .sidebar .nav-link {
            color: #cbd5e1;
            border-radius: 0.5rem;
            margin: 0.2rem 0.75rem;
            padding: 0.65rem 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }
        .sidebar .nav-link.active {
            background-color: #2563eb;
            color: #ffffff;
            font-weight: 600;
        }
        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e5e7eb;
        }
        .stat-card {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
        }
        .table th {
            white-space: nowrap;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            .sidebar {
                display: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-3 col-lg-2 px-0 sidebar d-none d-md-flex flex-column justify-content-between no-print">
            <div>
                <div class="brand d-flex align-items-center gap-2">
                    <span class="bg-primary text-white rounded-3 p-2 d-inline-flex">
                        <i class="bi bi-heart-pulse-fill fs-5"></i>
                    </span>
                    <div>
                        <div class="fw-bold text-white lh-sm">GYM MANAGER</div>
                        <small class="text-secondary">Laravel MVC</small>
                    </div>
                </div>

                <nav class="nav flex-column mt-3">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Tổng quan
                    </a>
                    <a class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}" href="{{ route('members.index') }}">
                        <i class="bi bi-people-fill"></i> Hội viên
                    </a>
                    <a class="nav-link {{ request()->routeIs('packages.*') ? 'active' : '' }}" href="{{ route('packages.index') }}">
                        <i class="bi bi-box-seam-fill"></i> Gói tập
                    </a>
                    <a class="nav-link {{ request()->routeIs('trainers.*') ? 'active' : '' }}" href="{{ route('trainers.index') }}">
                        <i class="bi bi-person-badge-fill"></i> Huấn luyện viên
                    </a>
                    <a class="nav-link {{ request()->routeIs('registrations.*') ? 'active' : '' }}" href="{{ route('registrations.index') }}">
                        <i class="bi bi-clipboard2-check-fill"></i> Đăng ký tập
                    </a>
                    <a class="nav-link {{ request()->routeIs('payments.*') ? 'active' : '' }}" href="{{ route('payments.index') }}">
                        <i class="bi bi-cash-coin"></i> Thanh toán
                    </a>
                </nav>
            </div>

            @auth
                <div class="p-3 border-top border-secondary border-opacity-25">
                    <div class="small text-secondary mb-1">Đăng nhập với</div>
                    <div class="fw-semibold text-white text-truncate">{{ auth()->user()->name }}</div>
                    <div class="mb-3">
                        <span class="badge {{ auth()->user()->isAdmin() ? 'bg-danger' : 'bg-info text-dark' }}">
                            {{ auth()->user()->role_label }}
                        </span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm w-100">
                            <i class="bi bi-box-arrow-right me-1"></i> Đăng xuất
                        </button>
                    </form>
                </div>
            @endauth
        </aside>

        <div class="col-md-9 col-lg-10 px-0 d-flex flex-column min-vh-100">
            <header class="topbar px-3 px-md-4 py-2 d-flex justify-content-between align-items-center no-print">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-secondary btn-sm d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                        <i class="bi bi-list"></i>
                    </button>
                    <h1 class="h5 mb-0 fw-semibold">@yield('page-title', 'Hệ thống quản lý phòng Gym')</h1>
                </div>

                @auth
                    <div class="d-flex align-items-center gap-3">
                        <span class="d-none d-sm-inline text-muted small">
                            <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
                            <span class="badge {{ auth()->user()->isAdmin() ? 'bg-danger' : 'bg-info text-dark' }} ms-1">
                                {{ auth()->user()->isAdmin() ? 'Admin' : 'Nhân viên' }}
                            </span>
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="d-md-none">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">Đăng xuất</button>
                        </form>
                    </div>
                @endauth
            </header>

            <main class="p-3 p-md-4 flex-grow-1">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
                        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-2"></i>Vui lòng kiểm tra lại dữ liệu:</div>
                        <ul class="mb-0 ps-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="text-center text-muted small py-3 border-top bg-white no-print">
                Hệ thống Quản lý Phòng Gym &copy; {{ date('Y') }} - Xây dựng trên Laravel MVC &amp; Bootstrap 5
            </footer>
        </div>
    </div>
</div>

<div class="offcanvas offcanvas-start bg-dark text-white no-print" tabindex="-1" id="mobileSidebar">
    <div class="offcanvas-header border-bottom border-secondary">
        <h5 class="offcanvas-title">GYM MANAGER</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-0">
        <nav class="nav flex-column p-2">
            <a class="nav-link text-white {{ request()->routeIs('dashboard') ? 'bg-primary rounded' : '' }}" href="{{ route('dashboard') }}">Tổng quan</a>
            <a class="nav-link text-white {{ request()->routeIs('members.*') ? 'bg-primary rounded' : '' }}" href="{{ route('members.index') }}">Hội viên</a>
            <a class="nav-link text-white {{ request()->routeIs('packages.*') ? 'bg-primary rounded' : '' }}" href="{{ route('packages.index') }}">Gói tập</a>
            <a class="nav-link text-white {{ request()->routeIs('trainers.*') ? 'bg-primary rounded' : '' }}" href="{{ route('trainers.index') }}">Huấn luyện viên</a>
            <a class="nav-link text-white {{ request()->routeIs('registrations.*') ? 'bg-primary rounded' : '' }}" href="{{ route('registrations.index') }}">Đăng ký tập</a>
            <a class="nav-link text-white {{ request()->routeIs('payments.*') ? 'bg-primary rounded' : '' }}" href="{{ route('payments.index') }}">Thanh toán</a>
        </nav>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
