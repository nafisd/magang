<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Internship System') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,0.1);
            border-radius: 8px;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.07);
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .badge-status {
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 500;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-light">
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar text-white p-4" style="width: 260px;">
            <h4 class="mb-4"><i class="fas fa-briefcase"></i> Internship</h4>
            <nav class="nav flex-column">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-dashboard"></i> Dashboard
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.job-positions.*') ? 'active' : '' }}" href="{{ route('admin.job-positions.index') }}">
                            <i class="fas fa-briefcase"></i> Lowongan
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.applicants.*') ? 'active' : '' }}" href="{{ route('admin.applicants.index') }}">
                            <i class="fas fa-users"></i> Pendaftar
                        </a>
                        <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                            <i class="fas fa-chart-bar"></i> Laporan
                        </a>
                    @else
                        <a class="nav-link {{ request()->routeIs('guest.dashboard') ? 'active' : '' }}" href="{{ route('guest.dashboard') }}">
                            <i class="fas fa-home"></i> Lowongan
                        </a>
                        <a class="nav-link {{ request()->routeIs('guest.apply') ? 'active' : '' }}" href="{{ route('guest.apply') }}">
                            <i class="fas fa-file-alt"></i> Daftar Magang
                        </a>
                        <a class="nav-link {{ request()->routeIs('guest.my-applications') ? 'active' : '' }}" href="{{ route('guest.my-applications') }}">
                            <i class="fas fa-list"></i> Lamaran Saya
                        </a>
                    @endif
                @endauth
            </nav>
            @auth
            <div class="mt-auto pt-4" style="position: absolute; bottom: 20px; width: 220px;">
                <div class="text-white-50 mb-2">
                    <small>{{ auth()->user()->name }}</small><br>
                    <small class="badge bg-light text-dark">{{ ucfirst(auth()->user()->role) }}</small>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </div>
        @endauth
        <!-- Main Content -->
        <div class="flex-grow-1">
            <!-- Header -->
            <div class="bg-white shadow-sm p-3 mb-4">
                <div class="container-fluid">
                    <h5 class="mb-0">@yield('page-title', 'Dashboard')</h5>
                </div>
            </div>

            <!-- Content -->
            <div class="container-fluid p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>