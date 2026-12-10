<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Jelajahi cerita, jaga budaya bersama LokaAI.">
    <title>{{ $title ?? 'LokaAI — Jelajahi Cerita, Jaga Budaya' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    @unless(app()->environment('testing')) @vite(['resources/css/app.css', 'resources/js/app.js']) @endunless
</head>
<body @class(['landing-site' => request()->routeIs('home'), 'auth-site' => request()->routeIs('login', 'register', 'password.request', 'password.reset')])>
    @if($adminShell ?? false)
    <header class="site-header admin-header">
        <a class="brand" href="{{ route('admin.home') }}"><span>LokaAI</span><span class="admin-badge">Admin</span></a>
        <a class="button button-outline" href="{{ route('dashboard.home') }}">Kembali ke situs</a>
    </header>
    @else
    <header @class(['site-header', 'landing-header' => request()->routeIs('home'), 'auth-header' => request()->routeIs('login', 'register', 'password.request', 'password.reset')])>
        <a class="brand" href="{{ route('home') }}" aria-label="LokaAI, beranda">
            <span>LokaAI</span>
        </a>
        <button class="menu-toggle" aria-label="Buka navigasi" aria-expanded="false">☰</button>
        <nav class="site-nav" aria-label="Navigasi utama">
            <a @class(['active' => request()->routeIs('home')]) href="{{ route('home') }}">Beranda</a>
            <a @class(['active' => request()->routeIs('dashboard.culture', 'dashboard.detail')]) href="{{ auth()->check() ? route('dashboard.culture') : route('login', ['redirect' => route('dashboard.culture')]) }}">Jelajahi Budaya</a>
            <a @class(['active' => request()->routeIs('dashboard.chat')]) href="{{ auth()->check() ? route('dashboard.chat') : route('login', ['redirect' => route('dashboard.chat')]) }}">Tanya LokaAI</a>
            <a @class(['active' => request()->routeIs('about')]) href="{{ route('about') }}">Tentang</a>
        </nav>
        <div class="header-actions">
            @auth
                <a class="header-dashboard" href="{{ route('dashboard.home') }}">Dasbor</a>
                <a class="button button-terracotta header-contribute" href="{{ route('dashboard.contribute') }}">Kirim Kontribusi</a>
                <a class="profile-link" href="{{ route('dashboard.profile') }}" aria-label="Profil {{ auth()->user()->name }}"><span class="avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span><span class="profile-name">{{ auth()->user()->name }}</span></a>
            @else
                <a class="button button-terracotta header-contribute" href="{{ route('login', ['redirect' => route('dashboard.contribute')]) }}">Kirim Kontribusi</a>
                <a class="header-login" href="{{ route('login') }}">Masuk</a>
            @endauth
        </div>
    </header>
    @endif

    @if(session('success') || session('status'))
        <div class="flash" role="status">{{ session('success') ?? session('status') }}</div>
    @endif
    @yield('content')

    @if(($showFooter ?? true) && !($adminShell ?? false))
        @include('components.site-footer')
    @endif
</body>
</html>
