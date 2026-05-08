<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - DBO</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- BoxIcons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        :root {
            --bg-color: #f8fafc;
            --sidebar-bg: #ffffff;
            --primary-color: #4f46e5;
            --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            --accent-color: #06b6d4;
            --text-color: #1e293b;
            --text-light: #64748b;
            --border-color: rgba(226, 232, 240, 0.6);
            --card-bg: rgba(255, 255, 255, 0.8);
            --card-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --radius-lg: 20px;
            --radius-md: 12px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background: radial-gradient(at top left, #f8fafc, #eff6ff);
            color: var(--text-color);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 280px;
            background-color: var(--sidebar-bg);
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 100;
            transition: var(--transition);
        }

        .sidebar-brand {
            height: 90px;
            padding: 18px 24px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            border-bottom: 1px solid var(--border-color);
            background: #fff;
        }

        .brand-logo {
            width: 170px;
            height: auto;
            object-fit: contain;
            transition: var(--transition);
        }

        .sidebar-menu {
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex-grow: 1;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 18px;
            color: var(--text-light);
            text-decoration: none;
            font-weight: 500;
            border-radius: var(--radius-md);
            transition: var(--transition);
            position: relative;
        }

        .menu-item i {
            font-size: 20px;
        }

        .menu-item:hover {
            background-color: #f1f5f9;
            color: var(--primary-color);
            transform: translateX(4px);
        }

        .menu-item.active {
            background: var(--primary-gradient);
            color: #fff;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
        }

        .menu-item.active i {
            color: #fff;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 32px;
            max-width: calc(100vw - 280px);
        }

        /* Header Styling */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            background: var(--card-bg);
            padding: 16px 28px;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-color);
            box-shadow: var(--card-shadow);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .header-title h1 {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-color);
            letter-spacing: -0.02em;
        }

        .header-title p {
            font-size: 13px;
            color: var(--text-light);
            margin-top: 2px;
        }

        .header-profile {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .header-icon {
            font-size: 22px;
            color: var(--text-light);
            cursor: pointer;
            transition: var(--transition);
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .header-icon:hover {
            background-color: #f1f5f9;
            color: var(--primary-color);
        }

        .profile-trigger {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 6px;
            border-radius: 30px;
            transition: var(--transition);
            cursor: pointer;
        }

        .profile-trigger:hover {
            background-color: #f1f5f9;
        }

        .profile-img {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--primary-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 16px;
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);
        }

        /* Card System */
        .glass-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            padding: 28px;
            border: 1px solid var(--border-color);
            box-shadow: var(--card-shadow);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            transition: var(--transition);
        }

        .glass-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        }

        /* Table Styling */
        .custom-table-container {
            width: 100%;
            overflow-x: auto;
            border-radius: var(--radius-md);
        }

        .custom-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-top: 10px;
        }

        .custom-table th {
            text-align: left;
            padding: 16px 20px;
            color: var(--text-light);
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            background: #f8fafc;
        }

        .custom-table th:first-child { border-top-left-radius: 12px; }
        .custom-table th:last-child { border-top-right-radius: 12px; }

        .custom-table td {
            padding: 18px 20px;
            border-bottom: 1px solid var(--border-color);
            font-size: 14px;
            color: var(--text-color);
            vertical-align: middle;
            background: rgba(255, 255, 255, 0.5);
        }

        .custom-table tr:last-child td {
            border-bottom: none;
        }

        .custom-table tr:hover td {
            background-color: #f8fafc;
        }

        /* Badges */
        .badge {
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        
        .badge-primary { background: #e0e7ff; color: #4338ca; }
        .badge-success { background: #dcfce7; color: #15803d; }
        .badge-warning { background: #fef3c7; color: #b45309; }
        .badge-danger { background: #fee2e2; color: #b91c1c; }

        /* Buttons */
        .btn {
            padding: 10px 20px;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary {
            background: var(--primary-gradient);
            color: white;
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);
        }

        .btn-primary:hover {
            opacity: 0.9;
            transform: scale(1.02);
        }

        /* Mobile Adjustments */
        @media (max-width: 1024px) {
            .sidebar { width: 80px; }
            .sidebar-brand { justify-content: center; padding: 18px 10px; }
            .brand-logo { width: 40px; overflow: hidden; }
            .menu-item span { display: none; }
            .menu-item i { font-size: 24px; margin: 0; }
            .main-content { margin-left: 80px; max-width: calc(100vw - 80px); }
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); width: 280px; }
            .sidebar.active { transform: translateX(0); }
            .sidebar-brand { justify-content: flex-start; padding: 18px 24px; }
            .brand-logo { width: 170px; }
            .menu-item span { display: block; }
            .main-content { margin-left: 0; max-width: 100vw; padding: 20px; }
            .header-title p { display: none; }
            .mobile-toggle { display: flex !important; }
        }

        .mobile-toggle {
            display: none;
            font-size: 26px;
            cursor: pointer;
            color: var(--text-color);
            margin-right: 15px;
            width: 40px;
            height: 40px;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: #f1f5f9;
        }

        /* Custom Pagination */
        .pagination {
            display: flex;
            list-style: none;
            gap: 6px;
            justify-content: center;
            align-items: center;
            padding: 20px 0;
        }

        .page-item .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            height: 40px;
            padding: 0 16px;
            border-radius: 12px;
            background: #fff;
            border: 1px solid var(--border-color);
            color: var(--text-light);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: var(--transition);
        }

        /* Specific style for Prev/Next to make them look like proper buttons */
        .page-item:first-child .page-link,
        .page-item:last-child .page-link {
            min-width: 100px;
            background: #f8fafc;
        }

        .page-item.active .page-link {
            background: var(--primary-gradient);
            color: #fff;
            border-color: transparent;
            box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.3);
        }

        .page-item.disabled .page-link {
            opacity: 0.4;
            cursor: not-allowed;
            background: #f8fafc;
        }

        .page-item:not(.active):not(.disabled) .page-link:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
            transform: translateY(-2px);
            background: #f8fafc;
        }

        /* Hide the 'Showing X to Y' text if needed, or style it */
        .pagination-info {
            text-align: center;
            font-size: 13px;
            color: var(--text-light);
            margin-top: -10px;
            margin-bottom: 20px;
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
    <img src="{{ asset('assets/abhhyamLogo.png') }}" alt="Logo" class="brand-logo">
   </div>
  
        <div class="sidebar-menu">
            @php
                $routePrefix = Auth::guard('web')->check() ? 'employee' : 'admin';
            @endphp
            <a href="{{ route($routePrefix . '.dashboard') }}" class="menu-item {{ request()->routeIs($routePrefix . '.dashboard') ? 'active' : '' }}">
                <i class='bx bx-grid-alt'></i> <span>Dashboard</span>
            </a>
            @if(Auth::guard('admin')->check())
            <a href="{{ route('admin.users') }}" class="menu-item {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                <i class='bx bx-user'></i> <span>Users List</span>
            </a>
            @endif
            <a href="{{ route($routePrefix . '.visitors') }}" class="menu-item {{ request()->routeIs($routePrefix . '.visitors') ? 'active' : '' }}">
                <i class='bx bx-map-pin'></i> <span>Self Visits</span>
            </a>
            <a href="{{ route($routePrefix . '.ssi_list') }}" class="menu-item {{ request()->routeIs($routePrefix . '.ssi_list') ? 'active' : '' }}">
                <i class='bx bx-list-ul'></i> <span>SSI List</span>
            </a>
            {{-- <a href="{{ route($routePrefix . '.profile') }}" class="menu-item {{ request()->routeIs($routePrefix . '.profile') ? 'active' : '' }}">
                <i class='bx bx-user-circle'></i> <span>My Profile</span>
            </a> --}}
            <a href="{{ route($routePrefix . '.logout') }}" class="menu-item" style="color: #ef4444; margin-top: auto;">
                <i class='bx bx-log-out'></i> <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        @php
            $currentUser = Auth::guard('web')->check() ? Auth::guard('web')->user() : Auth::guard('admin')->user();
        @endphp
        <!-- Header -->
        <header class="header">
            <div class="header-left" style="display: flex; align-items: center;">
                <i class='bx bx-menu mobile-toggle' id="mobileToggle"></i>
                <div class="header-title">
                    <h1>@yield('page-title', 'Dashboard')</h1>
                    <p>Welcome back, {{ $currentUser->name ?? 'User' }}</p>
                </div>
            </div>
            <div class="header-profile">
                <a href="{{ route($routePrefix . '.profile') }}" class="profile-trigger" style="text-decoration:none;">
                    <div class="profile-img">{{ strtoupper(substr($currentUser->name ?? 'U', 0, 1)) }}</div>
                </a>
            </div>
        </header>

        <!-- Dynamic Content -->
        @yield('content')
    </div>

    <script>
        const mobileToggle = document.getElementById('mobileToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        if(mobileToggle && sidebar && sidebarOverlay) {
            mobileToggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
                sidebarOverlay.classList.toggle('active');
            });

            sidebarOverlay.addEventListener('click', () => {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
            });
        }

        // Automatic Search Functionality
        document.addEventListener('DOMContentLoaded', () => {
            const searchInputs = document.querySelectorAll('input[name="search"]');
            
            searchInputs.forEach(input => {
                let timeout = null;
                
                // Submit form automatically while typing
                input.addEventListener('input', () => {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => {
                        input.closest('form').submit();
                    }, 800); // 800ms debounce
                });

                // Focus and cursor position on page load
                if (input.value) {
                    input.focus();
                    const val = input.value;
                    input.value = '';
                    input.value = val; // Put cursor at end
                }
            });
        });
    </script>
</body>
</html>
