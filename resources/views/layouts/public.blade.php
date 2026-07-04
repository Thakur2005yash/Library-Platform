<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LibraryHub') — Keyword-Based Library Explorer</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>
    {{-- ===== PUBLIC NAVBAR ===== --}}
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="{{ route('home') }}" class="navbar-brand">
                <div class="logo-icon">📚</div>
                <span>LibraryHub</span>
            </a>
            <div class="navbar-nav">
                <a href="{{ route('home') }}" class="hide-mobile">Home</a>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="hide-mobile">Dashboard</a>
                    @elseif(auth()->user()->isLibrarian())
                        <a href="{{ route('librarian.dashboard') }}" class="hide-mobile">Dashboard</a>
                    @else
                        <a href="{{ route('student.dashboard') }}" class="hide-mobile">Dashboard</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hide-mobile">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Page Content --}}
    @yield('content')

    {{-- Footer --}}
    <footer class="site-footer">
        <p>© {{ date('Y') }} <span>LibraryHub</span> — Keyword-Based Exploration of Library Sources</p>
    </footer>

    @stack('scripts')
</body>
</html>
