@extends('layouts.admin')

@section('title', 'Detail Laporan #' . $laporan->id_laporan . ' - Admin')

@section('content')
<div class="mt-20 p-6 md:p-10 max-w-7xl mx-auto w-full space-y-8">

  <!-- Alert -->
  @if(session('status'))
  <div class="flex items-center gap-3 p-4 rounded-xl font-medium text-sm bg-primary-container/20 text-on-primary-container">
    <span class="material-symbols-outlined">check_circle</span>
    {{ session('status') }}
  </div>
  @endif
  @if($errors->any())
  <div class="flex items-center gap-3 p-4 rounded-xl font-medium text-sm bg-error-container text-on-error-container">
    <span class="material-symbols-outlined">error</span>
    {{ $errors->first() }}
  </div>
  @endif

  <!-- Back + Title -->
  <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
    <div class="space-y-2">
      <a href="{{ route('admin.laporan.index') }}" class="flex items-center gap-2 text-primary font-medium hover:underline group w-fit">
        <span class="material-symbols-outlined text-sm group-hover:-translate-x-1 transition-transform">arrow_back</span>
        Kembali ke Daftar
      </a>
      <h2 class="font-headline text-3xl md:text-4xl font-bold text-on-background tracking-tighter">
        {{ $laporan->judul }}
      </h2>
      <div class="flex flex-wrap gap-3 items-center">
        <span class="bg-primary-container/20 text-on-primary-container px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest">
          {{ $laporan->kategori->nama_kategori ?? 'Umum' }}
        </span>
        <span class="{{ $laporan->admin_badge_class }} px-3 py-1 rounded-full text-xs font-bold uppercase">
          {{ $laporan->status }}
        </span>
        <span class="text-on-surface-variant text-sm flex items-center gap-1">
          <span class="material-symbols-outlined text-sm">calendar_today</span>
          {{ $laporan->created_at->format('d F Y, H:i') }} WIB
        </span>
      </div>
    </div>
    <div class="flex gap-3">
      <form method="POST" action="{{ route('admin.laporan.destroy', $laporan->id_laporan) }}"
        onsubmit="return confirm('Yakin hapus laporan ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" title="Hapus"
          class="p-3 bg-surface-container-low text-error hover:bg-error-container hover:text-on-error-container transition-colors rounded-xl shadow-sm active:scale-95">
          <span class="material-symbols-outlined">delete</span>
        </button>
      </form>
      <form method="POST" action="{{ route('admin.arsip.store') }}">
        @csrf
        <input type="hidden" name="id_laporan" value="{{ $laporan->id_laporan }}">
        <button type="submit" title="Arsipkan"
          class="p-3 bg-surface-container-low text-on-surface-variant hover:bg-surface-container-high transition-colors rounded-xl shadow-sm active:scale-95">
          <span class="material-symbols-outlined">archive</span>
        </button>
      </form>
    </div>
  </div>

  <!-- Bento Grid -->
  <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

    <!-- Left: Details + Response -->
    <div class="lg:col-span-8 space-y-8">

      <!-- Description Card -->
      <div class="bg-surface-container-low p-8 rounded-2xl space-y-6 relative overflow-hidden">
        <div class="absolute top-0 right-0 p-4 opacity-5 pointer-events-none">
          <span class="material-symbols-outlined text-9xl">description</span>
        </div>
        <h3 class="font-headline text-xl font-bold text-on-surface border-l-4 border-primary pl-4">Deskripsi Pengaduan</h3>
        <p class="font-body text-lg leading-relaxed text-on-surface-variant">{!! nl2br(e($laporan->isi_laporan)) !!}</p>
        <div class="pt-6 border-t border-outline-variant/30 grid grid-cols-1 md:grid-cols-2 gap-8">
          <!-- Pelapor -->
          <div class="space-y-4">
            <h4 class="font-headline text-sm font-bold text-primary uppercase tracking-widest">Informasi Pelapor</h4>
            <div class="flex items-center gap-4 bg-surface-container p-4 rounded-xl">
              <div class="w-12 h-12 rounded-lg bg-primary-container/20 flex items-center justify-center">
                <span class="material-symbols-outlined text-primary">person</span>
              </div>
              <div>
                <p class="font-bold text-on-surface">{{ $laporan->nama_pelapor }}</p>
                @if($laporan->anonim !== 'Ya')
                <p class="text-sm text-on-surface-variant">{{ $laporan->user->no_hp ?? '-' }}</p>
                @endif
                <div class="flex gap-2 mt-1">
                  @if($laporan->anonim === 'Ya')
                  <span class="text-[10px] bg-surface-container-highest px-2 py-0.5 rounded font-bold uppercase text-on-surface-variant">Anonim</span>
                  @endif
                  @if($laporan->privat === 'Ya')
                  <span class="text-[10px] bg-secondary/10 text-secondary px-2 py-0.5 rounded font-bold uppercase flex items-center gap-1">
                    <span class="material-symbols-outlined text-xs">lock</span>Privat
                  </span>
                  @endif
                </div>
              </div>
            </div>
          </div>
          <!-- Kategori -->
          <div class="space-y-4">
            <h4 class="font-headline text-sm font-bold text-primary uppercase tracking-widest">Kategori</h4>
            <div class="flex items-center gap-4 bg-surface-container p-4 rounded-xl">
              <span class="material-symbols-outlined text-primary text-3xl">category</span>
              <div>
                <p class="font-bold text-on-surface">{{ $laporan->kategori->nama_kategori ?? 'Umum' }}</p>
                <p class="text-sm text-on-surface-variant">ID Laporan: #{{ $laporan->id_laporan }}</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Tanggapan History -->
      @if($tanggapan->count() > 0)
      <div class="bg-surface-container-low p-8 rounded-2xl space-y-4">
        <h3 class="font-headline text-xl font-bold text-on-surface">Riwayat Tanggapan</h3>
        <div class="space-y-4">
          @foreach($tanggapan as $t)
          <div class="bg-surface-container p-5 rounded-xl border-l-4 border-primary">
            <div class="flex items-center justify-between mb-2">
              <span class="font-bold text-sm text-primary">{{ $t->nama_lengkap }}</span>
              <span class="text-xs text-on-surface-variant">{{ $t->created_at->format('d M Y, H:i') }}</span>
            </div>
            <p class="text-on-surface-variant leading-relaxed">{!! nl2br(e($t->tanggapan)) !!}</p>
          </div>
          @endforeach
        </div>
      </div>
      @endif

      <!-- Response Form -->
      <div class="bg-surface-container-lowest p-8 rounded-2xl shadow-sm space-y-6">
        <h3 class="font-headline text-xl font-bold text-on-surface">Kirim Tanggapan Resmi</h3>
        <form method="POST" action="{{ route('admin.laporan.tanggapan', $laporan->id_laporan) }}" class="space-y-4">
          @csrf
          <div>
            <label class="block text-sm font-medium text-on-surface-variant mb-2" for="tanggapan">Berikan tanggapan atau instruksi tindak lanjut:</label>
            <textarea id="tanggapan" name="tanggapan" rows="6" required maxlength="2000"
              placeholder="Tuliskan pesan konfirmasi atau penyelesaian di sini..."
              class="w-full bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-primary text-on-surface p-4 transition-all resize-none">{{ old('tanggapan') }}</textarea>
          </div>
          <div class="flex justify-end gap-4">
            <button type="reset" class="px-6 py-3 font-bold text-primary hover:bg-primary-container/10 rounded-xl transition-all">Reset</button>
            <button type="submit" class="px-8 py-3 font-bold bg-primary text-on-primary rounded-xl shadow-lg shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all flex items-center gap-2">
              <span class="material-symbols-outlined">send</span> Kirim Tanggapan
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Right: Status + Photos -->
    <div class="lg:col-span-4 space-y-8">

      <!-- Status Management -->
      <div class="bg-surface-container p-8 rounded-2xl space-y-6">
        <h3 class="font-headline text-xl font-bold text-on-surface">Kelola Status</h3>
        <form method="POST" action="{{ route('admin.laporan.status', $laporan->id_laporan) }}" class="space-y-4">
          @csrf
          @method('PATCH')
          <div class="relative">
            <label class="block text-xs font-bold text-primary uppercase tracking-widest mb-2">Status Saat Ini</label>
            <select name="status" id="statusSelect"
              class="w-full bg-surface-container-lowest border-2 border-outline-variant/30 rounded-xl px-4 py-3 font-bold text-on-surface appearance-none focus:border-primary transition-all">
              <option value="Menunggu" @selected($laporan->status === 'Menunggu')>⏳ Menunggu</option>
              <option value="Diproses" @selected($laporan->status === 'Diproses')>🔄 Diproses</option>
              <option value="Selesai"  @selected($laporan->status === 'Selesai')>✅ Selesai</option>
            </select>
            <div class="absolute right-4 bottom-3.5 pointer-events-none text-on-surface-variant">
              <span class="material-symbols-outlined"></span>
            </div>
          </div>
          <p class="text-xs text-on-surface-variant leading-relaxed">
            <span class="font-bold text-on-surface">Catatan:</span> Mengubah ke "Selesai" akan menutup laporan ini.
          </p>
          <button type="submit" class="w-full py-3 font-bold bg-primary text-on-primary rounded-xl shadow-lg shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all">
            Perbarui Status
          </button>
        </form>
      </div>

      <!-- Photos -->
      @if($foto->isNotEmpty())
      <div class="bg-surface-container-low p-6 rounded-2xl space-y-4">
        <h3 class="font-headline text-lg font-bold text-on-surface">Bukti Foto</h3>
        <div class="grid grid-cols-2 gap-3">
          @foreach($foto as $f)
          <a href="{{ Storage::url($f->path_file) }}" target="_blank" class="group relative aspect-square rounded-xl overflow-hidden">
            <img src="{{ Storage::url($f->path_file) }}" alt="Foto bukti" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"/>
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-2">
              <span class="text-white text-[10px] font-medium">Buka foto</span>
            </div>
          </a>
          @endforeach
        </div>
      </div>
      @else
      <div class="bg-surface-container-low p-6 rounded-2xl text-center text-on-surface-variant">
        <span class="material-symbols-outlined text-4xl block mb-2 opacity-30">image_not_supported</span>
        <p class="text-sm">Tidak ada foto bukti</p>
      </div>
      @endif
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  const statusSelect = document.getElementById('statusSelect');
  const colors = { Menunggu: '#ba1a1a', Diproses: '#0059bb', Selesai: '#006d32' };
  const paint = () => { if (statusSelect) statusSelect.style.color = colors[statusSelect.value] || ''; };
  statusSelect?.addEventListener('change', paint);
  paint();
</script>
@endpush