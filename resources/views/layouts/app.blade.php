<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
    <title>@yield('title', 'Beranda') · {{ config('app.name') }}</title>
</head>
<body>
<header class="topbar">
    <b>{{ config('app.name') }}</b>
    <button type="button" class="menu-tombol" data-menu aria-label="Buka menu">Menu</button>
</header>

<div class="shell">
    <aside class="sidebar" aria-label="Menu utama">
        <a href="{{ route('dashboard') }}" class="brand">
            <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo {{ config('sekolah.nama') }}" class="brand-logo">
            <span class="brand-name">{{ config('app.name') }}<small>{{ config('sekolah.nama') }}</small></span>
        </a>

        <nav class="nav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'aktif' : '' }}">Dashboard</a>
            <a href="{{ route('siswa.index') }}" class="{{ request()->routeIs('siswa.*') ? 'aktif' : '' }}">Siswa</a>
            <a href="{{ route('nilai.index') }}" class="{{ request()->routeIs('nilai.*') ? 'aktif' : '' }}">Nilai</a>
            <a href="{{ route('peringkat') }}" class="{{ request()->routeIs('peringkat') ? 'aktif' : '' }}">Peringkat</a>
            <a href="{{ route('laporan.index') }}" class="{{ request()->routeIs('laporan.*') ? 'aktif' : '' }}">Laporan PDF</a>

            @if (auth()->user()->isAdmin())
                <div class="nav-group">Data master</div>
                <a href="{{ route('kelas.index') }}" class="{{ request()->routeIs('kelas.*') ? 'aktif' : '' }}">Kelas</a>
                <a href="{{ route('mapel.index') }}" class="{{ request()->routeIs('mapel.*') ? 'aktif' : '' }}">Mata pelajaran</a>
            @endif
        </nav>

        <div class="sidebar-bawah">
            @include('partials.theme-toggle')
            <div class="pengguna">{{ auth()->user()->name }}<small>{{ auth()->user()->isAdmin() ? 'Administrator' : 'Guru' }}</small></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-keluar">Keluar</button>
            </form>
        </div>
    </aside>

    <main class="main">
        @include('partials.pesan')
        @yield('content')
    </main>
</div>

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
