<!DOCTYPE html>
<html class="light" lang="id">
<head>
  <title>@yield('title', 'Admin - Sistem Pengaduan')</title>
  @include('partials.head')
  <style>
    body { min-height: max(884px, 100dvh); }
  </style>
  @stack('styles')
</head>
<body class="bg-surface text-on-background min-h-screen selection:bg-primary-container selection:text-on-primary-container">

@php
  $linkBase   = 'rounded-r-full mr-4 px-6 py-4 flex items-center gap-4 transition-all';
  $linkActive = $linkBase . ' bg-secondary-container text-on-secondary-container font-bold';
  $linkIdle   = $linkBase . ' text-on-surface-variant hover:bg-surface-container-high';
  $onDash   = request()->routeIs('admin.dashboard');
  $onLaporan = request()->routeIs('admin.laporan.*');
  $onArsip  = request()->routeIs('admin.arsip.*');
@endphp

<!-- Sidebar -->
<aside id="nav-drawer" class="fixed left-0 top-0 h-full w-72 bg-surface z-[60] shadow-xl transition-transform duration-300 transform md:translate-x-0 -translate-x-full rounded-r-xl overflow-hidden flex flex-col">
  <!-- Profile -->
  <div class="p-8 flex flex-col gap-4">
    <div class="flex items-center gap-3">
      <div class="w-12 h-12 rounded-full bg-primary-container/20 flex items-center justify-center border border-outline-variant/20">
        <span class="material-symbols-outlined text-primary text-2xl" style="font-variation-settings:'FILL' 1">manage_accounts</span>
      </div>
      <div>
        <h3 class="font-headline font-bold text-lg text-primary">{{ auth()->user()->nama_lengkap }}</h3>
        <p class="text-on-surface-variant text-sm">Biro Kemahasiswaan</p>
        <div class="flex items-center gap-1.5 mt-1">
          <span class="w-2 h-2 rounded-full bg-primary-container animate-pulse"></span>
          <span class="text-[10px] uppercase tracking-widest font-bold text-primary">Online</span>
        </div>
      </div>
    </div>
  </div>
  <!-- Nav Links -->
  <nav class="flex flex-col h-full py-2 gap-1 overflow-y-auto">
    <a href="{{ route('admin.dashboard') }}" class="{{ $onDash ? $linkActive : $linkIdle }}">
      <span class="material-symbols-outlined">dashboard</span>
      <span>Dashboard Admin</span>
    </a>
    <a href="{{ route('admin.laporan.index') }}" class="{{ $onLaporan ? $linkActive : $linkIdle }}">
      <span class="material-symbols-outlined">inbox</span>
      <span>Laporan Masuk</span>
    </a>
    <a href="{{ route('admin.arsip.index') }}" class="{{ $onArsip ? $linkActive : $linkIdle }}">
      <span class="material-symbols-outlined">archive</span>
      <span>Arsip Laporan</span>
    </a>
    <div class="mt-auto pb-8">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full text-left text-on-surface-variant hover:bg-error-container hover:text-on-error-container rounded-r-full mr-4 px-6 py-4 flex items-center gap-4 transition-all">
          <span class="material-symbols-outlined">logout</span>
          <span>Keluar</span>
        </button>
      </form>
    </div>
  </nav>
</aside>

<!-- Main -->
<main class="md:ml-72 min-h-screen flex flex-col transition-all duration-300">
  <!-- Top AppBar -->
  <header class="fixed top-0 w-full md:w-[calc(100%-18rem)] z-50 bg-surface/80 backdrop-blur-md shadow-sm">
    <div class="flex items-center justify-between px-8 py-4 max-w-7xl mx-auto">
      <div class="flex items-center gap-4">
        <button id="menu-toggle" class="md:hidden text-primary p-2 active:scale-95 transition-transform">
          <span class="material-symbols-outlined">menu</span>
        </button>
        <div class="flex items-center gap-2">
          <span class="material-symbols-outlined text-primary text-3xl" style="font-variation-settings:'FILL' 1">bubble_chart</span>
          <h1 class="font-display font-bold text-2xl text-primary tracking-tight">Sistem Pengaduan</h1>
        </div>
      </div>
      <div class="flex items-center gap-6">
        <form method="GET" action="{{ route('admin.laporan.index') }}"
          class="hidden md:flex items-center bg-surface-container-low px-4 py-2 rounded-full border border-outline-variant/10">
          <span class="material-symbols-outlined text-on-surface-variant text-sm mr-2">search</span>
          <input name="search" class="bg-transparent border-none focus:ring-0 text-sm w-48 placeholder:text-on-surface-variant/50" placeholder="Cari laporan..." type="text"/>
        </form>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="text-on-surface-variant hover:text-error transition-colors flex items-center" title="Logout">
            <span class="material-symbols-outlined">logout</span>
          </button>
        </form>
        <div class="w-10 h-10 rounded-full border-2 border-primary-container bg-primary-container/20 flex items-center justify-center">
          <span class="material-symbols-outlined text-primary">manage_accounts</span>
        </div>
      </div>
    </div>
  </header>

  @yield('content')

  <div class="h-16"></div>
</main>

<script>
  const menuToggle = document.getElementById('menu-toggle');
  const navDrawer = document.getElementById('nav-drawer');
  let open = false;
  menuToggle?.addEventListener('click', () => {
    open = !open;
    navDrawer.classList.toggle('-translate-x-full', !open);
  });
  document.addEventListener('click', (e) => {
    if (window.innerWidth < 768 && open && !navDrawer.contains(e.target) && !menuToggle.contains(e.target)) {
      open = false;
      navDrawer.classList.add('-translate-x-full');
    }
  });
</script>
@stack('scripts')
</body>
</html>