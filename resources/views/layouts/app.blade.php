<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mural Monitoring')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-mark">M</div>
                <div><strong>MuralWatch</strong><span>City Arts Office</span></div>
            </div>
            <nav>
                <a class="{{ request()->routeIs('inspections.*') ? 'active' : '' }}" href="{{ route('inspections.index') }}">
                    <span>▦</span> Inspections
                </a>
                <a class="{{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                    <span>▤</span> Reports
                </a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf
                <button type="submit"><span>↪</span> Log out</button>
            </form>
        </aside>
        <main class="main">
            <header class="topbar">
                <div>
                    <span class="eyebrow">Administration</span>
                    <h1>@yield('heading', 'Public Mural Condition Monitoring')</h1>
                </div>
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            </header>
            <div class="content">
                @if(session('success'))
                    <div class="alert success">{{ session('success') }}</div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
