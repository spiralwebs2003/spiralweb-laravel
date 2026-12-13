<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CUSTOMIZATION 9: Change the login brand and wording. -->
    <title>Sign in | SpiralWeb</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-body">
    <main class="login-card">
        <div class="login-brand">
            <div class="brand-mark large">S</div>
            <div><strong>SpiralWeb</strong><span>Application Template</span></div>
        </div>
        <h1>Administrator sign in</h1>
        <p class="muted">Enter your account credentials to continue.</p>
        @if($errors->any())
            <div class="alert error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
        <form method="POST" action="{{ route('login') }}" class="form-stack">
            @csrf
            <label>Email address or username
                <input type="text" name="login" value="{{ old('login') }}" placeholder="admin" required autofocus>
            </label>
            <label>Password
                <input type="password" name="password" placeholder="Enter password" required>
            </label>
            <label class="checkbox"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
            <button type="submit" class="button primary">Sign in</button>
        </form>
    </main>
</body>
</html>
