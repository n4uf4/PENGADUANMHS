<!DOCTYPE html>
<html class="light" lang="id">
<head>
  <title>@yield('title', 'Sistem Pengaduan Mahasiswa')</title>
  @include('partials.head')
  <style>
    body { min-height: max(884px, 100dvh); padding-bottom: 80px; }
    .bottom-nav { height: 68px; }
  </style>
  @stack('styles')
</head>
<body class="bg-surface text-on-background selection:bg-primary-container selection:text-on-primary-container">

<!-- Ambient Background -->
<div class="fixed inset-0 pointer-events-none overflow-hidden -z-10">
  <div class="absolute -top-10 -left-10 w-80 h-80 rounded-full bg-primary-container/10 blur-[120px]"></div>
  <div class="absolute bottom-0 right-0 w-96 h-96 rounded-full bg-secondary-container/8 blur-[120px]"></div>
</div>

<!-- Top App Bar -->
@hasSection('header')
  @yield('header')
@else
<header class="fixed top-0 w-full z-50 bg-surface/80 backdrop-blur-md shadow-sm">
  <div class="flex items-center justify-between px-6 py-4 w-full max-w-6xl mx-auto">
    <div class="flex items-center gap-2">
      <span class="material-symbols-outlined text-primary text-2xl" style="font-variation-settings:'FILL' 1">bubble_chart</span>
      <h1 class="font-display font-bold text-xl text-primary">Sistem Pengaduan</h1>
    </div>
    <div class="flex items-center gap-3">
      <button class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center hover:bg-primary-container/20 transition-colors relative">
        @include('partials.notif-bell')
      </button>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
      <a href="{{ route('profil.edit') }}" title="Profil"
          class="w-10 h-10 rounded-full bg-primary-container/20 border-2 border-primary/20 flex items-center justify-center hover:bg-primary-container/30 transition-colors">

          <span class="material-symbols-outlined text-primary text-lg">
              person
          </span>
      </a>
      </form>
    </div>
  </div>
</header>
@endif

@yield('content')

<!-- Bottom Navigation -->
@php
  $navItem = 'flex flex-col items-center justify-center text-on-surface-variant/70 px-5 py-2 hover:text-primary transition-colors';
  $navActive = 'flex flex-col items-center justify-center bg-primary-container text-on-primary-container rounded-xl px-5 py-2';
  $onHome    = request()->routeIs('mahasiswa.dashboard');
  $onRiwayat = request()->routeIs('mahasiswa.laporan.index', 'mahasiswa.laporan.show', 'mahasiswa.laporan.edit');
  $onBuat    = request()->routeIs('mahasiswa.laporan.create');
@endphp
<nav class="fixed bottom-0 left-0 w-full flex justify-around items-center px-4 py-3 bg-surface/90 backdrop-blur-xl shadow-[0_-4px_20px_rgba(11,28,48,0.05)] z-50 bottom-nav">
  <a href="{{ route('mahasiswa.dashboard') }}" class="{{ $onHome ? $navActive : $navItem }}">
    <span class="material-symbols-outlined" @if($onHome) style="font-variation-settings:'FILL' 1" @endif>home</span>
    <span class="font-label text-xs {{ $onHome ? 'font-bold' : 'font-medium' }} mt-1">Home</span>
  </a>
  <a href="{{ route('mahasiswa.laporan.index') }}" class="{{ $onRiwayat ? $navActive : $navItem }}">
    <span class="material-symbols-outlined" @if($onRiwayat) style="font-variation-settings:'FILL' 1" @endif>history</span>
    <span class="font-label text-xs {{ $onRiwayat ? 'font-bold' : 'font-medium' }} mt-1">Riwayat</span>
  </a>
  <a href="{{ route('mahasiswa.laporan.create') }}" class="{{ $onBuat ? $navActive : $navItem }}">
    <span class="material-symbols-outlined" @if($onBuat) style="font-variation-settings:'FILL' 1" @endif>edit_note</span>
    <span class="font-label text-xs {{ $onBuat ? 'font-bold' : 'font-medium' }} mt-1">Buat</span>
  </a>
  <form method="POST" action="{{ route('logout') }}" class="contents">
    @csrf
    <button type="submit" class="{{ $navItem }}">
      <span class="material-symbols-outlined">logout</span>
      <span class="font-label text-xs font-medium mt-1">Keluar</span>
    </button>
  </form>
</nav>

@stack('scripts')
</body>
</html>