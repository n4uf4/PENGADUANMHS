@extends('layouts.mahasiswa')

@section('title', 'Notifikasi - Sistem Pengaduan')

@section('content')
<main class="pt-24 px-6 max-w-3xl mx-auto space-y-6">

  <section>
    <a href="{{ route('mahasiswa.dashboard') }}" class="flex items-center gap-2 text-primary font-medium hover:underline w-fit text-sm mb-4 group">
      <span class="material-symbols-outlined text-sm group-hover:-translate-x-1 transition-transform">arrow_back</span>
      Kembali ke Dashboard
    </a>
    <h2 class="font-display text-4xl font-bold tracking-tight text-on-surface mb-2">Notifikasi</h2>
    <p class="text-on-surface-variant font-body text-base leading-relaxed">
      Kabar terbaru tentang laporan Anda: perubahan status, tanggapan admin, dan pengarsipan.
    </p>
  </section>

  <div class="space-y-3">
    @forelse($notifikasi as $n)
    @php $baru = is_null($n->dibaca_at); @endphp
    <div class="rounded-2xl p-5 border flex items-start gap-4
      {{ $baru ? 'bg-primary-container/10 border-primary/20' : 'bg-surface-container-lowest border-outline-variant/10' }}">
      <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0
        {{ $baru ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface-variant' }}">
        <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1">{{ $n->icon }}</span>
      </div>
      <div class="flex-1 min-w-0">
        <div class="flex items-center gap-2 flex-wrap">
          <h3 class="font-headline font-bold text-on-surface">{{ $n->judul }}</h3>
          @if($baru)
          <span class="text-[10px] font-bold uppercase tracking-widest bg-error text-on-error px-2 py-0.5 rounded-full">Baru</span>
          @endif
        </div>
        <p class="text-sm text-on-surface-variant mt-1 leading-relaxed">{{ $n->pesan }}</p>
        <div class="flex items-center gap-4 mt-3 text-xs text-on-surface-variant/70">
          <span>{{ $n->created_at->format('d M Y, H:i') }}</span>
          @if($n->id_laporan)
          <a href="{{ route('mahasiswa.laporan.show', $n->id_laporan) }}" class="text-primary font-bold hover:underline flex items-center gap-1">
            Lihat laporan <span class="material-symbols-outlined text-sm">arrow_forward</span>
          </a>
          @endif
        </div>
      </div>
    </div>
    @empty
    <div class="flex flex-col items-center justify-center py-20 text-center bg-surface-container-lowest rounded-3xl border border-outline-variant/10">
      <div class="w-20 h-20 rounded-full bg-surface-container flex items-center justify-center mb-5">
        <span class="material-symbols-outlined text-4xl text-on-surface-variant/30">mail</span>
      </div>
      <h3 class="font-display text-xl font-bold mb-2">Belum ada notifikasi</h3>
      <p class="text-on-surface-variant text-sm max-w-xs">Kabar tentang laporan Anda akan muncul di sini.</p>
    </div>
    @endforelse
  </div>

  @if($notifikasi->hasPages())
  <div class="pb-4">{{ $notifikasi->links() }}</div>
  @endif
</main>
@endsection