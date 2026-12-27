@extends('layouts.mahasiswa')

@section('title', 'Dashboard - Sistem Pengaduan Mahasiswa')

@push('styles')
<style>
  .bento-grid { display: grid; grid-template-columns: repeat(12, 1fr); gap: 1.25rem; }
  .stat-card { transition: transform 0.2s ease, box-shadow 0.2s ease; }
  .stat-card:hover { transform: translateY(-2px); }
  .recent-item { transition: background 0.15s ease; }
</style>
@endpush

@section('content')
<main class="relative z-10 max-w-6xl mx-auto px-6 pt-24 pb-4 space-y-8">

  <!-- Hero Header -->
  <section class="flex flex-col md:flex-row md:items-end justify-between gap-6">
    <div>
      <div class="flex items-center gap-2 text-primary text-xs font-bold uppercase tracking-[0.2em] mb-2">
        <span class="w-2 h-2 rounded-full bg-primary-container animate-pulse"></span>
        Mahasiswa
      </div>
      <h2 class="font-headline text-4xl md:text-5xl font-bold tracking-tight">
        Selamat datang, <span class="text-primary">{{ auth()->user()->nama_lengkap }}</span>
      </h2>
      <p class="text-on-surface-variant mt-3 max-w-2xl text-base leading-relaxed">
        Pantau status laporan, kirim pengaduan baru, dan cek riwayat penyelesaian dalam satu tempat.
      </p>
    </div>
    <div class="flex gap-3 flex-wrap">
      <a href="{{ route('mahasiswa.laporan.create') }}"
        class="px-6 py-3 rounded-xl bg-primary text-on-primary font-bold shadow-lg shadow-primary/20 flex items-center gap-2 hover:bg-primary/90 active:scale-95 transition-all">
        <span class="material-symbols-outlined text-[20px]">add</span> Buat Laporan
      </a>
      <a href="{{ route('mahasiswa.laporan.index') }}"
        class="px-6 py-3 rounded-xl bg-surface-container-lowest border border-outline-variant/20 text-primary font-bold flex items-center gap-2 hover:bg-surface-container-low active:scale-95 transition-all">
        <span class="material-symbols-outlined text-[20px]">history</span> Riwayat
      </a>
    </div>
  </section>

  <!-- Stats Bento -->
  <section class="bento-grid">
    <div class="col-span-6 md:col-span-3 bg-surface-container-lowest p-6 rounded-3xl border border-outline-variant/10 shadow-sm stat-card">
      <p class="text-xs uppercase tracking-widest text-on-surface-variant font-bold">Total</p>
      <div class="mt-4 flex items-end justify-between">
        <div>
          <h3 class="font-headline text-5xl font-bold text-on-background">{{ $total }}</h3>
          <p class="text-sm text-on-surface-variant mt-1">Laporan terkirim</p>
        </div>
        <span class="material-symbols-outlined text-4xl text-primary opacity-30">description</span>
      </div>
    </div>
    <div class="col-span-6 md:col-span-3 bg-error-container/25 p-6 rounded-3xl border border-outline-variant/10 stat-card">
      <p class="text-xs uppercase tracking-widest text-error font-bold">Menunggu</p>
      <div class="mt-4 flex items-end justify-between">
        <div>
          <h3 class="font-headline text-5xl font-bold text-on-background">{{ $menunggu }}</h3>
          <p class="text-sm text-on-surface-variant mt-1">Perlu tindak lanjut</p>
        </div>
        <span class="material-symbols-outlined text-4xl text-error opacity-40">schedule</span>
      </div>
    </div>
    <div class="col-span-6 md:col-span-3 bg-surface-container-low p-6 rounded-3xl border border-outline-variant/10 stat-card">
      <p class="text-xs uppercase tracking-widest text-secondary font-bold">Diproses</p>
      <div class="mt-4 flex items-end justify-between">
        <div>
          <h3 class="font-headline text-5xl font-bold text-on-background">{{ $diproses }}</h3>
          <p class="text-sm text-on-surface-variant mt-1">Sedang ditangani</p>
        </div>
        <span class="material-symbols-outlined text-4xl text-secondary opacity-40">pending_actions</span>
      </div>
    </div>
    <div class="col-span-6 md:col-span-3 bg-primary text-on-primary p-6 rounded-3xl shadow-xl shadow-primary/20 stat-card">
      <p class="text-xs uppercase tracking-widest text-on-primary/70 font-bold">Selesai</p>
      <div class="mt-4 flex items-end justify-between">
        <div>
          <h3 class="font-headline text-5xl font-bold">{{ $selesai }}</h3>
          <p class="text-sm text-on-primary/75 mt-1">Sudah diselesaikan</p>
        </div>
        <span class="material-symbols-outlined text-4xl text-on-primary opacity-40">check_circle</span>
      </div>
    </div>
  </section>

  <!-- Recent + Quick Actions -->
  <section class="grid grid-cols-12 gap-6">
    <!-- Recent Reports -->
    <div class="col-span-12 lg:col-span-7 space-y-4">
      <div class="flex items-center justify-between">
        <h2 class="font-headline text-2xl font-bold">Laporan Terbaru</h2>
        <a href="{{ route('mahasiswa.laporan.index') }}" class="text-primary text-sm font-bold hover:underline flex items-center gap-1">
          Lihat semua <span class="material-symbols-outlined text-sm">arrow_forward</span>
        </a>
      </div>
      <div class="bg-surface-container-lowest rounded-3xl border border-outline-variant/10 divide-y divide-outline-variant/10 overflow-hidden">
        @forelse($recent as $r)
        <div class="p-5 flex items-start gap-4 hover:bg-surface-container-low transition-colors recent-item">
          <div class="w-12 h-12 rounded-2xl bg-primary/10 flex items-center justify-center text-primary flex-shrink-0">
            <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1">description</span>
          </div>
          <div class="flex-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2 mb-1.5">
              <span class="text-[10px] font-bold uppercase tracking-widest text-primary bg-primary/5 px-2 py-0.5 rounded-full">
                {{ $r->kategori->nama_kategori ?? 'Umum' }}
              </span>
            <span class="text-[10px] font-bold uppercase tracking-widest px-2 py-0.5 rounded-full {{ $r->admin_badge_class }}">
                {{ $r->status }}
            </span>
            </div>
            <h3 class="font-headline font-bold text-lg truncate">{{ $r->judul }}</h3>
            <p class="text-sm text-on-surface-variant mt-1">{{ $r->created_at->format('d M Y, H:i') }}</p>
          </div>
          <a href="{{ route('mahasiswa.laporan.show', $r->id_laporan) }}"
            class="text-primary font-bold text-sm whitespace-nowrap hover:underline flex items-center gap-1">
            Detail <span class="material-symbols-outlined text-sm">chevron_right</span>
          </a>
        </div>
        @empty
        <div class="p-10 text-center text-on-surface-variant">
          <span class="material-symbols-outlined text-5xl block mb-3 opacity-20">inbox</span>
          <p class="font-medium">Belum ada laporan.</p>
          <a href="{{ route('mahasiswa.laporan.create') }}" class="mt-4 inline-block text-primary font-bold text-sm hover:underline">
            Buat laporan pertama Anda →
          </a>
        </div>
        @endforelse
      </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-span-12 lg:col-span-5 space-y-4">
      <h2 class="font-headline text-2xl font-bold">Aksi Cepat</h2>
      <div class="bg-surface-container p-4 rounded-3xl border border-outline-variant/10 space-y-3">
        <a href="{{ route('mahasiswa.laporan.create') }}"
          class="flex items-center gap-4 p-4 rounded-2xl bg-surface-container-lowest hover:bg-primary-container/10 transition-colors group">
          <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center group-hover:scale-110 transition-transform">
            <span class="material-symbols-outlined text-primary" style="font-variation-settings:'FILL' 1">add_circle</span>
          </div>
          <div>
            <p class="font-bold text-sm text-on-surface">Buat Laporan Baru</p>
            <p class="text-xs text-on-surface-variant mt-0.5">Kirim aduan atau aspirasi</p>
          </div>
          <span class="material-symbols-outlined text-on-surface-variant/40 ml-auto">chevron_right</span>
        </a>
        <a href="{{ route('mahasiswa.laporan.index') }}"
          class="flex items-center gap-4 p-4 rounded-2xl bg-surface-container-lowest hover:bg-primary-container/10 transition-colors group">
          <div class="w-12 h-12 rounded-xl bg-secondary/10 flex items-center justify-center group-hover:scale-110 transition-transform">
            <span class="material-symbols-outlined text-secondary" style="font-variation-settings:'FILL' 1">history</span>
          </div>
          <div>
            <p class="font-bold text-sm text-on-surface">Riwayat Laporan</p>
            <p class="text-xs text-on-surface-variant mt-0.5">Lihat status dan detail</p>
          </div>
          <span class="material-symbols-outlined text-on-surface-variant/40 ml-auto">chevron_right</span>
        </a>
      </div>

      <!-- Info Card -->
      @if($menunggu > 0)
      <div class="bg-error-container/20 border border-error/10 p-5 rounded-2xl flex items-start gap-3">
        <span class="material-symbols-outlined text-error mt-0.5">info</span>
        <div>
          <p class="font-bold text-sm text-on-surface">Ada {{ $menunggu }} laporan menunggu</p>
          <p class="text-xs text-on-surface-variant mt-1">Laporan Anda sedang menunggu ditinjau oleh admin.</p>
        </div>
      </div>
      @else
      <div class="bg-primary-container/10 border border-primary/10 p-5 rounded-2xl flex items-start gap-3">
        <span class="material-symbols-outlined text-primary mt-0.5">tips_and_updates</span>
        <div>
          <p class="font-bold text-sm text-on-surface">Semua laporan tertangani</p>
          <p class="text-xs text-on-surface-variant mt-1">Tidak ada laporan yang perlu perhatian segera.</p>
        </div>
      </div>
      @endif
    </div>
  </section>

