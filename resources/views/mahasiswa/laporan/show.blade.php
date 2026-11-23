@extends('layouts.mahasiswa')

@section('title', 'Detail Laporan #' . $laporan->id_laporan . ' - Sistem Pengaduan')

@section('header')
<header class="fixed top-0 w-full z-50 bg-surface/80 backdrop-blur-md shadow-sm">
  <div class="flex items-center justify-between px-6 py-4 w-full max-w-5xl mx-auto">
    <div class="flex items-center gap-3">
      <a href="{{ route('mahasiswa.laporan.index') }}" class="p-2 rounded-full hover:bg-surface-container transition-colors active:scale-95 group">
        <span class="material-symbols-outlined text-primary group-hover:-translate-x-1 transition-transform">arrow_back</span>
      </a>
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-primary text-2xl" style="font-variation-settings:'FILL' 1">bubble_chart</span>
        <h1 class="font-display font-bold text-xl text-primary">Sistem Pengaduan</h1>
      </div>
    </div>
    <div class="hidden sm:flex items-center gap-3">
      <div class="text-right">
        <p class="text-xs font-bold text-on-surface">Laporan #{{ $laporan->id_laporan }}</p>
        <p class="text-[10px] text-on-surface-variant">{{ $laporan->created_at->format('d M Y, H:i') }}</p>
      </div>
    </div>
  </div>
</header>
@endsection

@section('content')
@php
  $badgeIcon = ['Menunggu' => 'schedule', 'Diproses' => 'pending_actions', 'Selesai' => 'check_circle'][$laporan->status] ?? 'description';
  $steps = [
    ['key' => 'Menunggu', 'label' => 'Menunggu Tinjauan', 'icon' => 'schedule'],
    ['key' => 'Diproses', 'label' => 'Sedang Diproses',  'icon' => 'pending_actions'],
    ['key' => 'Selesai',  'label' => 'Selesai',          'icon' => 'check_circle'],
  ];
  $statusOrder = ['Menunggu' => 0, 'Diproses' => 1, 'Selesai' => 2];
  $currentOrder = $statusOrder[$laporan->status] ?? 0;
@endphp

