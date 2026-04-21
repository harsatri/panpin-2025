<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panpin Shoe Treatment')</title>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #F7F7F7;
            color: #393E46;
        }

        /* Topbar */
        .topbar {
            background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
            color: #F7F7F7;
            padding: 1rem 1.5rem;
            height: 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo-img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            border-radius: 0.5rem;
        }

        .brand-name {
            font-size: 1.25rem;
            font-weight: bold;
            color: #F7F7F7;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-left: auto;
        }

        /* Telegram Button */
        .telegram-button {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1.25rem;
            background: linear-gradient(135deg, #0088cc 0%, #00a0e4 100%);
            color: #ffffff;
            border-radius: 0.5rem;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.875rem;
            box-shadow: 0 4px 12px rgba(0, 136, 204, 0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            white-space: nowrap; 
            flex-shrink: 0;
        }

        .telegram-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 136, 204, 0.4);
        }

        /* Profile Dropdown */
        .profile-dropdown {
            position: relative;
            flex-shrink: 0;
        }

        .profile-trigger {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 1rem;
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0.75rem;
            color: #ffffff;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .profile-trigger:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .user-avatar {
            width: 2.5rem;
            height: 2.5rem;
            background: linear-gradient(135deg, #5DA7DB 0%, #E6E6E6 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            font-weight: bold;
            color: white;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-trigger:hover .user-avatar {
            transform: rotate(360deg);
        }

        .user-details {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .user-name {
            font-size: 0.875rem;
            font-weight: 600;
        }

        .user-role {
            font-size: 0.75rem;
            opacity: 0.8;
        }

        .dropdown-arrow {
            font-size: 0.625rem;
            transition: transform 0.3s ease;
        }

        .profile-trigger.active .dropdown-arrow {
            transform: rotate(180deg);
        }

        /* Profile Menu */
        .profile-menu {
            position: absolute;
            top: calc(100% + 0.75rem);
            right: 0;
            width: 300px;
            background: #ffffff;
            border-radius: 0.75rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1001;
            overflow: hidden;
        }

        .profile-menu.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .profile-menu-header {
            padding: 1.5rem;
            background: linear-gradient(135deg, #5DA7DB 0%, #E6E6E6 100%);
            color: black;
        }

        .profile-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .avatar-large {
            width: 3.5rem;
            height: 3.5rem;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            color: #5DA7DB;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .avatar-large img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-info-text h3 {
            font-size: 1rem;
            margin-bottom: 0.25rem;
        }

        .user-info-text p {
            font-size: 0.75rem;
            opacity: 0.9;
        }

        .badge-role {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.7rem;
            font-weight: 600;
            background: rgba(255, 255, 255, 0.3);
            margin-top: 0.5rem;
        }

        .profile-menu-body {
            padding: 0.5rem;
        }

        .profile-menu-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1rem;
            color: #1f2937;
            text-decoration: none;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
            width: 100%;
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 0.875rem;
            font-weight: 500;
            text-align: left;
        }

        .profile-menu-item:hover {
            background-color: #f3f4f6;
        }

        .profile-menu-item span:first-child {
            font-size: 1.25rem;
        }

        .profile-menu-divider {
            height: 1px;
            background-color: #e5e7eb;
            margin: 0.5rem 0;
        }

        .profile-menu-item.logout-item {
            color: #dc2626;
        }

        .profile-menu-item.logout-item:hover {
            background-color: #fee2e2;
        }

        /* Layout */
        .container {
            display: flex;
            min-height: calc(100vh - 80px);
        }

        .sidebar {
            width: 16rem;
            background-color: #EEEEEE;
            border-right: 1px solid #929AAB;
            padding: 1.5rem 1rem;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .sidebar-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem;
            border-radius: 0.75rem;
            text-decoration: none;
            color: #393E46;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .sidebar-item:hover {
            background-color: #F7F7F7;
            transform: translateX(5px);
        }

        .sidebar-item.active {
            background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);
            color: #F7F7F7;
        }

        .main-content {
            flex: 1;
            padding: 2rem;
            background-color: #F7F7F7;
        }

        .page-header {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
            color: #000000;
        }

        /* Buttons */
        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            border: none;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: #393E46;
            color: #F7F7F7;
        }

        .btn-primary:hover {
            background: #929AAB;
        }

        /* Cards */
        .card {
            background-color: #FFFFFF;
            border: 1px solid #EEEEEE;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            transform: translateY(-5px);
        }

        /* Alerts */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            animation: slideInDown 0.5s ease-out;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .alert-error {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border-left: 4px solid #dc2626;
        }

        .alert-info {
            background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
            color: #1e40af;
            border-left: 4px solid #3b82f6;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .brand-name {
                display: none;
            }

            .telegram-button span {
                display: none;
            }

            .user-details {
                display: none;
            }

            .dropdown-arrow {
                display: none;
            }

            .sidebar {
                display: none;
            }

            .main-content {
                padding: 1rem;
            }

            .profile-menu {
                right: -1rem;
                width: 260px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Top Bar -->
    <div class="topbar">
        <div class="topbar-left">
            <div class="logo">
                <img src="{{ asset('images/logo-panpin.jpg') }}" alt="Logo Panpin" class="logo-img">
            </div>
            <div class="brand-name">PANPIN SHOE TREATMENT</div>
        </div>
        
        <div class="topbar-right">
            <a href="https://t.me/{{ $profil->telegram_bot_username ?? 'panpin_test_bot' }}" 
                target="_blank" 
                class="telegram-button" 
                title="Buka Telegram Bot">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.295-.6.295-.002 0-.003 0-.005 0l.213-3.054 5.56-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.64-.203-.654-.64.135-.954l11.566-4.458c.538-.196 1.006.128.832.941z"/>
                </svg>
                <span>Chat Bot</span>
            </a>
            
            <!-- Profile Dropdown -->
            <div class="profile-dropdown">
                <button class="profile-trigger" onclick="toggleProfileMenu()">
                    <div class="user-avatar">
                        @if(Auth::user()->avatar)
                            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Avatar">
                        @else
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        @endif
                    </div>
                    <div class="user-details">
                        <span class="user-name">{{ Auth::user()->name }}</span>
                        <span class="user-role">{{ Auth::user()->getRoleDisplayName() }}</span>
                    </div>
                    <span class="dropdown-arrow">▼</span>
                </button>
                
                <div class="profile-menu" id="profileMenu">
                    <div class="profile-menu-header">
                        <div class="profile-info">
                            <div class="avatar-large">
                                @if(Auth::user()->avatar)
                                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Avatar">
                                @else
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                @endif
                            </div>
                            <div class="user-info-text">
                                <h3>{{ Auth::user()->name }}</h3>
                                <p>{{ Auth::user()->email }}</p>
                                <span class="badge-role">{{ Auth::user()->getRoleDisplayName() }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="profile-menu-body">
                        <a href="{{ route('profile.edit') }}" class="profile-menu-item">
                            <span>⚙️</span>
                            <span>Pengaturan Akun</span>
                        </a>
                        
                        <div class="profile-menu-divider"></div>
                        
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="profile-menu-item logout-item">
                                <span>🚪</span>
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Sidebar with Role-Based Access Control -->
        <div class="sidebar">
            <nav class="sidebar-nav">
                {{-- Dashboard - Hanya Pemilik & Kasir --}}
                @if(Auth::user()->canAccessDashboard())
                <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span>🏠</span>
                    <span>Dashboard</span>
                </a>
                @endif

                {{-- Transaksi - Semua Role (Pemilik, Kasir, Teknisi) --}}
                @if(Auth::user()->canViewTransactions())
                <a href="{{ route('transactions.index') }}" class="sidebar-item {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                    <span>💵</span>
                    <span>Transaksi</span>
                </a>
                @endif

                {{-- Layanan - Hanya Pemilik & Kasir --}}
                @if(Auth::user()->canManageServices())
                <a href="{{ route('services.index') }}" class="sidebar-item {{ request()->routeIs('services.*') ? 'active' : '' }}">
                    <span>📦</span>
                    <span>Layanan</span>
                </a>
                @endif

                {{-- Laporan - Hanya Pemilik & Kasir --}}
                @if(Auth::user()->canAccessDashboard())
                <a href="{{ route('finances.index') }}" class="sidebar-item {{ request()->routeIs('finances.*') ? 'active' : '' }}">
                    <span>📊</span>
                    <span>Laporan</span>
                </a>
                @endif


                {{-- Kelola Pengguna - Hanya Pemilik --}}
                @if(Auth::user()->canManageUsers())
                <a href="{{ route('users.index') }}" class="sidebar-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <span>👥</span>
                    <span>Kelola Pengguna</span>
                </a>
                @endif

                {{-- Monitoring Dashboard - Hanya Pemilik --}}
                @if(Auth::user()->isPemilik())
                <a href="{{ route('monitoring.index') }}" class="sidebar-item {{ request()->routeIs('monitoring.*') ? 'active' : '' }}">
                    <span>📈</span>
                    <span>Monitoring</span>
                </a>
                @endif
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            @if(session('success'))
                <div class="alert alert-success">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    ❌ {{ session('error') }}
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info">
                    ℹ️ {{ session('info') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script>
        function toggleProfileMenu() {
            const menu = document.getElementById('profileMenu');
            const trigger = document.querySelector('.profile-trigger');
            
            menu.classList.toggle('active');
            trigger.classList.toggle('active');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.querySelector('.profile-dropdown');
            if (dropdown && !dropdown.contains(event.target)) {
                const menu = document.getElementById('profileMenu');
                const trigger = document.querySelector('.profile-trigger');
                menu.classList.remove('active');
                trigger.classList.remove('active');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>