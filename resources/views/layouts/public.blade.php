<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'PromptNhanh' }}</title>
    @yield('meta')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="site-bg text-slate-100 antialiased">
    <div class="page-orb page-orb-one"></div>
    <div class="page-orb page-orb-two"></div>

    <header class="sticky top-0 z-30 border-b border-white/10 backdrop-blur-md bg-slate-950/70">
        <div class="container mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
            <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-white">PromptNhanh</a>
            <nav class="flex items-center gap-5 text-sm text-slate-200">
                <a href="{{ route('explore.index') }}" class="hover:text-cyan-300">Explore</a>
                <a href="{{ route('extension') }}" class="hover:text-cyan-300">Extension</a>
                <a href="{{ route('leaderboard') }}" class="hover:text-cyan-300">Leaderboard</a>
                <a href="{{ route('pricing') }}" class="hover:text-cyan-300">Pricing</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-full bg-cyan-400/90 px-4 py-2 text-slate-900 font-semibold hover:bg-cyan-300">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-full bg-cyan-400/90 px-4 py-2 text-slate-900 font-semibold hover:bg-cyan-300">Dang nhap</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="relative z-10">
        @yield('content')
    </main>
</body>
</html>
