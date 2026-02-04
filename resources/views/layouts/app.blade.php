<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aplikasi Peminjaman Alat')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        :root {
            --primary: #3498db;
            --secondary: #2c3e50;
            --danger: #e74c3c;
            --success: #27ae60;
            --warning: #f39c12;
            --info: #1abc9c;
            --light-bg: #f8f9fa;
            --border-color: #e9ecef;
            --text-muted: #7f8c8d;
            --text-dark: #2c3e50;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: var(--text-dark);
        }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(90deg, #2c3e50 0%, #34495e 100%);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            border-bottom: 3px solid var(--primary);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        .navbar-brand i {
            font-size: 2rem;
            color: var(--primary);
        }

        /* SIDEBAR */
        .sidebar {
            background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
            min-height: 100vh;
            color: white;
            padding: 20px 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
        }

        .sidebar-profile {
            padding: 20px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .sidebar-profile-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--info));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin-bottom: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .sidebar-profile-name {
            font-weight: 600;
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-profile-role {
            font-size: 0.8rem;
            color: #bdc3c7;
        }

        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 12px 20px;
            margin: 5px 10px;
            border-left: 4px solid transparent;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 0 8px 8px 0;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
        }

        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
        }

        .sidebar .nav-link:hover {
            color: white;
            background-color: rgba(52, 152, 219, 0.25);
            border-left-color: var(--primary);
            transform: translateX(5px);
        }

        .sidebar .nav-link.active {
            color: white;
            background: linear-gradient(90deg, rgba(52, 152, 219, 0.3) 0%, rgba(52, 152, 219, 0.1) 100%);
            border-left-color: var(--primary);
            box-shadow: inset 0 0 10px rgba(52, 152, 219, 0.2);
        }

        .sidebar-section {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-section-title {
            font-size: 0.8rem;
            text-transform: uppercase;
            color: #95a5a6;
            padding: 0 20px;
            margin-bottom: 10px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        /* MAIN CONTENT */
        .main-content {
            padding: 30px;
            min-height: 100vh;
            background: transparent;
        }

        .page-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--border-color);
        }

        .page-header h1 {
            font-weight: 700;
            color: var(--text-dark);
            font-size: 2rem;
            margin: 0;
        }

        /* CARD */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
            transition: all 0.3s ease;
            background: white;
            overflow: hidden;
        }

        .card:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            transform: translateY(-4px);
        }

        .card-header {
            background: linear-gradient(90deg, #f8f9fa 0%, #e9ecef 100%);
            border-bottom: 2px solid var(--border-color);
            padding: 20px;
            font-weight: 600;
            color: var(--text-dark);
            border-radius: 12px 12px 0 0;
        }

        .card-body {
            padding: 25px;
        }

        /* STAT CARD */
        .stat-card {
            border: none;
            border-radius: 12px;
            padding: 25px;
            background: white;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--info));
        }

        .stat-card.danger::before {
            background: linear-gradient(90deg, var(--danger), #ff6b6b);
        }

        .stat-card.success::before {
            background: linear-gradient(90deg, var(--success), #2ecc71);
        }

        .stat-card.warning::before {
            background: linear-gradient(90deg, var(--warning), #f1c40f);
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        .stat-card-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--primary), var(--info));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .stat-card.danger .stat-card-icon {
            background: linear-gradient(135deg, var(--danger), #ff6b6b);
        }

        .stat-card.success .stat-card-icon {
            background: linear-gradient(135deg, var(--success), #2ecc71);
        }

        .stat-card.warning .stat-card-icon {
            background: linear-gradient(135deg, var(--warning), #f1c40f);
        }

        .stat-value {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 0.95rem;
            font-weight: 500;
        }

        /* BUTTONS */
        .btn {
            border-radius: 8px;
            font-weight: 600;
            padding: 10px 20px;
            transition: all 0.3s ease;
            border: none;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--info));
            color: white;
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(52, 152, 219, 0.4);
            color: white;
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .btn-secondary {
            background: var(--text-muted);
            color: white;
            box-shadow: 0 4px 12px rgba(127, 140, 141, 0.2);
        }

        .btn-secondary:hover {
            background: #6c757d;
            color: white;
            transform: translateY(-2px);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success), #2ecc71);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            color: white;
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger), #ff6b6b);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            color: white;
        }

        .btn-outline-primary {
            color: var(--primary);
            border: 2px solid var(--primary);
            background: transparent;
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.75rem;
        }

        /* ALERT */
        .alert {
            border: none;
            border-radius: 10px;
            border-left: 4px solid;
            padding: 15px 20px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-left-color: var(--success);
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border-left-color: var(--danger);
        }

        .alert-warning {
            background-color: #fff3cd;
            color: #856404;
            border-left-color: var(--warning);
        }

        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border-left-color: var(--info);
        }

        .btn-close {
            filter: invert(0.8);
        }

        /* TABLE */
        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background-color: var(--light-bg);
            border-bottom: 2px solid var(--border-color);
            font-weight: 600;
            color: var(--text-dark);
            padding: 15px;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-color);
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa;
            transform: scale(1.01);
        }

        /* BADGE */
        .badge {
            border-radius: 20px;
            padding: 6px 12px;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-primary {
            background: linear-gradient(135deg, var(--primary), var(--info));
            color: white;
        }

        .badge-success {
            background: linear-gradient(135deg, var(--success), #2ecc71);
            color: white;
        }

        .badge-danger {
            background: linear-gradient(135deg, var(--danger), #ff6b6b);
            color: white;
        }

        .badge-warning {
            background: linear-gradient(135deg, var(--warning), #f1c40f);
            color: #333;
        }

        .badge-info {
            background: linear-gradient(135deg, var(--info), #00c9a7);
            color: white;
        }

        .badge-light {
            background-color: var(--light-bg);
            color: var(--text-dark);
            border: 1px solid var(--border-color);
        }

        /* FORM */
        .form-control, .form-select {
            border-radius: 8px;
            border: 2px solid var(--border-color);
            padding: 10px 15px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 8px;
        }

        .invalid-feedback {
            display: block;
            font-weight: 500;
            color: var(--danger);
            margin-top: 5px;
        }

        /* FOOTER */
        .footer {
            background: linear-gradient(90deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 30px 20px;
            margin-top: 50px;
            text-align: center;
            border-top: 3px solid var(--primary);
        }

        .footer p {
            margin: 0;
            font-weight: 500;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                position: sticky;
                top: 0;
                z-index: 1000;
            }

            .main-content {
                padding: 20px;
            }

            .page-header h1 {
                font-size: 1.5rem;
            }

            .stat-value {
                font-size: 1.8rem;
            }

            .navbar-brand {
                font-size: 1.2rem;
            }

            .sidebar .nav-link {
                padding: 10px 15px;
                font-size: 0.9rem;
            }
        }

        /* ANIMATIONS */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card, .stat-card {
            animation: fadeInUp 0.5s ease-out;
        }

        /* TAB STYLING */
        .nav-tabs {
            border: none !important;
            gap: 10px;
        }

        .nav-tabs .nav-link {
            border: none !important;
            background-color: var(--light-bg);
            color: var(--text-dark);
            border-radius: 8px 8px 0 0;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 12px 20px;
        }

        .nav-tabs .nav-link:hover {
            background-color: #e9ecef;
            color: var(--primary);
        }

        .nav-tabs .nav-link.active {
            background: linear-gradient(135deg, var(--primary), var(--info));
            color: white;
            border-bottom: none;
        }

        /* MODAL */
        .modal-content {
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            background: linear-gradient(90deg, #f8f9fa 0%, #e9ecef 100%);
            border-bottom: 2px solid var(--border-color);
            border-radius: 12px 12px 0 0;
        }

        /* SCROLLBAR */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--light-bg);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--text-muted);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }

        /* UTILITIES */
        .shadow-sm {
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08) !important;
        }

        .shadow {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12) !important;
        }

        .text-muted {
            color: var(--text-muted) !important;
        }

        .text-primary {
            color: var(--primary) !important;
        }

        /* LOGOUT BUTTON STYLES */
        .logout-btn {
            margin-top: auto;
            padding-top: 20px;
            border-top: 2px solid rgba(255, 255, 255, 0.1);
            margin-left: 0;
            margin-right: 0;
        }

        .logout-form {
            width: 100%;
        }

        .logout-form button {
            width: 100%;
            background: linear-gradient(135deg, var(--danger), #ff6b6b);
            color: white;
            border: none;
            padding: 12px 20px;
            margin: 10px 0;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
        }

        .logout-form button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(231, 76, 60, 0.4);
            color: white;
            background: linear-gradient(135deg, #c0392b, #e55039);
        }

        .logout-form button:active {
            transform: translateY(0);
        }

        .sidebar-content {
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        .sidebar-nav-wrapper {
            flex: 1;
            overflow-y: auto;
        }

        /* Profile Info Card in Sidebar */
        .sidebar-profile {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
        }
    </style>
    @stack('styles')
</head>
<body>
    @if(auth()->check())
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-toolbox"></i>
                <span>Peminjaman Alat</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item me-2">
                            <a class="nav-link" href="{{ route('activity-logs.index') }}" title="Log Aktivitas">
                                <i class="fas fa-history"></i> <span class="d-lg-none">Log Aktivitas</span>
                            </a>
                        </li>
                    @endif
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="fas fa-cog"></i> Profil</a></li>
                            @if(auth()->user()->isAdmin())
                                <li><a class="dropdown-item" href="{{ route('activity-logs.index') }}"><i class="fas fa-history"></i> Log Aktivitas</a></li>
                                <li><a class="dropdown-item" href="{{ route('activity-logs.login') }}"><i class="fas fa-sign-in-alt"></i> Login Masuk</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt"></i> Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-2 sidebar">
                <div class="sidebar-content">
                    <div class="sidebar-nav-wrapper">
                        <div class="sidebar-profile">
                            <div class="sidebar-profile-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <p class="sidebar-profile-name">{{ auth()->user()->name }}</p>
                            <span class="sidebar-profile-role">{{ ucfirst(auth()->user()->role) }}</span>
                        </div>

                        <nav class="nav flex-column">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="fas fa-home"></i> <span>Dashboard</span>
                            </a>

                            @if(auth()->user()->isAdmin())
                            <div class="sidebar-section">
                                <div class="sidebar-section-title">Administration</div>
                                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                                    <i class="fas fa-users"></i> <span>Kelola User</span>
                                </a>
                                <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                                    <i class="fas fa-tags"></i> <span>Kategori</span>
                                </a>
                                <a class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}" href="{{ route('items.index') }}">
                                    <i class="fas fa-toolbox"></i> <span>Kelola Alat</span>
                                </a>
                                <a class="nav-link {{ request()->routeIs('report.*') ? 'active' : '' }}" href="{{ route('report.index') }}">
                                    <i class="fas fa-chart-bar"></i> <span>Laporan Rekap</span>
                                </a>
                                <a class="nav-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}" href="{{ route('activity-logs.index') }}">
                                    <i class="fas fa-history"></i> <span>Log Aktivitas</span>
                                </a>
                            </div>
                            <div class="sidebar-section">
                                <div class="sidebar-section-title">Management</div>
                                <a class="nav-link {{ request()->routeIs('borrowings.*') ? 'active' : '' }}" href="{{ route('borrowings.index') }}">
                                    <i class="fas fa-exchange-alt"></i> <span>Peminjaman</span>
                                </a>
                                <a class="nav-link {{ request()->routeIs('fines.*') ? 'active' : '' }}" href="{{ route('fines.report') }}">
                                    <i class="fas fa-file-invoice-dollar"></i> <span>Laporan Denda</span>
                                </a>
                            </div>
                        @elseif(auth()->user()->isOfficer())
                            <div class="sidebar-section">
                                <div class="sidebar-section-title">Officer Tasks</div>
                                <a class="nav-link {{ request()->routeIs('items.*') ? 'active' : '' }}" href="{{ route('items.index') }}">
                                    <i class="fas fa-toolbox"></i> <span>Kelola Alat</span>
                                </a>
                                <a class="nav-link {{ request()->routeIs('borrowings.*') ? 'active' : '' }}" href="{{ route('borrowings.index') }}">
                                    <i class="fas fa-exchange-alt"></i> <span>Peminjaman</span>
                                </a>
                                <a class="nav-link {{ request()->routeIs('fines.*') ? 'active' : '' }}" href="{{ route('fines.index') }}">
                                    <i class="fas fa-file-invoice-dollar"></i> <span>Denda</span>
                                </a>
                            </div>
                        @else
                            <div class="sidebar-section">
                                <div class="sidebar-section-title">My Activities</div>
                                <a class="nav-link {{ request()->routeIs('borrowings.*') ? 'active' : '' }}" href="{{ route('borrowings.index') }}">
                                    <i class="fas fa-exchange-alt"></i> <span>Peminjaman Saya</span>
                                </a>
                                <a class="nav-link {{ request()->routeIs('fines.*') ? 'active' : '' }}" href="{{ route('fines.index') }}">
                                    <i class="fas fa-file-invoice-dollar"></i> <span>Denda Saya</span>
                                </a>
                            </div>
                        @endif
                        </nav>
                    </div>

                    <!-- Logout Section -->
                    <div class="logout-btn">
                        <a href="{{ route('profile.edit') }}" class="nav-link mb-2" style="border-left: 4px solid transparent; margin-left: 10px; margin-right: 10px; border-radius: 0 8px 8px 0;">
                            <i class="fas fa-cog"></i> <span>Pengaturan Profil</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="logout-form">
                            @csrf
                            <button type="submit">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-10 main-content">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <strong>Terjadi Kesalahan!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i> {{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="page-header">
                    @if(isset($title))
                        <h1><i class="fas fa-circle me-3" style="color: var(--primary); font-size: 0.5rem;"></i>{{ $title }}</h1>
                    @endif
                </div>

                @yield('content')
            </div>
        </div>
    </div>

    <footer class="footer mt-5">
        <p>&copy; 2026 <strong>Aplikasi Peminjaman Alat</strong> | Sistem Manajemen Peminjaman Modern</p>
    </footer>
    @else
    <div class="container">
        @yield('content')
    </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
