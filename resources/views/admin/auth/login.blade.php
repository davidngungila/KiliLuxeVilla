@php $brand = config('site.brand'); @endphp
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex,nofollow">
    <title>Admin sign in · {{ $brand['name'] }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Raleway:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-full place-items-center bg-brand-deep px-4 py-10"
      x-data
      x-init="@if ($errors->any()) $store.toasts.push(@js($errors->first()), 'error'); @endif">

    <div class="w-full max-w-md">
        <div class="mb-8 text-center">
            <span class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-brand font-display text-2xl font-bold text-white shadow-soft">KL</span>
            <h1 class="mt-5 font-display text-2xl font-bold text-white">{{ $brand['name'] }}</h1>
            <p class="mt-1 text-sm text-white/50">SEO &amp; Keyword Management</p>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white p-6 shadow-card sm:p-8">
            <h2 class="font-display text-lg font-bold text-ink">Administrator sign in</h2>
            <p class="mt-1 text-sm text-ink/55">Sign in to manage page SEO and keywords.</p>

            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-bold text-ink">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                           autocomplete="username" class="input @error('email') is-invalid @enderror" placeholder="you@kililuxevilla.com">
                </div>

                <div>
                    <label for="password" class="mb-1.5 block text-sm font-bold text-ink">Password</label>
                    <input id="password" name="password" type="password" required
                           autocomplete="current-password" class="input" placeholder="••••••••">
                </div>

                <label class="flex items-center gap-2 text-sm font-medium text-ink/70">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-black/20 text-brand focus:ring-brand">
                    Keep me signed in
                </label>

                <button type="submit" class="btn btn-green w-full">Sign in</button>
            </form>
        </div>

        <p class="mt-6 text-center text-xs text-white/35">
            Restricted area · administrators only
        </p>
    </div>

    @include('partials.toasts')
</body>
</html>