<main class="pt-24 px-6 max-w-5xl mx-auto space-y-6">

  <!-- Title + Status -->
  <section class="space-y-4">
    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
      <div class="space-y-3 flex-1">
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest {{ $laporan->badge_class }}">
          <span class="material-symbols-outlined text-[14px]" style="font-variation-settings:'FILL' 1">{{ $badgeIcon }}</span>
          {{ $laporan->status }}
        </span>
        <h2 class="font-headline text-3xl md:text-4xl font-bold text-on-background tracking-tighter">
          {{ $laporan->judul }}
        </h2>
        <div class="flex flex-wrap items-center gap-3">
          <span class="bg-primary-container/20 text-on-primary-container px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest">
            {{ $laporan->kategori->nama_kategori ?? 'Umum' }}
          </span>
          <span class="text-on-surface-variant text-sm flex items-center gap-1">
            <span class="material-symbols-outlined text-sm">calendar_today</span>
            {{ $laporan->created_at->format('d F Y, H:i') }} WIB
          </span>
          @if($laporan->anonim === 'Ya')
          <span class="bg-surface-container-highest text-on-surface-variant text-xs font-bold px-2 py-0.5 rounded-full uppercase">Anonim</span>
          @endif
          @if($laporan->privat === 'Ya')
          <span class="bg-secondary/10 text-secondary text-xs font-bold px-2 py-0.5 rounded-full uppercase flex items-center gap-1">
            <span class="material-symbols-outlined text-xs">lock</span>Privat
          </span>
          @endif
        </div>
      </div>

      <!-- Actions for editable reports -->
      @if($laporan->status === 'Menunggu' && $isOwner)
      <div class="flex gap-3">
        <a href="{{ route('mahasiswa.laporan.edit', $laporan->id_laporan) }}"
          class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container-low text-secondary font-bold text-sm hover:bg-secondary/10 transition-colors border border-outline-variant/20">
          <span class="material-symbols-outlined text-[18px]">edit</span> Edit
        </a>
        <form method="POST" action="{{ route('mahasiswa.laporan.destroy', $laporan->id_laporan) }}"
          onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
          @csrf
          @method('DELETE')
          <button type="submit"
            class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-error-container text-on-error-container font-bold text-sm hover:bg-error/20 transition-colors">
            <span class="material-symbols-outlined text-[18px]">delete</span> Hapus
          </button>
        </form>
      </div>
      @endif
    </div>
  </section>

  @if(session('status'))
  <div class="flex items-center gap-3 p-4 rounded-2xl text-sm font-medium bg-primary-container/20 text-on-primary-container">
    <span class="material-symbols-outlined">check_circle</span>
    {{ session('status') }}
  </div>
  @endif

  <!-- Main Grid -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

    <!-- Left: Description + Responses -->
    <div class="lg:col-span-8 space-y-6">

      <!-- Deskripsi -->
      <div class="bg-surface-container-low p-8 rounded-2xl space-y-4 relative overflow-hidden">
        <div class="absolute top-0 right-0 p-4 opacity-5 pointer-events-none">
          <span class="material-symbols-outlined text-9xl">description</span>
        </div>
        <h3 class="font-headline text-xl font-bold text-on-surface border-l-4 border-primary pl-4">Deskripsi Pengaduan</h3>
        <p class="font-body text-base leading-relaxed text-on-surface-variant whitespace-pre-line">{{ $laporan->isi_laporan }}</p>
        <div class="pt-4 border-t border-outline-variant/10 grid grid-cols-1 md:grid-cols-2 gap-4">
          <div class="bg-surface-container p-4 rounded-xl">
            <p class="text-xs uppercase tracking-widest font-bold text-primary mb-2">Pelapor</p>
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded-lg bg-primary-container/20 flex items-center justify-center">
                <span class="material-symbols-outlined text-primary">person</span>
              </div>
              <div>
                <p class="font-bold text-on-surface text-sm">{{ $laporan->nama_pelapor }}</p>
                <p class="text-xs text-on-surface-variant">
                  NIM: {{ ($laporan->anonim === 'Ya' && !$isOwner) ? 'Disembunyikan' : ($laporan->user->nim ?? '-') }}
                </p>
              </div>
            </div>
          </div>
          <div class="bg-surface-container p-4 rounded-xl">
            <p class="text-xs uppercase tracking-widest font-bold text-primary mb-2">Kategori</p>
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded-lg bg-primary-container/20 flex items-center justify-center">
                <span class="material-symbols-outlined text-primary">category</span>
              </div>
              <div>
                <p class="font-bold text-on-surface text-sm">{{ $laporan->kategori->nama_kategori ?? 'Umum' }}</p>
                <p class="text-xs text-on-surface-variant">ID: #{{ $laporan->id_laporan }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Tanggapan Admin -->
      <div class="space-y-4">
        <h3 class="font-headline text-xl font-bold text-on-surface flex items-center gap-2">
          <span class="material-symbols-outlined text-primary" style="font-variation-settings:'FILL' 1">forum</span>
          Tanggapan Admin
          @if($tanggapan->count() > 0)
          <span class="text-sm font-normal text-on-surface-variant">({{ $tanggapan->count() }})</span>
          @endif
        </h3>

        @forelse($tanggapan as $t)
        <div class="bg-surface-container-lowest rounded-2xl p-5 border-l-4 border-primary border border-outline-variant/10 shadow-sm">
          <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-full bg-primary-container/20 flex items-center justify-center">
                <span class="material-symbols-outlined text-primary text-sm">manage_accounts</span>
              </div>
              <span class="font-bold text-sm text-primary">{{ $t->nama_lengkap }}</span>
              <span class="text-[10px] bg-primary-container/20 text-on-primary-container px-2 py-0.5 rounded-full font-bold uppercase">Admin</span>
            </div>
            <span class="text-xs text-on-surface-variant">{{ $t->created_at->format('d M Y, H:i') }}</span>
          </div>
          <p class="text-on-surface-variant leading-relaxed text-sm">{!! nl2br(e($t->tanggapan)) !!}</p>
        </div>
        @empty
        <div class="bg-surface-container-lowest rounded-2xl p-8 text-center border border-outline-variant/10">
          <span class="material-symbols-outlined text-5xl block mb-3 opacity-20">forum</span>
          <p class="text-on-surface-variant font-medium">Belum ada tanggapan dari admin.</p>
          <p class="text-on-surface-variant/60 text-sm mt-1">Laporan Anda sedang menunggu ditinjau.</p>
        </div>
        @endforelse
      </div>
    </div>

    <!-- Right: Status + Photos -->
    <div class="lg:col-span-4 space-y-6">

      <!-- Status Card -->
      <div class="bg-surface-container p-6 rounded-2xl border border-outline-variant/10">
        <h3 class="font-headline text-lg font-bold text-on-surface mb-4">Status Laporan</h3>
        <div class="flex flex-col gap-3">
          @foreach($steps as $step)
          @php
            $stepOrder = $statusOrder[$step['key']];
            $isDone   = $stepOrder < $currentOrder;
            $isActive = $step['key'] === $laporan->status;
          @endphp
          <div class="flex items-center gap-3 {{ $isDone ? 'opacity-60' : '' }}">
            <div class="w-9 h-9 rounded-full flex items-center justify-center flex-shrink-0
              {{ $isActive ? 'bg-primary text-on-primary' : ($isDone ? 'bg-primary-container/30 text-primary' : 'bg-surface-container-highest text-on-surface-variant/40') }}">
              <span class="material-symbols-outlined text-[18px]" style="font-variation-settings:'FILL' {{ ($isActive || $isDone) ? '1' : '0' }}">{{ $step['icon'] }}</span>
            </div>
            <div class="flex-1">
              <p class="text-sm font-bold {{ $isActive ? 'text-primary' : ($isDone ? 'text-on-surface-variant' : 'text-on-surface-variant/40') }}">
                {{ $step['label'] }}
              </p>
              @if($isActive)
              <p class="text-[10px] text-primary font-bold uppercase tracking-widest mt-0.5">Saat ini</p>
              @endif
            </div>
          </div>
          @endforeach
        </div>
      </div>

      <!-- Photos -->
      @if($foto->isNotEmpty())
      <div class="bg-surface-container-low p-5 rounded-2xl space-y-3">
        <h3 class="font-headline text-lg font-bold text-on-surface">Bukti Foto</h3>
        <div class="grid grid-cols-2 gap-3">
          @foreach($foto as $f)
          <a href="{{ Storage::url($f->path_file) }}" target="_blank"
            class="group relative aspect-square rounded-xl overflow-hidden border border-outline-variant/10">
            <img src="{{ Storage::url($f->path_file) }}" alt="Foto bukti"
              class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"/>
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-2">
              <span class="text-white text-[10px] font-medium flex items-center gap-1">
                <span class="material-symbols-outlined text-xs">zoom_in</span>Buka foto
              </span>
            </div>
          </a>
          @endforeach
        </div>
      </div>
      @else
      <div class="bg-surface-container-low p-5 rounded-2xl text-center text-on-surface-variant border border-outline-variant/10">
        <span class="material-symbols-outlined text-4xl block mb-2 opacity-20">image_not_supported</span>
        <p class="text-sm">Tidak ada foto bukti</p>
      </div>
      @endif

    </div>
  </div>

  <div class="h-4"></div>
</main>
@endsection