<!-- Public Community Feed -->
<section class="space-y-4 pb-8">

    <!-- Header -->
    <div class="flex items-center justify-between gap-4">
        <div>
            <h2 class="font-headline text-2xl font-bold">Laporan Komunitas</h2>
            <p class="text-sm text-on-surface-variant mt-1">
                Lihat laporan publik dari mahasiswa lain yang tidak ditandai privat.
            </p>
        </div>

        <span class="text-xs font-bold uppercase tracking-widest text-primary bg-primary/5 px-3 py-1 rounded-full">
            Publik
        </span>
    </div>

    <!-- Grid Laporan -->
    <div class="columns-1 md:columns-2 gap-4">

        @forelse($publicReports as $p)

            @php
                $jumlahFoto = $p->foto->count();
                $fotoUtama = $p->foto->first();
            @endphp

            <article class="break-inside-avoid mb-4 bg-surface-container-lowest rounded-3xl border border-outline-variant/10 overflow-hidden hover:shadow-md transition-all">

                <!-- Foto Bukti -->
                @if($fotoUtama)
                    <div class="relative">
                        <img src="{{ asset('storage/' . $fotoUtama->path_file) }}"
                             alt="Foto bukti {{ $p->judul }}"
                             loading="lazy"
                             class="h-48 w-full object-cover">

                        <!-- Jumlah Foto -->
                        @if($jumlahFoto > 1)
                            <span class="absolute bottom-3 right-3 rounded-full bg-black/60 backdrop-blur-sm px-3 py-1 text-xs font-bold text-white flex items-center gap-1">
                                <span class="material-symbols-outlined text-sm">photo_library</span>
                                +{{ $jumlahFoto - 1 }} foto
                            </span>
                        @endif
                    </div>
                @endif

                <!-- Konten Card -->
                <div class="p-5 space-y-4">

                    <!-- Kategori, Judul dan Status -->
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-11 h-11 rounded-2xl bg-primary-container/15 flex items-center justify-center text-primary flex-shrink-0">
                                <span class="material-symbols-outlined text-[20px]" style="font-variation-settings:'FILL' 1">
                                    groups
                                </span>
                            </div>

                            <div class="min-w-0">
                                <p class="text-xs font-bold uppercase tracking-widest text-primary truncate">
                                    {{ $p->kategori->nama_kategori ?? 'Umum' }}
                                </p>

                                <h3 class="font-headline text-lg font-bold text-on-surface leading-snug">
                                    {{ $p->judul }}
                                </h3>
                            </div>
                        </div>

                        <span class="text-[10px] font-bold uppercase tracking-widest px-2 py-1 rounded-full flex-shrink-0 {{ $p->admin_badge_class }}">
                        {{ $p->status }}
                        </span>
                    </div>

                    <!-- Isi Laporan -->
                    <p class="text-sm text-on-surface-variant leading-relaxed">
                        {{ \Illuminate\Support\Str::limit($p->isi_laporan, 110) }}
                    </p>

                    <!-- Informasi Pelapor -->
                    <div class="flex flex-wrap items-center gap-2 text-xs text-on-surface-variant">

                        @if($p->anonim === 'Ya')
                            <span class="bg-surface-container-highest px-2 py-1 rounded-full font-bold uppercase">
                                Anonim
                            </span>
                        @else
                            <span class="bg-surface-container-highest px-2 py-1 rounded-full font-bold">
                                {{ $p->nama_pelapor }}
                            </span>
                        @endif

                        <span>
                            {{ $p->created_at->format('d M Y, H:i') }}
                        </span>
                    </div>

                    <!-- Tombol Detail -->
                    <div class="flex items-center justify-between gap-3 pt-2 border-t border-outline-variant/10">
                        <span class="text-xs text-on-surface-variant">
                            Laporan publik
                        </span>

                        <a href="{{ route('mahasiswa.laporan.show', $p->id_laporan) }}"
                           class="text-primary text-sm font-bold hover:underline flex items-center gap-1">

                            Lihat detail

                            <span class="material-symbols-outlined text-sm">
                                arrow_forward
                            </span>
                        </a>
                    </div>

                </div>
            </article>

        @empty

            <!-- Empty State -->
            <div class="[column-span:all] bg-surface-container-lowest rounded-3xl border border-outline-variant/10 p-10 text-center text-on-surface-variant">

                <span class="material-symbols-outlined text-5xl block mb-3 opacity-20">
                    forum
                </span>

                <p class="font-medium">
                    Belum ada laporan publik yang bisa dilihat.
                </p>

                <p class="text-sm mt-1">
                    Saat mahasiswa lain membuat laporan non-privat,
                    laporan tersebut akan tampil di sini.
                </p>

            </div>

        @endforelse

    </div>
</section>
</main>
@endsection