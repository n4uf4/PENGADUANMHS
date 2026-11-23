@extends('layouts.mahasiswa')

@section('title', 'Edit Laporan - Sistem Pengaduan')

@section('header')
<header class="fixed top-0 w-full z-50 bg-surface/80 backdrop-blur-md shadow-sm">
  <div class="flex items-center justify-between px-6 py-4 w-full max-w-4xl mx-auto">
    <div class="flex items-center gap-3">
      <a href="{{ route('mahasiswa.laporan.show', $laporan->id_laporan) }}" class="p-2 rounded-full hover:bg-surface-container transition-colors active:scale-95 group">
        <span class="material-symbols-outlined text-primary group-hover:-translate-x-1 transition-transform">arrow_back</span>
      </a>
      <div class="flex items-center gap-2">
        <span class="material-symbols-outlined text-primary text-2xl" style="font-variation-settings:'FILL' 1">bubble_chart</span>
        <h1 class="font-display font-bold text-xl text-primary">Sistem Pengaduan</h1>
      </div>
    </div>
    <span class="text-[10px] uppercase tracking-[0.2em] text-primary font-bold hidden sm:block">Edit Laporan</span>
  </div>
</header>
@endsection

@section('content')
<main class="pt-24 px-6 max-w-3xl mx-auto space-y-6">

  <!-- Header -->
  <div class="mb-2">
    <h2 class="font-display text-4xl font-bold text-on-background tracking-tight mb-2">Edit Laporan</h2>
    <p class="text-on-surface-variant font-body leading-relaxed">Perbarui judul, kategori, atau isi laporan sebelum diproses oleh admin.</p>
  </div>

  <!-- Alert Error -->
  @if($errors->any())
  <div class="flex items-start gap-3 p-4 rounded-2xl text-sm font-medium bg-error-container text-on-error-container">
    <span class="material-symbols-outlined">error</span>
    <div>
      @foreach($errors->all() as $err)
        <p>{{ $err }}</p>
      @endforeach
    </div>
  </div>
  @endif

  <!-- Form -->
  <section class="bg-surface-container-low p-8 rounded-3xl space-y-6 hover:shadow-lg transition-all duration-300">
    <form method="POST" action="{{ route('mahasiswa.laporan.update', $laporan->id_laporan) }}" id="editForm" class="space-y-6">
      @csrf
      @method('PUT')

      <!-- Kategori -->
      <div class="space-y-2">
        <label class="text-xs uppercase tracking-widest font-bold text-primary block">Kategori</label>
        <div class="relative">
          <select name="id_kategori" class="w-full appearance-none bg-surface-container-lowest border-none outline outline-1 outline-outline-variant/20 focus:outline-primary focus:ring-0 rounded-xl px-4 py-3 font-body text-on-surface transition-all">
            <option value="">-- Pilih Kategori --</option>
            @foreach($kategori as $cat)
            <option value="{{ $cat->id_kategori }}" @selected(old('id_kategori', $laporan->id_kategori) == $cat->id_kategori)>
              {{ $cat->nama_kategori }}
            </option>
            @endforeach
          </select>
          <span class="material-symbols-outlined absolute right-4 top-3.5 text-on-surface-variant pointer-events-none"></span>
        </div>
      </div>

      <!-- Judul -->
      <div class="space-y-2">
        <label class="text-xs uppercase tracking-widest font-bold text-primary block">Judul Laporan</label>
        <input type="text" name="judul" required maxlength="200"
          value="{{ old('judul', $laporan->judul) }}"
          class="w-full bg-surface-container-lowest border-none outline outline-1 outline-outline-variant/20 focus:outline-primary focus:ring-0 rounded-xl px-4 py-3 font-body text-on-surface transition-all"/>
      </div>

      <!-- Isi -->
      <div class="space-y-2">
        <label class="text-xs uppercase tracking-widest font-bold text-primary block">Isi Laporan</label>
        <textarea name="isi_laporan" rows="8" required maxlength="2000"
          class="w-full bg-surface-container-lowest border-none outline outline-1 outline-outline-variant/20 focus:outline-primary focus:ring-0 rounded-xl px-4 py-4 font-body text-on-surface transition-all resize-none">{{ old('isi_laporan', $laporan->isi_laporan) }}</textarea>
      </div>

      <!-- Actions -->
      <div class="flex flex-wrap gap-3 justify-end pt-2">
        <a href="{{ route('mahasiswa.laporan.show', $laporan->id_laporan) }}"
          class="px-6 py-3 rounded-xl bg-surface-container-lowest border border-outline-variant/20 text-primary font-bold hover:bg-surface-container-low transition-colors">
          Batal
        </a>
        <button type="submit" id="updateBtn"
          class="px-7 py-3 rounded-xl bg-primary text-on-primary font-bold shadow-lg shadow-primary/20 flex items-center gap-2 hover:bg-primary/90 active:scale-95 transition-all">
          <span class="material-symbols-outlined text-[20px]">save</span>
          Simpan Perubahan
        </button>
      </div>
    </form>
  </section>

  <!-- Info Card -->
  <div class="bg-primary-container/10 border border-primary/10 p-5 rounded-2xl flex items-start gap-3">
    <span class="material-symbols-outlined text-primary mt-0.5">info</span>
    <div>
      <p class="font-bold text-sm text-on-surface">Laporan hanya dapat diedit saat berstatus "Menunggu"</p>
      <p class="text-xs text-on-surface-variant mt-1">Setelah admin mulai memproses laporan, Anda tidak dapat mengubahnya lagi.</p>
    </div>
  </div>
</main>
@endsection

@push('scripts')
<script>
  document.getElementById('editForm')?.addEventListener('submit', () => {
    const btn = document.getElementById('updateBtn');
    setTimeout(() => {
      btn.innerHTML = '<span class="material-symbols-outlined animate-spin">progress_activity</span> Menyimpan...';
      btn.disabled = true;
    }, 0);
  });

  document.querySelectorAll('input, select, textarea').forEach(el => {
    el.addEventListener('focus', () => el.closest('.bg-surface-container-low')?.classList.add('ring-1', 'ring-primary/20'));
    el.addEventListener('blur',  () => el.closest('.bg-surface-container-low')?.classList.remove('ring-1', 'ring-primary/20'));
  });
</script>
@endpush