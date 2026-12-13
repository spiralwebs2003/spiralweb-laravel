<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- CUSTOMIZATION 8: Change the application title and brand. -->
    <title>@yield('title', 'Topic Management')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="shell">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-mark">T</div>
                <div><strong>SpiralWeb</strong><span>Application Template</span></div>
            </div>
            <nav>
                <a class="{{ request()->routeIs('topics.*') ? 'active' : '' }}" href="{{ route('topics.index') }}">
                    <span>▦</span> Topics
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
                    <h1>@yield('heading', 'Topic Management Template')</h1>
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
