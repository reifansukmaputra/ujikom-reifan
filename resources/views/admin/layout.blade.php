<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Admin Panel') - Galeri Sekolah</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        :root {
            --primary-color: #715A5A;
            --secondary-color: #5d4a4a;
            --accent-color: #8b7070;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --info-color: #06b6d4;
            
            /* Neutral Colors */
            --white: #ffffff;
            --gray-50: #fafafa;
            --gray-100: #f5f5f5;
            --gray-200: #e5e5e5;
            --gray-300: #d4d4d4;
            --gray-400: #a3a3a3;
            --gray-500: #737373;
            --gray-600: #525252;
            --gray-700: #404040;
            --gray-800: #262626;
            --gray-900: #171717;
            
            /* Spacing */
            --sidebar-width: 280px;
            --header-height: 80px;
            --border-radius: 12px;
            --border-radius-lg: 16px;
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 16px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 8px 24px rgba(0, 0, 0, 0.12);
        }

        body {
            background: #f8fafc;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.65;
            color: var(--gray-800);
            overflow-x: hidden;
            font-size: 16px;
            font-weight: 400;
            letter-spacing: -0.005em;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Typography */
        h1, h2, h3, h4, h5, h6 {
            color: var(--gray-900);
            font-family: 'Poppins', sans-serif;
            letter-spacing: -0.015em;
            margin: 0 0 0.5rem 0;
        }
        h1 { font-weight: 800; font-size: 2rem; line-height: 1.2; }
        h2 { font-weight: 700; font-size: 1.5rem; line-height: 1.3; }
        h3 { font-weight: 600; font-size: 1.25rem; line-height: 1.35; }
        h4 { font-weight: 600; font-size: 1.1rem; }
        h5 { font-weight: 600; font-size: 1rem; }
        h6 { font-weight: 600; font-size: 0.95rem; }

        p { margin-bottom: 0.75rem; color: var(--gray-700); }
        .lead { font-size: 1.05rem; color: var(--gray-700); }
        small, .small { font-size: 0.85rem; color: var(--gray-500); }
        .muted { color: var(--gray-500) !important; }

        label, .form-label { letter-spacing: 0; }
        .table td, .table th { line-height: 1.4; }
        .nav-link { font-weight: 600; }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            border-right: none;
            z-index: 1000;
            overflow-y: auto;
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.12);
        }

        .sidebar-header {
            padding: 2rem 1.5rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .brand {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #ffffff;
            font-weight: 700;
            font-size: 1.25rem;
            font-family: 'Poppins', sans-serif;
            line-height: 1.2;
            letter-spacing: -0.02em;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            border-radius: var(--border-radius);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 0.75rem;
            color: var(--white);
            font-size: 1.25rem;
            box-shadow: 0 4px 12px rgba(113, 90, 90, 0.4);
        }

        .brand:hover {
            color: var(--accent-color);
            transform: scale(1.02);
        }

        /* Navigation */
        .nav-menu {
            padding: 1rem 0;
        }

        .nav-section {
            margin-bottom: 2rem;
        }

        .nav-section-title {
            font-size: 0.75rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0 1.5rem 0.5rem;
        }

        .nav-item {
            margin: 0.25rem 1rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.875rem 1rem;
            color: #94a3b8;
            text-decoration: none;
            border-radius: var(--border-radius);
            font-weight: 500;
            position: relative;
            overflow: hidden;
            line-height: 1.4;
            font-size: 0.95rem;
            letter-spacing: -0.01em;
        }

        .nav-link i {
            width: 20px;
            margin-right: 0.75rem;
            font-size: 1.1rem;
            opacity: 0.7;
        }

        .nav-link:hover {
            color: #ffffff;
            background: rgba(113, 90, 90, 0.15);
            transform: translateX(4px);
        }

        .nav-link:hover i {
            opacity: 1;
        }

        .nav-link.active {
            color: #ffffff;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(113, 90, 90, 0.3);
        }

        .nav-link.active i {
            opacity: 1;
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 20px;
            background: var(--primary-color);
            border-radius: 0 2px 2px 0;
        }

        /* Main Content */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .main-header {
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            padding: 0 2rem;
            height: var(--header-height);
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }

        .header-left h1 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--gray-900);
            margin: 0;
            font-family: 'Poppins', sans-serif;
        }

        .breadcrumb {
            background: none;
            padding: 0;
            margin: 0.5rem 0 0;
            font-size: 0.875rem;
        }

        .breadcrumb-item {
            color: var(--gray-500);
        }

        .breadcrumb-item.active {
            color: var(--primary-color);
        }

        .breadcrumb-item + .breadcrumb-item::before {
            content: '/';
            color: var(--gray-400);
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .action-btn {
            width: 40px;
            height: 40px;
            border: 1px solid var(--gray-200);
            border-radius: var(--border-radius);
            background: var(--white);
            color: var(--gray-600);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1rem;
        }

        .action-btn:hover {
            color: var(--primary-color);
            border-color: var(--primary-color);
            background: rgba(113, 90, 90, 0.05);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 1rem;
            border: 1px solid var(--gray-200);
            border-radius: var(--border-radius);
            background: var(--white);
            cursor: pointer;
            position: relative;
        }

        .user-menu:hover {
            border-color: var(--primary-color);
            background: rgba(113, 90, 90, 0.05);
        }

        .user-dropdown {
            position: absolute;
            top: calc(100% + 0.5rem);
            right: 0;
            background: white;
            border: 1px solid var(--gray-200);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            min-width: 220px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .user-menu:hover .user-dropdown,
        .user-dropdown:hover {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .user-dropdown-header {
            padding: 1rem;
            border-bottom: 1px solid var(--gray-200);
            background: var(--gray-50);
        }

        .user-dropdown-header .user-name {
            font-weight: 600;
            color: var(--gray-900);
            font-size: 0.95rem;
        }

        .user-dropdown-header .user-email {
            font-size: 0.8rem;
            color: var(--gray-500);
            margin-top: 0.25rem;
        }

        .user-dropdown-menu {
            padding: 0.5rem 0;
        }

        .user-dropdown-item {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: var(--gray-700);
            text-decoration: none;
            transition: all 0.2s ease;
            font-size: 0.9rem;
        }

        .user-dropdown-item:hover {
            background: var(--gray-50);
            color: var(--primary-color);
        }

        .user-dropdown-item i {
            width: 20px;
            margin-right: 0.75rem;
            font-size: 1rem;
        }

        .user-dropdown-divider {
            height: 1px;
            background: var(--gray-200);
            margin: 0.5rem 0;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 600;
            font-size: 0.875rem;
        }

        .user-info {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--gray-900);
        }

        .user-role {
            font-size: 0.75rem;
            color: var(--gray-500);
        }

        /* Main Content Area */
        .main-content {
            padding: 2rem;
        }

        /* Cards */
        .card {
            background: var(--white);
            border: none;
            border-radius: var(--border-radius-lg);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }

        .card-header {
            background: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
            padding: 1.5rem;
        }

        .card-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--gray-900);
            margin: 0;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Buttons */
        .btn {
            border-radius: var(--border-radius);
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-decoration: none;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s ease;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background: #5d4a4a;
            color: #ffffff !important;
            font-weight: 600;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        .btn-primary:hover {
            background: #4a3939;
            color: #ffffff !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(93, 74, 74, 0.5);
        }

        .btn-outline-primary {
            border: 2px solid #5d4a4a;
            color: #5d4a4a !important;
            background: transparent;
            font-weight: 600;
        }

        .btn-outline-primary:hover {
            background: #5d4a4a;
            color: #ffffff !important;
            transform: translateY(-2px);
        }

        .btn-success {
            background: var(--success-color);
            color: var(--white);
        }

        .btn-success:hover {
            background: #059669;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-danger {
            background: var(--danger-color);
            color: var(--white);
        }

        .btn-danger:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }

        .btn-lg {
            padding: 1rem 2rem;
            font-size: 1.1rem;
        }

        /* Forms */
        .form-label {
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }

        .form-control {
            background: var(--white);
            border: 1px solid var(--gray-300);
            border-radius: var(--border-radius);
            padding: 0.7rem 0.9rem;
            font-size: 0.95rem;
            color: var(--gray-900);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(113, 90, 90, 0.1);
        }

        .form-control::placeholder {
            color: var(--gray-400);
        }

        /* Tables */
        .table-container {
            background: var(--white);
            border-radius: var(--border-radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .table {
            margin: 0;
        }

        .table th {
            background: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
            color: var(--gray-700);
            font-weight: 600;
            font-size: 0.875rem;
            padding: 1rem;
        }

        .table td {
            padding: 1rem;
            border-bottom: 1px solid var(--gray-100);
            color: var(--gray-900);
            font-size: 0.875rem;
        }

        .table tbody tr:hover {
            background: var(--gray-50);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--white);
            border-radius: var(--border-radius-lg);
            padding: 1.5rem;
            border: 1px solid var(--gray-200);
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary-color);
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--border-radius);
            background: rgba(113, 90, 90, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 0.25rem;
            font-family: 'Poppins', sans-serif;
        }

        .stat-label {
            color: var(--gray-600);
            font-size: 0.875rem;
            font-weight: 500;
        }

        /* Alerts */
        .alert {
            border-radius: var(--border-radius);
            border: none;
            padding: 1rem 1.25rem;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
            border-left: 4px solid var(--success-color);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-color);
            border-left: 4px solid var(--danger-color);
        }

        .alert-warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-color);
            border-left: 4px solid var(--warning-color);
        }

        .alert-info {
            background: rgba(6, 182, 212, 0.1);
            color: var(--info-color);
            border-left: 4px solid var(--info-color);
        }

        /* Loading States */
        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid var(--gray-200);
            border-radius: 50%;
            border-top-color: var(--primary-color);
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
            }

            .main-header {
                padding: 0 1rem;
            }
            
            .main-content {
                padding: 1rem;
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .header-right {
                gap: 0.5rem;
            }
            
            .user-info {
                display: none;
            }
        }

        /* Enhanced text contrast and accessibility */
        .text-primary {
            color: var(--primary-color) !important;
        }

        .text-secondary {
            color: var(--secondary-color) !important;
        }

        .text-success {
            color: var(--success-color) !important;
        }

        .text-danger {
            color: var(--danger-color) !important;
        }

        .text-warning {
            color: var(--warning-color) !important;
        }

        .text-info {
            color: var(--info-color) !important;
        }

        .text-muted {
            color: var(--gray-500) !important;
        }

        .text-dark {
            color: var(--gray-900) !important;
        }

        .text-light {
            color: var(--gray-100) !important;
        }

        /* Enhanced badge contrast */
        .badge {
            font-weight: 600;
            text-shadow: none;
            padding: 0.5rem 0.75rem;
            font-size: 0.8rem;
            border-radius: 20px;
        }

        .badge.bg-primary {
            background-color: #3498db !important;
            color: white !important;
        }

        .badge.bg-secondary {
            background-color: #95a5a6 !important;
            color: white !important;
        }

        .badge.bg-success {
            background-color: #27ae60 !important;
            color: white !important;
        }

        .badge.bg-danger {
            background-color: #e74c3c !important;
            color: white !important;
        }

        .badge.bg-warning {
            background-color: #f39c12 !important;
            color: white !important;
        }

        .badge.bg-info {
            background-color: #3498db !important;
            color: white !important;
        }

        .badge.bg-dark {
            background-color: #2c3e50 !important;
            color: white !important;
        }

        .badge.bg-light {
            background-color: #ecf0f1 !important;
            color: #2c3e50 !important;
        }

        /* Enhanced table contrast */
        .table th {
            background-color: #2c3e50 !important;
            color: white !important;
            border-bottom: 1px solid #34495e !important;
            font-weight: 600;
            padding: 1rem;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table td {
            color: #2c3e50 !important;
            border-bottom: 1px solid #ecf0f1 !important;
            padding: 1rem;
            font-weight: 500;
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background-color: #f8f9fa !important;
        }

        /* Enhanced form contrast */
        .form-label {
            color: var(--gray-700) !important;
            font-weight: 600;
        }

        .form-control {
            color: var(--gray-900) !important;
            background-color: var(--white) !important;
            border-color: var(--gray-300) !important;
        }

        .form-control:focus {
            border-color: var(--primary-color) !important;
            box-shadow: 0 0 0 3px rgba(113, 90, 90, 0.1) !important;
        }

        .form-control::placeholder {
            color: var(--gray-400) !important;
        }

        /* Dark mode support */
        @media (prefers-color-scheme: dark) {
            :root {
                --white: #1f1f1f;
                --gray-50: #2a2a2a;
                --gray-100: #333333;
                --gray-200: #404040;
                --gray-300: #525252;
                --gray-400: #737373;
                --gray-500: #a3a3a3;
                --gray-600: #d4d4d4;
                --gray-700: #e5e5e5;
                --gray-800: #f5f5f5;
                --gray-900: #fafafa;
            }
        }

        /* Animations */
        .fade-in {
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .slide-in {
            animation: slideIn 0.4s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
    </style>
    
    @yield('styles')
</head>
<body>
            <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('admin.dashboard') }}" class="brand">
                <div class="brand-icon">
                    <i class="fas fa-camera"></i>
                </div>
                <div>
                    <div>Galeri Sekolah</div>
                    <small style="font-size: 0.75rem; color: var(--gray-500); font-weight: 400;">Admin Panel</small>
                </div>
            </a>
        </div>

        <nav class="nav-menu">
            <div class="nav-section">
                <div class="nav-section-title">Main</div>
                <div class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                </div>
                    </div>
                    
            <div class="nav-section">
                <div class="nav-section-title">Content</div>
                <div class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.gallery*') ? 'active' : '' }}" href="{{ route('admin.gallery.index') }}">
                        <i class="fas fa-images"></i>
                        Galeri Foto
                    </a>
                </div>
                <div class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.news*') ? 'active' : '' }}" href="{{ route('admin.news.index') }}">
                        <i class="fas fa-newspaper"></i>
                        Berita
                    </a>
                </div>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">Management</div>
                <div class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                        <i class="fas fa-users"></i>
                        Pengguna
                    </a>
                </div>
                <div class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}" href="{{ route('admin.settings') }}">
                        <i class="fas fa-cog"></i>
                        Pengaturan
                    </a>
                </div>
            </div>

            <div class="nav-section">
                <div class="nav-section-title">System</div>
                <div class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.analytics') ? 'active' : '' }}" href="{{ route('admin.analytics') }}">
                        <i class="fas fa-chart-bar"></i>
                        Analytics
                    </a>
                </div>
                <div class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-download"></i>
                        Backup
                    </a>
                </div>
                </div>
            </nav>
    </div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <!-- Header -->
        <header class="main-header">
            <div class="header-left">
                <h1>@yield('page-title', 'Dashboard')</h1>
                <nav class="breadcrumb">
                    @yield('breadcrumb')
                </nav>
            </div>
            
            <div class="header-right">
                <div class="header-actions">
                    <div class="action-btn" title="Notifications">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div class="action-btn" title="Messages">
                        <i class="fas fa-envelope"></i>
                        </div>
                    <div class="action-btn" title="Settings">
                        <i class="fas fa-cog"></i>
                    </div>
                </div>

                <div class="user-menu">
                    <div class="user-avatar">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="user-info">
                        <div class="user-name">{{ auth()->user()->name ?? 'Admin' }}</div>
                        <div class="user-role">Administrator</div>
                    </div>
                    <i class="fas fa-chevron-down" style="font-size: 0.75rem; color: var(--gray-400);"></i>
                    
                    <!-- User Dropdown -->
                    <div class="user-dropdown">
                        <div class="user-dropdown-header">
                            <div class="user-name">{{ auth()->user()->name ?? 'Admin' }}</div>
                            <div class="user-email">{{ auth()->user()->email ?? 'admin@example.com' }}</div>
                        </div>
                        <div class="user-dropdown-menu">
                            <a href="{{ route('profile.edit') }}" class="user-dropdown-item">
                                <i class="fas fa-user"></i>
                                <span>Profil Saya</span>
                            </a>
                            <a href="{{ route('admin.settings') }}" class="user-dropdown-item">
                                <i class="fas fa-cog"></i>
                                <span>Pengaturan</span>
                            </a>
                            <div class="user-dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                                @csrf
                                <button type="submit" class="user-dropdown-item" style="width: 100%; border: none; background: none; text-align: left; cursor: pointer;">
                                    <i class="fas fa-sign-out-alt"></i>
                                    <span>Keluar</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                    </div>
        </header>

        <!-- Main Content -->
        <main class="main-content fade-in">
                @yield('content')
            </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Mobile sidebar toggle
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('show');
        }

        // Add mobile toggle button for smaller screens
        if (window.innerWidth <= 1024) {
            const headerLeft = document.querySelector('.header-left');
            const toggleBtn = document.createElement('button');
            toggleBtn.innerHTML = '<i class="fas fa-bars"></i>';
            toggleBtn.className = 'action-btn me-3';
            toggleBtn.onclick = toggleSidebar;
            headerLeft.insertBefore(toggleBtn, headerLeft.firstChild);
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const isClickInsideSidebar = sidebar.contains(event.target);
            const isToggleButton = event.target.closest('.action-btn');
            
            if (!isClickInsideSidebar && !isToggleButton && window.innerWidth <= 1024) {
                sidebar.classList.remove('show');
            }
        });

        // Add loading state to buttons
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.innerHTML = '<span class="spinner me-2"></span>' + submitBtn.textContent;
                    submitBtn.disabled = true;
                }
            });
        });

        // Auto-hide alerts after 5 seconds
        document.querySelectorAll('.alert').forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px)';
                setTimeout(() => alert.remove(), 300);
            }, 5000);
        });

        // Add smooth scroll to page
        document.documentElement.style.scrollBehavior = 'smooth';

        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
    
    @yield('scripts')
</body>
</html>







