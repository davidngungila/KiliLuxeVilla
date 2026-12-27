@php $brand = config('site.brand'); @endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow">
    <title>Admin sign in · {{ $brand['name'] }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700&family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/app.js'])
</head>
<body x-data>

    <div id="loginScreen">
        <div class="login-card">
            <div class="login-mark">
                <span style="font-family:'Fraunces',serif;font-weight:700;font-size:17px;color:#fff;">KL</span>
            </div>
            <h1>{{ $brand['short'] }}</h1>
            <p class="login-sub">Sign in to manage reservations, guests, revenue and SEO for Kili Luxe Villa.</p>

            @if ($errors->any())
                <div class="login-error" style="display:block;">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('admin.login.store') }}">
                @csrf

                <div class="field">
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="you@kililuxevilla.com" required autofocus autocomplete="username">
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="••••••••" required autocomplete="current-password">
                </div>

                <label style="display:flex;align-items:center;gap:9px;font-size:13px;font-weight:600;color:var(--coffee-700);margin-bottom:18px;">
                    <input type="checkbox" name="remember" value="1" style="width:auto;">
                    Keep me signed in
                </label>

                <button type="submit" class="btn btn-primary btn-block">Sign in to dashboard</button>
            </form>
        </div>
    </div>

    @include('partials.toasts')
</body>
</html>
