<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Garuda-Hub')</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 900px; margin: 0 auto; padding: 1rem; }
        nav { display: flex; gap: 1rem; align-items: center; padding-bottom: .75rem; border-bottom: 1px solid #ddd; margin-bottom: 1.5rem; }
        nav .spacer { flex: 1; }
        label { display: block; margin-top: .75rem; }
        input, select, textarea { width: 100%; padding: .5rem; box-sizing: border-box; }
        button { margin-top: 1rem; padding: .5rem 1rem; cursor: pointer; }
        .error { color: #b00020; font-size: .9rem; }
        .flash { background: #e6f4ea; padding: .5rem 1rem; margin-bottom: 1rem; }
        .card { border: 1px solid #ddd; padding: .5rem 1rem; margin-bottom: .75rem; border-radius: 6px; }
    </style>
</head>
<body>
    <nav>
        <strong>Garuda-Hub</strong>
        <a href="{{ route('projects.index') }}">Proyek</a>
        @auth
            @if (auth()->user()->role === 'client')
                <a href="{{ route('projects.create') }}">Buat Proyek</a>
            @endif
        @endauth
        <span class="spacer"></span>
        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="margin:0">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth
    </nav>

    @if (session('status'))
        <div class="flash">{{ session('status') }}</div>
    @endif

    @yield('content')
</body>
</html>