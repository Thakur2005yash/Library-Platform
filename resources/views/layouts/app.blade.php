<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Library System') — LibraryHub</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
<div class="dashboard-layout">

    {{-- ===== SIDEBAR ===== --}}
    <aside class="sidebar" id="sidebar">
        {{-- Brand --}}
        <div class="sidebar-brand">
            <div class="logo-icon">📚</div>
            <div class="brand-text">
                LibraryHub
                <small>Knowledge Portal</small>
            </div>
        </div>

        {{-- User Info --}}
        <div class="sidebar-user">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="user-info">
                <div class="name">{{ auth()->user()->name }}</div>
                <span class="role-badge">{{ auth()->user()->role }}</span>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="sidebar-nav">
            @if(auth()->user()->isStudent())
                <div class="nav-section-label">Student</div>
                <a href="{{ route('student.dashboard') }}" class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">🏠</span> Dashboard
                </a>
                <a href="{{ route('student.search') }}" class="{{ request()->routeIs('student.search') ? 'active' : '' }}">
                    <span class="nav-icon">🔍</span> Search Books
                </a>
                <a href="{{ route('student.downloads') }}" class="{{ request()->routeIs('student.downloads') ? 'active' : '' }}">
                    <span class="nav-icon">📥</span> My Downloads
                </a>
            @endif

            @if(auth()->user()->isLibrarian())
                <div class="nav-section-label">Librarian</div>
                <a href="{{ route('librarian.dashboard') }}" class="{{ request()->routeIs('librarian.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">🏠</span> Dashboard
                </a>
                <a href="{{ route('librarian.books.create') }}" class="{{ request()->routeIs('librarian.books.create') ? 'active' : '' }}">
                    <span class="nav-icon">➕</span> Add Resource
                </a>
                <a href="{{ route('librarian.books.index') }}" class="{{ request()->routeIs('librarian.books.*') && !request()->routeIs('librarian.books.create') ? 'active' : '' }}">
                    <span class="nav-icon">📖</span> Manage Books
                </a>
                <div class="nav-section-label">Also Access</div>
                <a href="{{ route('student.search') }}">
                    <span class="nav-icon">🔍</span> Browse Library
                </a>
            @endif

            @if(auth()->user()->isAdmin())
                <div class="nav-section-label">Admin</div>
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">🏠</span> Dashboard
                </a>
                <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <span class="nav-icon">👥</span> Manage Users
                </a>
                <a href="{{ route('admin.categories') }}" class="{{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
                    <span class="nav-icon">📂</span> Categories
                </a>
                <div class="nav-section-label">Content</div>
                <a href="{{ route('librarian.dashboard') }}">
                    <span class="nav-icon">📚</span> Library Mgmt
                </a>
                <a href="{{ route('student.search') }}">
                    <span class="nav-icon">🔍</span> Browse Library
                </a>
            @endif
        </nav>

        {{-- Logout --}}
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">🚪 Sign Out</button>
            </form>
        </div>
    </aside>

    {{-- ===== MAIN CONTENT ===== --}}
    <div class="main-content">
        {{-- Topbar --}}
        <header class="topbar">
            <div class="topbar-left">
                <h1>@yield('page-title', 'Dashboard')</h1>
                <p>@yield('page-subtitle', '')</p>
            </div>
            <div class="topbar-right">
                <a href="{{ route('home') }}" class="home-link">🌐 Public Site</a>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="page-content">
            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success">✅ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">❌ {{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
