@extends('layouts.admin')

@section('title', 'Arsip Laporan - Admin | Sistem Pengaduan')

@section('content')
<div class="mt-20 p-6 md:p-8 max-w-7xl mx-auto w-full space-y-8">

  <!-- Header -->
  <section class="flex flex-col md:flex-row md:items-end justify-between gap-6">
    <div>
      <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 text-primary font-medium text-sm hover:underline w-fit mb-3 group">
        <span class="material-symbols-outlined text-sm group-hover:-translate-x-1 transition-transform">arrow_back</span>Dashboard
      </a>
      <h2 class="font-headline text-4xl md:text-5xl font-bold text-on-background tracking-tighter">
        Arsip <span class="text-primary">Laporan</span>
      </h2>
      <p class="text-on-surface-variant mt-2 max-w-md font-body">
        Simpan laporan selesai ke arsip dan pulihkan kapan pun diperlukan.
      </p>
    </div>
    <div class="bg-surface-container-low p-4 rounded-2xl border border-outline-variant/10 text-center min-w-[120px]">
      <p class="text-xs uppercase tracking-widest font-bold text-on-surface-variant">Total Arsip</p>
      <p class="font-headline text-4xl font-bold text-on-background mt-1">{{ $arsip->count() }}</p>
    </div>
  </section>

  <!-- Alert -->
  @if(session('status'))
  <div class="flex items-center gap-3 p-4 rounded-2xl text-sm font-medium bg-primary-container/20 text-on-primary-container">
    <span class="material-symbols-outlined">check_circle</span>
    {{ session('status') }}
  </div>
  @endif
  @if($errors->any())
  <div class="flex items-center gap-3 p-4 rounded-2xl text-sm font-medium bg-error-container text-on-error-container">
    <span class="material-symbols-outlined">error</span>
    {{ $errors->first() }}
  </div>
  @endif

  <!-- Grid: Archive Form + List -->
  <section class="grid grid-cols-1 lg:grid-cols-5 gap-6">

    <!-- Archive Form -->
    <div class="lg:col-span-2 bg-surface-container-lowest rounded-[2rem] p-6 border border-outline-variant/10 shadow-sm space-y-5 h-fit">
      <div class="flex items-center gap-3">
        <div class="w-12 h-12 rounded-xl bg-primary-container/20 flex items-center justify-center">
          <span class="material-symbols-outlined text-primary" style="font-variation-settings:'FILL' 1">archive</span>
        </div>
        <h2 class="font-headline text-xl font-bold">Arsipkan Laporan</h2>
      </div>
      <form method="POST" action="{{ route('admin.arsip.store') }}" class="space-y-4">
        @csrf
        <div class="space-y-2">
          <label class="text-xs uppercase tracking-widest font-bold text-primary block">Pilih Laporan</label>
          <div class="relative">
            <select name="id_laporan" required
              class="w-full appearance-none bg-surface-container-low border-none rounded-2xl px-4 py-3 focus:ring-2 focus:ring-primary text-on-surface">
              <option value="">-- Pilih Laporan --</option>
              @foreach($laporanAktif as $l)
              <option value="{{ $l->id_laporan }}" @selected(old('id_laporan') == $l->id_laporan)>{{ $l->judul }}</option>
              @endforeach
            </select>
            <span class="material-symbols-outlined absolute right-3 top-3.5 text-on-surface-variant pointer-events-none"></span>
          </div>
        </div>
        <div class="space-y-2">
          <label class="text-xs uppercase tracking-widest font-bold text-primary block">Keterangan</label>
          <textarea name="keterangan" rows="4" maxlength="500" placeholder="Catatan mengapa laporan diarsipkan..."
            class="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 focus:ring-2 focus:ring-primary text-on-surface resize-none placeholder:text-on-surface-variant/40">{{ old('keterangan') }}</textarea>
        </div>
        <div class="space-y-2">
        <label class="text-xs uppercase tracking-widest font-bold text-primary block">Pesan untuk Pelapor <span class="normal-case font-normal text-on-surface-variant">(opsional)</span></label>
        <textarea name="pesan_pelapor" rows="2" maxlength="300" placeholder="Contoh: Kasus ini kami simpan sebagai rujukan penanganan serupa."
            class="w-full bg-surface-container-low border-none rounded-2xl px-4 py-3 focus:ring-2 focus:ring-primary text-on-surface resize-none placeholder:text-on-surface-variant/40">{{ old('pesan_pelapor') }}</textarea>
        <p class="text-[11px] text-on-surface-variant">Pesan ini dikirim ke mahasiswa. Keterangan di atas hanya untuk catatan admin.</p>
        </div>
        <button type="submit"
          class="w-full px-6 py-3 rounded-xl bg-primary text-on-primary font-bold shadow-lg shadow-primary/20 flex items-center justify-center gap-2 hover:bg-primary/90 active:scale-95 transition-all">
          <span class="material-symbols-outlined">archive</span>
          Arsipkan
        </button>
      </form>
    </div>

    <!-- Archive List -->
    <div class="lg:col-span-3 space-y-4">
      <h2 class="font-headline text-xl font-bold">Daftar Arsip <span class="text-on-surface-variant text-base font-normal">({{ $arsip->count() }})</span></h2>

      @forelse($arsip as $a)
      <div class="bg-surface-container-lowest rounded-2xl p-5 border border-outline-variant/10 shadow-sm hover:shadow-md transition-all">
        <div class="flex items-start justify-between gap-4">
          <div class="flex gap-4 flex-1 min-w-0">
            <div class="w-10 h-10 rounded-xl bg-surface-container flex items-center justify-center flex-shrink-0">
              <span class="material-symbols-outlined text-on-surface-variant" style="font-variation-settings:'FILL' 1">description</span>
            </div>
            <div class="min-w-0">
              <div class="flex flex-wrap items-center gap-2 mb-1">
                <span class="text-[10px] font-bold uppercase tracking-widest text-primary bg-primary/5 px-2 py-0.5 rounded-full">
                  {{ $a->nama_kategori ?? 'Umum' }}
                </span>
              </div>
              <p class="font-bold text-on-surface truncate">{{ $a->judul }}</p>
              <p class="text-sm text-on-surface-variant mt-0.5">
                Pelapor: {{ $a->nama_pelapor }}
              </p>
              <p class="text-xs text-on-surface-variant/60 mt-0.5">
                Diarsipkan oleh <strong>{{ $a->nama_admin }}</strong>
                • {{ \Illuminate\Support\Carbon::parse($a->created_at)->format('d M Y, H:i') }}
              </p>
              @if(!empty($a->keterangan))
              <p class="text-xs text-on-surface-variant/70 mt-1.5 bg-surface-container px-3 py-1.5 rounded-lg italic">
                "{{ $a->keterangan }}"
              </p>
              @endif
            </div>
          </div>
          <form method="POST" action="{{ route('admin.arsip.destroy', $a->id_arsip) }}"
            onsubmit="return confirm('Pulihkan laporan ini dari arsip?')">
            @csrf
            @method('DELETE')
            <button type="submit"
              class="flex items-center gap-1.5 px-3 py-2 rounded-xl bg-surface-container text-primary font-bold text-sm hover:bg-primary-container/20 transition-colors whitespace-nowrap flex-shrink-0">
              <span class="material-symbols-outlined text-[16px]">restore</span>
              Pulihkan
            </button>
          </form>
        </div>
      </div>
      @empty
      <div class="bg-surface-container-lowest rounded-3xl p-10 text-center border border-outline-variant/10">
        <span class="material-symbols-outlined text-6xl block mb-4 opacity-20">archive</span>
        <h3 class="font-headline text-xl font-bold mb-2">Arsip Kosong</h3>
        <p class="text-on-surface-variant text-sm">Belum ada laporan yang diarsipkan.</p>
      </div>
      @endforelse
    </div>
  </section>

  <div class="h-8"></div>
</div>
@endsection