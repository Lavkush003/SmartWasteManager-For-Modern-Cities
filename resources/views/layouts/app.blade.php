<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Smart Waste Management System - Efficient waste collection, transportation, segregation and disposal for smart cities">
    <title>@yield('title', 'Smart Waste Manager')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
    @stack('styles')
</head>
<body>
    {{-- Navbar --}}
    <nav class="navbar">
        <a href="/" class="navbar-brand">♻️ <span>Smart</span>Waste</a>
        <button class="mobile-toggle" onclick="toggleMobileNav()">☰</button>
        <ul class="nav-links">
            <li><a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a></li>
            @guest
                <li><a href="/login" class="{{ request()->is('login') ? 'active' : '' }}">Login</a></li>
                <li><a href="/register"><button class="btn btn-primary btn-sm">Register</button></a></li>
            @else
                @if(auth()->user()->isAdmin())
                    <li><a href="/admin" class="{{ request()->is('admin*') ? 'active' : '' }}">Dashboard</a></li>
                @elseif(auth()->user()->isCollector())
                    <li><a href="/collector" class="{{ request()->is('collector*') ? 'active' : '' }}">Dashboard</a></li>
                @else
                    <li><a href="/dashboard" class="{{ request()->is('dashboard*') ? 'active' : '' }}">Dashboard</a></li>
                @endif
                <li>
                    <div class="notification-bell" onclick="toggleNotifications()">
                        🔔
                        <span class="notification-count" id="notif-count" style="display:none">0</span>
                        <div class="notification-dropdown" id="notif-dropdown">
                            <div style="padding:0.75rem 1rem;border-bottom:1px solid var(--glass-border);display:flex;justify-content:space-between;align-items:center">
                                <strong>Notifications</strong>
                                <button class="btn btn-sm btn-secondary" onclick="markAllRead()">Mark all read</button>
                            </div>
                            <div id="notif-list"></div>
                        </div>
                    </div>
                </li>
                <li class="nav-user">
                    <div class="nav-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <form action="/logout" method="POST" style="display:inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-secondary">Logout</button>
                    </form>
                </li>
            @endguest
        </ul>
    </nav>

    {{-- Alert Container --}}
    <div id="alert-container" style="position:fixed;top:70px;right:20px;z-index:500;width:380px">
        @if(session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}<button class="alert-close" onclick="this.parentElement.remove()">×</button></div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">❌ {{ session('error') }}<button class="alert-close" onclick="this.parentElement.remove()">×</button></div>
        @endif
        @if($errors->any())
            @foreach($errors->all() as $error)
                <div class="alert alert-danger">❌ {{ $error }}<button class="alert-close" onclick="this.parentElement.remove()">×</button></div>
            @endforeach
        @endif
    </div>

    {{-- Main Content --}}
    @hasSection('sidebar')
        <div class="page-wrapper">
            <aside class="sidebar">
                @yield('sidebar')
            </aside>
            <main class="main-content fade-in">
                @yield('content')
            </main>
        </div>
    @else
        <main class="fade-in">
            @yield('content')
        </main>
    @endif

    {{-- Footer --}}
    @if(!request()->is('login') && !request()->is('register'))
        <footer class="footer">
            <p>© {{ date('Y') }} SmartWaste Management System. Built for Smart Cities. 🌍</p>
        </footer>
    @endif

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
