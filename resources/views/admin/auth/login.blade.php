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

    {{-- Login screen layout — kept inline so it never depends on a CSS rebuild. --}}
    <style>
        #loginScreen {
            position: fixed; inset: 0; z-index: 1; overflow-y: auto;
            display: flex; align-items: center; justify-content: center;
            padding: 32px 20px;
            background: var(--coffee-900, #2a1b10);
            background-image:
                radial-gradient(circle at 15% 15%, rgba(212, 162, 76, 0.18), transparent 55%),
                radial-gradient(circle at 85% 85%, rgba(194, 89, 43, 0.20), transparent 55%);
        }
        .login-card {
            width: 100%; max-width: 420px;
            background: var(--white, #fff);
            border-radius: var(--radius-lg, 20px);
            padding: 40px 36px;
            box-shadow: var(--shadow-lg, 0 20px 48px rgba(42, 27, 16, 0.18));
        }
        .login-mark {
            width: 54px; height: 54px; border-radius: 14px; margin: 0 auto 20px;
            display: flex; align-items: center; justify-content: center;
            background: linear-gradient(155deg, var(--terracotta-600, #c2592b), var(--gold-500, #d4a24c));
            box-shadow: var(--shadow-md, 0 8px 24px rgba(42, 27, 16, 0.1));
        }
        .login-card h1 { font-size: 26px; font-weight: 700; line-height: 1.15; text-align: center; }
        .login-sub { font-size: 13.5px; color: var(--ink-soft, #6b5a48); line-height: 1.6; margin: 8px 0 26px; text-align: center; }
        .login-error {
            display: none;
            background: var(--danger-100, #f6dcda); color: var(--danger, #b33a3a);
            border-radius: var(--radius-sm, 8px);
            padding: 11px 14px; font-size: 13px; font-weight: 600;
            margin-bottom: 20px;
        }
    </style>
</head>
<body x-data data-app="admin">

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
    @include('partials.admin-loading')
</body>
</html>
