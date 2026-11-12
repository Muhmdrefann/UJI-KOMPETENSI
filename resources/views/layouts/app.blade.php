<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pengaduan Fasilitas Sekolah')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body @if (request()->routeIs('login', 'register', 'verification.notice')) class="login-body" @endif>
    <header class="topbar">
        <a class="brand" href="{{ route('reports.index') }}">
            @if (file_exists(public_path('images/logo-sekolah.png')))
                <img class="brand-logo" src="{{ asset('images/logo-sekolah.png') }}" alt="">
            @else
                <span class="brand-mark" aria-hidden="true">S</span>
            @endif
            <span>Sarana<span class="brand-muted">Sekolah</span></span>
        </a>
        @auth
            <nav class="nav">
                @if (auth()->user()->role->canViewDashboard())
                    <a href="{{ route('dashboard.index') }}" @if (request()->routeIs('dashboard.*')) aria-current="page" @endif>Dasbor</a>
                @endif
                <a href="{{ route('reports.index') }}" @if (request()->routeIs('reports.*')) aria-current="page" @endif>Laporan</a>
                <a href="{{ route('notifications.index') }}" @if (request()->routeIs('notifications.*')) aria-current="page" @endif>Notifikasi</a>
                <a class="button button-small" href="{{ route('reports.create') }}">+ Buat laporan</a>
                <a href="{{ route('account.settings') }}" @if (request()->routeIs('account.*')) aria-current="page" @endif>Pengaturan akun</a>
                <span class="user-name">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="link-button" type="submit">Keluar</button>
                </form>
            </nav>
        @endauth
    </header>

    <main class="container @if (request()->routeIs('login', 'register', 'verification.notice')) login-container @endif">
        @if (session('success'))
            <div class="notice notice-success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="notice notice-error" role="alert">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="notice notice-error" role="alert">
                <strong>Periksa kembali formulir:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
