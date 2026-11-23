@extends('layouts.admin')

@section('title', 'Kelola Laporan - Admin | Sistem Pengaduan')

@push('styles')
<style>
  .card-hover { transition: transform 0.25s ease, box-shadow 0.25s ease; }
  .card-hover:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,109,50,0.08); }
</style>
@endpush

@section('content')
@php $filtering = $statusFilter !== '' || $search !== ''; @endphp

<div class="mt-20 p-6 md:p-8 max-w-7xl mx-auto w-full space-y-8">

  <!-- Page Header -->
  <section class="flex flex-col md:flex-row md:items-end justify-between gap-6">
    <div>
      <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 text-primary font-medium text-sm hover:underline w-fit mb-3 group">
        <span class="material-symbols-outlined text-sm group-hover:-translate-x-1 transition-transform">arrow_back</span>
        Dashboard
      </a>
      <h2 class="font-headline text-4xl md:text-5xl font-bold text-on-background tracking-tighter">
        Kelola <span class="text-primary">Laporan</span>
      </h2>
      <p class="text-on-surface-variant mt-2 max-w-md font-body">
        Filter, cari, dan tindak lanjuti semua laporan masuk dari mahasiswa.
      </p>
    </div>
  </section>

  @if(session('status'))
  <div class="flex items-center gap-3 p-4 rounded-2xl text-sm font-medium bg-primary-container/20 text-on-primary-container">
    <span class="material-symbols-outlined">check_circle</span>
    {{ session('status') }}
  </div>
  @endif

  <!-- Stats Row -->
  <section class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <a href="{{ route('admin.laporan.index') }}" class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/10 hover:shadow-md transition-all group">
      <p class="text-xs uppercase tracking-widest font-bold text-on-surface-variant">Total</p>
      <p class="font-headline text-4xl font-bold text-on-background mt-2">{{ $total }}</p>
    </a>
    <a href="{{ route('admin.laporan.index', ['status' => 'Menunggu']) }}" class="bg-error-container/20 p-5 rounded-2xl border border-outline-variant/10 hover:shadow-md transition-all">
      <p class="text-xs uppercase tracking-widest font-bold text-error">Menunggu</p>
      <p class="font-headline text-4xl font-bold text-error mt-2">{{ $menunggu }}</p>
    </a>
    <a href="{{ route('admin.laporan.index', ['status' => 'Diproses']) }}" class="bg-primary-container/15 p-5 rounded-2xl border border-outline-variant/10 hover:shadow-md transition-all">
      <p class="text-xs uppercase tracking-widest font-bold text-primary">Diproses</p>
      <p class="font-headline text-4xl font-bold text-primary mt-2">{{ $diproses }}</p>
    </a>
    <a href="{{ route('admin.laporan.index', ['status' => 'Selesai']) }}" class="bg-surface-container-highest/50 p-5 rounded-2xl border border-outline-variant/10 hover:shadow-md transition-all">
      <p class="text-xs uppercase tracking-widest font-bold text-secondary">Selesai</p>
      <p class="font-headline text-4xl font-bold text-secondary mt-2">{{ $selesai }}</p>
    </a>
  </section>

  <!-- Filter / Search -->
  <section class="bg-surface-container-lowest rounded-[2rem] p-6 border border-outline-variant/10 shadow-sm">
    <form method="GET" action="{{ route('admin.laporan.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
      <div class="md:col-span-3 space-y-2">
        <label class="text-xs uppercase tracking-widest font-bold text-primary">Status</label>
        <div class="relative">
          <select name="status" class="w-full appearance-none bg-surface-container-low border-none rounded-2xl px-4 py-3 focus:ring-2 focus:ring-primary text-on-surface">
            <option value="">Semua Status</option>
            <option value="Menunggu" @selected($statusFilter === 'Menunggu')>⏳ Menunggu</option>
            <option value="Diproses" @selected($statusFilter === 'Diproses')>🔄 Diproses</option>
            <option value="Selesai"  @selected($statusFilter === 'Selesai')>✅ Selesai</option>
          </select>
          <span class="material-symbols-outlined absolute right-3 top-3.5 text-on-surface-variant pointer-events-none"></span>
        </div>
      </div>
      <div class="md:col-span-7 space-y-2">
        <label class="text-xs uppercase tracking-widest font-bold text-primary">Cari</label>
        <div class="relative">
          <span class="material-symbols-outlined absolute left-4 top-3.5 text-on-surface-variant/50">search</span>
          <input type="text" name="search" value="{{ $search }}"
            placeholder="Cari judul atau isi laporan..."
            class="w-full bg-surface-container-low border-none rounded-2xl pl-11 pr-4 py-3 focus:ring-2 focus:ring-primary text-on-surface"/>
        </div>
      </div>
      <div class="md:col-span-2 flex gap-2">
        <button type="submit" class="flex-1 px-4 py-3 rounded-2xl bg-primary text-on-primary font-bold hover:bg-primary/90 transition-colors">Filter</button>
        <a href="{{ route('admin.laporan.index') }}" class="flex-1 px-4 py-3 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 text-primary font-bold text-center">Reset</a>
      </div>
    </form>
  </section>

  <!-- Results Header -->
  <div class="flex items-center justify-between">
    <h3 class="font-headline text-xl font-bold text-on-surface">
      @if($filtering)
        Hasil Filter
        <span class="ml-2 text-sm font-normal text-on-surface-variant">{{ $laporan->total() }} laporan ditemukan</span>
      @else
        Semua Laporan
        <span class="ml-2 text-sm font-normal text-on-surface-variant">{{ $laporan->total() }} total</span>
      @endif
    </h3>
  </div>

  <!-- List -->
  <section class="space-y-4">
    @forelse($laporan as $row)
    <article class="bg-surface-container-lowest rounded-3xl p-6 border border-outline-variant/10 shadow-sm card-hover">
      <div class="flex flex-col lg:flex-row lg:items-center gap-5 justify-between">
        <div class="space-y-3 flex-1 min-w-0">
          <div class="flex flex-wrap items-center gap-2">
            <span class="text-[10px] font-bold uppercase tracking-widest text-primary bg-primary/5 px-2 py-1 rounded-full">
              {{ $row->kategori->nama_kategori ?? 'Umum' }}
            </span>
            <span class="text-[10px] font-bold uppercase tracking-widest px-2 py-1 rounded-full {{ $row->badge_class }}">
              {{ $row->status }}
            </span>
            @if($row->anonim === 'Ya')
            <span class="text-[10px] font-bold uppercase tracking-widest px-2 py-1 rounded-full bg-surface-container-highest text-on-surface-variant">Anonim</span>
            @endif
            @if($row->privat === 'Ya')
            <span class="text-[10px] font-bold uppercase tracking-widest px-2 py-1 rounded-full bg-secondary/10 text-secondary">Privat</span>
            @endif
          </div>
          <h2 class="font-headline text-xl md:text-2xl font-bold text-on-background truncate">
            {{ $row->judul }}
          </h2>
          <p class="text-on-surface-variant text-sm">
            Oleh <strong>{{ $row->nama_pelapor }}</strong>
            <span class="mx-1">•</span>
            {{ $row->created_at->format('d M Y, H:i') }}
          </p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
          <a href="{{ route('admin.laporan.show', $row->id_laporan) }}"
            class="flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary text-on-primary font-bold text-sm hover:bg-primary/90 transition-colors active:scale-95">
            <span class="material-symbols-outlined text-sm">open_in_new</span>
            Detail & Tindak Lanjut
          </a>
        </div>
      </div>
    </article>
    @empty
    <div class="bg-surface-container-lowest rounded-3xl p-12 text-center border border-outline-variant/10">
      <span class="material-symbols-outlined text-6xl block mb-4 opacity-20">inbox</span>
      <h3 class="font-headline text-xl font-bold mb-2">Tidak ada laporan</h3>
      <p class="text-on-surface-variant text-sm">
        {{ $filtering ? 'Coba ubah filter atau kata kunci pencarian.' : 'Belum ada laporan yang masuk.' }}
      </p>
    </div>
    @endforelse
  </section>

  @if($laporan->hasPages())
  <div class="pt-2">
    {{ $laporan->links() }}
  </div>
  @endif

  <div class="h-8"></div>
</div>
@endsection