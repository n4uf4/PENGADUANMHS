@extends('layouts.mahasiswa')

@section('title', 'Riwayat Laporan - Sistem Pengaduan')

@push('styles')
<style>
  .card-hover { transition: transform 0.25s ease, box-shadow 0.25s ease; }
  .card-hover:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0,109,50,0.08); }
  .filter-chip.active { background: #006d32; color: #ffffff; }
  .filter-chip { transition: all 0.2s; }
</style>
@endpush

@section('header')
<header class="bg-surface/80 backdrop-blur-md fixed top-0 w-full z-50 shadow-sm">
  <div class="flex items-center justify-between px-6 py-4 w-full max-w-4xl mx-auto">
    <div class="flex items-center gap-3">
      <span class="material-symbols-outlined text-primary text-2xl" style="font-variation-settings:'FILL' 1">bubble_chart</span>
      <h1 class="font-display font-bold text-xl text-primary">Sistem Pengaduan</h1>
    </div>
    <div class="flex items-center gap-3">
      <a href="{{ route('mahasiswa.laporan.create') }}"
        class="flex items-center gap-2 px-4 py-2 rounded-full bg-primary text-on-primary text-sm font-bold hover:bg-primary/90 transition-colors active:scale-95">
        <span class="material-symbols-outlined text-[18px]">add</span>
        <span class="hidden sm:inline">Buat Laporan</span>
      </a>
      <div class="w-10 h-10 rounded-full bg-primary-container/20 border-2 border-primary/20 flex items-center justify-center">
        <span class="material-symbols-outlined text-primary text-lg">person</span>
      </div>
    </div>
  </div>
</header>
@endsection

@section('content')
<main class="pt-24 px-6 max-w-4xl mx-auto">

  <!-- Header -->
  <section class="mb-10">
    <a href="{{ route('mahasiswa.dashboard') }}" class="flex items-center gap-2 text-primary font-medium hover:underline w-fit text-sm mb-4 group">
      <span class="material-symbols-outlined text-sm group-hover:-translate-x-1 transition-transform">arrow_back</span>
      Kembali ke Dashboard
    </a>
    <h2 class="font-display text-4xl font-bold tracking-tight text-on-surface mb-2">Riwayat Laporan</h2>
    <p class="text-on-surface-variant font-body text-base max-w-lg leading-relaxed">
      Pantau perkembangan aduan Anda dan kelola riwayat pelaporan secara transparan.
    </p>
  </section>

    @if(session('status'))
  <div class="mb-6 flex items-center gap-3 p-4 rounded-2xl text-sm font-medium bg-primary-container/20 text-on-primary-container">
    <span class="material-symbols-outlined">check_circle</span>
    {{ session('status') }}
  </div>
  @endif

  <!-- Stats Bento Grid -->
  <section class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
    <div class="bg-surface-container-low p-5 rounded-2xl border border-outline-variant/10 flex flex-col gap-1">
      <span class="text-xs uppercase tracking-widest font-bold text-on-surface-variant">Total</span>
      <span class="font-headline text-4xl font-bold text-on-surface mt-1">{{ $total }}</span>
    </div>
    <div class="bg-error-container/20 p-5 rounded-2xl border border-outline-variant/10 flex flex-col gap-1">
      <span class="text-xs uppercase tracking-widest font-bold text-error">Menunggu</span>
      <span class="font-headline text-4xl font-bold text-error mt-1">{{ $menunggu }}</span>
    </div>
    <div class="bg-primary-container/15 p-5 rounded-2xl border border-outline-variant/10 flex flex-col gap-1">
      <span class="text-xs uppercase tracking-widest font-bold text-primary">Diproses</span>
      <span class="font-headline text-4xl font-bold text-primary mt-1">{{ $diproses }}</span>
    </div>
    <div class="bg-surface-container-highest/50 p-5 rounded-2xl border border-outline-variant/10 flex flex-col gap-1">
      <span class="text-xs uppercase tracking-widest font-bold text-secondary">Selesai</span>
      <span class="font-headline text-4xl font-bold text-secondary mt-1">{{ $selesai }}</span>
    </div>
  </section>

  <!-- Filter Chips -->
  @php
    $chipOn  = 'bg-primary text-on-primary active';
    $chipOff = 'border border-outline-variant/30 text-on-surface-variant hover:bg-surface-container';
    $chips = ['' => 'Semua Laporan', 'Menunggu' => 'Menunggu', 'Diproses' => 'Diproses', 'Selesai' => 'Selesai'];
  @endphp
  <div class="flex gap-3 mb-8 overflow-x-auto no-scrollbar pb-2">
    @foreach($chips as $value => $label)
    <a href="{{ $value === '' ? route('mahasiswa.laporan.index') : route('mahasiswa.laporan.index', ['status' => $value]) }}"
      class="filter-chip px-5 py-2 rounded-full text-sm font-bold whitespace-nowrap {{ $statusFilter === $value ? $chipOn : $chipOff }}">
      {{ $label }}
    </a>
    @endforeach
  </div>

  <!-- List -->
  <div class="space-y-5 mb-8">
    @forelse($laporan as $row)
    @php
      $icon = ['Menunggu' => 'schedule', 'Diproses' => 'pending_actions', 'Selesai' => 'check_circle'][$row->status] ?? 'description';
      $iconBox = ['Selesai' => 'bg-secondary/10 text-secondary', 'Diproses' => 'bg-primary/10 text-primary'][$row->status] ?? 'bg-error/10 text-error';
    @endphp
    <div class="group bg-surface-container-low rounded-2xl p-6 card-hover relative overflow-hidden border border-outline-variant/5">
      <!-- Status badge top right -->
      <div class="absolute top-4 right-4">
        <span class="px-3 py-1 rounded-full {{ $row->badge_class }} text-xs font-bold uppercase tracking-widest">
          {{ $row->status }}
        </span>
      </div>

      <div class="flex flex-col md:flex-row md:items-start gap-5">
        <!-- Icon -->
        <div class="w-14 h-14 rounded-xl {{ $iconBox }} flex items-center justify-center flex-shrink-0">
          <span class="material-symbols-outlined text-2xl" style="font-variation-settings:'FILL' 1">{{ $icon }}</span>
        </div>

        <!-- Content -->
        <div class="flex-1 space-y-2 min-w-0 pr-20">
          <div class="flex items-center gap-3">
            <span class="text-xs font-bold uppercase tracking-widest text-primary bg-primary/5 px-2 py-0.5 rounded-full">
              {{ $row->kategori->nama_kategori ?? 'Umum' }}
            </span>
            <span class="text-on-surface-variant/50 text-xs">• #{{ $row->id_laporan }}</span>
          </div>
          <h3 class="font-headline text-xl font-bold text-on-surface leading-tight truncate">
            {{ $row->judul }}
          </h3>
          <p class="text-on-surface-variant text-sm">
            {{ $row->created_at->format('d M Y, H:i') }} WIB
            @if($row->anonim === 'Ya')
            <span class="ml-2 bg-surface-container-highest text-on-surface-variant text-[10px] font-bold px-2 py-0.5 rounded uppercase">Anonim</span>
            @endif
            @if($row->privat === 'Ya')
            <span class="ml-1 bg-secondary/10 text-secondary text-[10px] font-bold px-2 py-0.5 rounded uppercase">Privat</span>
            @endif
          </p>
        </div>
      </div>

      <!-- Actions -->
      <div class="flex items-center gap-3 mt-5 pt-4 border-t border-outline-variant/10 flex-wrap">
        <a href="{{ route('mahasiswa.laporan.show', $row->id_laporan) }}"
          class="flex items-center gap-2 text-primary text-sm font-bold hover:bg-primary/5 px-3 py-1.5 rounded-lg transition-colors">
          <span class="material-symbols-outlined text-[18px]">visibility</span> Lihat Detail
        </a>
        @if($row->status === 'Menunggu')
        <a href="{{ route('mahasiswa.laporan.edit', $row->id_laporan) }}"
          class="flex items-center gap-2 text-secondary text-sm font-bold hover:bg-secondary/5 px-3 py-1.5 rounded-lg transition-colors">
          <span class="material-symbols-outlined text-[18px]">edit</span> Edit
        </a>
        <form method="POST" action="{{ route('mahasiswa.laporan.destroy', $row->id_laporan) }}"
          onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
          @csrf
          @method('DELETE')
          <button type="submit"
            class="flex items-center gap-2 text-error text-sm font-bold hover:bg-error/5 px-3 py-1.5 rounded-lg transition-colors">
            <span class="material-symbols-outlined text-[18px]">delete</span> Hapus
          </button>
        </form>
        @endif
      </div>
    </div>
    @empty
    <div class="flex flex-col items-center justify-center py-20 text-center bg-surface-container-lowest rounded-3xl border border-outline-variant/10">
      <div class="w-20 h-20 rounded-full bg-surface-container flex items-center justify-center mb-5">
        <span class="material-symbols-outlined text-4xl text-on-surface-variant/30">history</span>
      </div>
      <h3 class="font-display text-xl font-bold mb-2">Belum ada laporan</h3>
      <p class="text-on-surface-variant text-sm max-w-xs">Laporan yang Anda kirimkan akan muncul di sini untuk dipantau.</p>
      <a href="{{ route('mahasiswa.laporan.create') }}" class="mt-6 px-6 py-3 rounded-xl bg-primary text-on-primary font-bold text-sm">
        Buat Laporan Pertama
      </a>
    </div>
    @endforelse
  </div>
</main>
@endsection