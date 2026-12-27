@extends('layouts.admin')

@section('title', 'Dashboard Admin - Sistem Pengaduan')

@push('styles')
<style>
  .bento-grid { display: grid; grid-template-columns: repeat(12, 1fr); gap: 1.5rem; }
  .glow-accent { box-shadow: 0 0 20px rgba(0, 209, 102, 0.2); }
</style>
@endpush

@section('content')
@php
  $pct = fn ($n) => $total > 0 ? round(($n / $total) * 100) : 0;
@endphp

<div class="mt-20 p-8 max-w-7xl mx-auto w-full space-y-8">

  <!-- Hero Header -->
  <section class="flex flex-col md:flex-row md:items-end justify-between gap-6">
    <div>
      <h2 class="font-headline text-4xl md:text-5xl font-bold text-on-background tracking-tighter">
        Dashboard <span class="text-primary">Admin</span>
      </h2>
      <p class="text-on-surface-variant mt-2 max-w-md font-body leading-relaxed">
        Pantau dan kelola seluruh laporan pengaduan mahasiswa secara real-time.
      </p>
    </div>
    <div class="flex gap-3">
      <a href="{{ route('admin.arsip.index') }}" class="px-6 py-3 bg-surface-container-lowest text-primary font-bold rounded-lg border border-outline-variant/20 hover:bg-surface-container-low transition-all active:scale-95 flex items-center gap-2">
        <span class="material-symbols-outlined text-xl">archive</span> Arsip
      </a>
      <a href="{{ route('admin.laporan.index') }}" class="px-6 py-3 bg-primary text-on-primary font-bold rounded-lg shadow-lg hover:shadow-primary/20 transition-all active:scale-95 flex items-center gap-2">
        <span class="material-symbols-outlined text-xl">inbox</span> Semua Laporan
      </a>
    </div>
  </section>

  <!-- Stats Bento -->
  <section class="bento-grid">
    <!-- Total -->
    <div class="col-span-12 md:col-span-3 bg-surface-container-lowest p-8 rounded-2xl flex flex-col justify-between group hover:shadow-xl transition-all duration-500 border border-outline-variant/10">
      <div class="flex justify-between items-start">
        <div class="w-14 h-14 bg-primary/10 rounded-xl flex items-center justify-center text-primary">
          <span class="material-symbols-outlined text-3xl" style="font-variation-settings:'FILL' 1">description</span>
        </div>
      </div>
      <div class="mt-8">
        <p class="text-on-surface-variant font-label text-sm uppercase tracking-widest font-semibold">Total Laporan</p>
        <h3 class="font-headline text-5xl font-extrabold text-on-background mt-1 tracking-tight">{{ $total }}</h3>
      </div>
    </div>
    <!-- Menunggu -->
    <div class="col-span-12 md:col-span-3 bg-error-container/20 p-8 rounded-2xl flex flex-col justify-between group hover:shadow-xl transition-all duration-500 border border-outline-variant/10">
      <div class="flex justify-between items-start">
        <div class="w-14 h-14 bg-error/10 rounded-xl flex items-center justify-center text-error">
          <span class="material-symbols-outlined text-3xl" style="font-variation-settings:'FILL' 1">schedule</span>
        </div>
        @if($menunggu > 0)
        <span class="text-error text-sm font-bold bg-error/10 px-3 py-1 rounded-full">Perlu Tindakan</span>
        @endif
      </div>
      <div class="mt-8">
        <p class="text-on-surface-variant font-label text-sm uppercase tracking-widest font-semibold">Menunggu</p>
        <h3 class="font-headline text-5xl font-extrabold text-on-background mt-1 tracking-tight">{{ $menunggu }}</h3>
      </div>
    </div>
    <!-- Diproses -->
    <div class="col-span-12 md:col-span-3 bg-surface-container-low p-8 rounded-2xl flex flex-col justify-between group hover:shadow-xl transition-all duration-500 border border-outline-variant/10">
      <div class="w-14 h-14 bg-secondary/10 rounded-xl flex items-center justify-center text-secondary">
        <span class="material-symbols-outlined text-3xl" style="font-variation-settings:'FILL' 1">pending_actions</span>
      </div>
      <div class="mt-8">
        <p class="text-on-surface-variant font-label text-sm uppercase tracking-widest font-semibold">Diproses</p>
        <h3 class="font-headline text-5xl font-extrabold text-on-background mt-1 tracking-tight">{{ $diproses }}</h3>
      </div>
    </div>
    <!-- Selesai -->
    <div class="col-span-12 md:col-span-3 bg-primary text-on-primary p-8 rounded-2xl flex flex-col justify-between glow-accent hover:scale-[1.02] transition-all duration-500 relative overflow-hidden">
      <div class="absolute inset-0 opacity-10 bg-gradient-to-tr from-primary-container to-transparent"></div>
      <div class="w-14 h-14 bg-on-primary/20 rounded-xl flex items-center justify-center relative z-10">
        <span class="material-symbols-outlined text-3xl" style="font-variation-settings:'FILL' 1">check_circle</span>
      </div>
      <div class="mt-8 relative z-10">
        <p class="text-on-primary/70 font-label text-sm uppercase tracking-widest font-semibold">Selesai</p>
        <h3 class="font-headline text-5xl font-extrabold mt-1 tracking-tight">{{ $selesai }}</h3>
        @if($total > 0)
        <p class="text-[11px] mt-2 opacity-70">{{ $pct($selesai) }}% Terselesaikan</p>
        @endif
      </div>
    </div>
  </section>


<section class="mt-10">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-6">
        <div>
            <h2 class="font-headline text-2xl font-bold text-on-background">
                Statistik Aduan
            </h2>
            <p class="text-sm text-on-surface-variant mt-1">
                Ringkasan data seluruh laporan, termasuk yang diarsipkan.
            </p>
        </div>
        <span class="text-xs text-on-surface-variant">
            <span class="material-symbols-outlined text-sm align-middle">analytics</span>
            Data statistik laporan
        </span>
    </div>

    {{-- Insight Bento --}}
    <div class="bento-grid grid grid-cols-12 gap-4 mb-6">

        {{-- Kategori Teratas --}}
        <div class="col-span-12 md:col-span-6 bg-surface-container-lowest
                    p-6 sm:p-8 rounded-2xl border border-outline-variant/10
                    hover:shadow-lg transition-all duration-300
                    flex flex-col justify-between min-h-44">

            <div class="w-12 h-12 bg-primary/10 rounded-xl
                        flex items-center justify-center text-primary">
                <span class="material-symbols-outlined text-2xl"
                      style="font-variation-settings:'FILL' 1">
                    category
                </span>
            </div>

            <div class="mt-6">
                <p class="text-on-surface-variant text-xs uppercase
                          tracking-widest font-semibold">
                    Kategori Paling Banyak Dilaporkan
                </p>

                <h3 class="font-headline text-2xl sm:text-3xl font-extrabold
                           text-on-background mt-2">
                    {{ ($kategoriTop && $kategoriTop->total > 0)
                        ? $kategoriTop->nama : '-' }}
                </h3>

                <p class="text-sm text-on-surface-variant mt-1">
                    {{ $kategoriTop->total ?? 0 }} laporan
                </p>
            </div>
        </div>

        {{-- Bulan Teratas --}}
        <div class="col-span-12 md:col-span-6 bg-surface-container-low
                    p-6 sm:p-8 rounded-2xl border border-outline-variant/10
                    hover:shadow-lg transition-all duration-300
                    flex flex-col justify-between min-h-44">

            <div class="w-12 h-12 bg-secondary/10 rounded-xl
                        flex items-center justify-center text-secondary">
                <span class="material-symbols-outlined text-2xl"
                      style="font-variation-settings:'FILL' 1">
                    calendar_month
                </span>
            </div>

            <div class="mt-6">
                <p class="text-on-surface-variant text-xs uppercase
                          tracking-widest font-semibold">
                    Bulan dengan Aduan Terbanyak
                </p>

                <h3 class="font-headline text-2xl sm:text-3xl font-extrabold
                           text-on-background mt-2">
                    {{ $bulanTop['label'] ?? '-' }}
                </h3>

                <p class="text-sm text-on-surface-variant mt-1">
                    {{ $bulanTop['total'] ?? 0 }} laporan
                    <span class="opacity-70">(12 bulan terakhir)</span>
                </p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-12 gap-4">

        {{-- Grafik Kategori --}}
        <div class="col-span-12 lg:col-span-6
                    bg-surface-container-lowest p-5 sm:p-6
                    rounded-2xl border border-outline-variant/10
                    hover:shadow-lg transition-all duration-300">

            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 bg-primary/10 rounded-xl
                            flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined">bar_chart</span>
                </div>
                <div>
                    <h3 class="font-headline font-bold text-on-background">
                        Laporan per Kategori
                    </h3>
                    <p class="text-xs text-on-surface-variant">
                        Distribusi laporan berdasarkan kategori
                    </p>
                </div>
            </div>

            <div class="relative h-64">
                <canvas id="chartKategori"></canvas>
            </div>
        </div>

        {{-- Grafik Bulanan --}}
        <div class="col-span-12 lg:col-span-6
                    bg-surface-container-lowest p-5 sm:p-6
                    rounded-2xl border border-outline-variant/10
                    hover:shadow-lg transition-all duration-300">

            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 bg-secondary/10 rounded-xl
                            flex items-center justify-center text-secondary">
                    <span class="material-symbols-outlined">show_chart</span>
                </div>
                <div>
                    <h3 class="font-headline font-bold text-on-background">
                        Laporan per Bulan
                    </h3>
                    <p class="text-xs text-on-surface-variant">
                        Tren laporan selama 12 bulan terakhir
                    </p>
                </div>
            </div>

            <div class="relative h-64">
                <canvas id="chartBulan"></canvas>
            </div>
        </div>

        {{-- Grafik Status --}}
        <div class="col-span-12
                    bg-surface-container-lowest p-5 sm:p-6
                    rounded-2xl border border-outline-variant/10
                    hover:shadow-lg transition-all duration-300">

            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 bg-primary/10 rounded-xl
                            flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined">donut_small</span>
                </div>
                <div>
                    <h3 class="font-headline font-bold text-on-background">
                        Komposisi Status Laporan
                    </h3>
                    <p class="text-xs text-on-surface-variant">
                        Perbandingan laporan berdasarkan status penanganan
                    </p>
                </div>
            </div>

            <div class="relative h-64 max-w-md mx-auto">
                <canvas id="chartStatus"></canvas>
            </div>
        </div>
    </div>
</section>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
    const hijau = '#0f6b3f';
    const hijauMuda = '#14a05d';

    // Grafik Kategori
    new Chart(document.getElementById('chartKategori'), {
        type: 'bar',
        data: {
            labels: @json($perKategori->pluck('nama')),
            datasets: [{
                label: 'Laporan',
                data: @json($perKategori->pluck('total')),
                backgroundColor: hijauMuda,
                borderRadius: 8,
                barThickness: 22
            }]
        },
        options: {
            indexAxis: 'y',
            maintainAspectRatio: false,
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                },
                y: {
                    grid: { display: false }
                }
            }
        }
    });

    // Grafik Bulanan
    new Chart(document.getElementById('chartBulan'), {
        type: 'line',
        data: {
            labels: @json($labelBulan),
            datasets: [{
                label: 'Laporan',
                data: @json($dataBulan),
                borderColor: hijau,
                backgroundColor: 'rgba(20,160,93,.12)',
                fill: true,
                tension: .35,
                pointRadius: 4,
                pointHoverRadius: 6,
                pointBackgroundColor: hijau,
                borderWidth: 2
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });

    // Grafik Status
    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: ['Menunggu', 'Diproses', 'Selesai'],
            datasets: [{
                data: [
                    {{ (int) ($perStatus['Menunggu'] ?? 0) }},
                    {{ (int) ($perStatus['Diproses'] ?? 0) }},
                    {{ (int) ($perStatus['Selesai'] ?? 0) }}
                ],
                backgroundColor: [
                    '#f90036',
                    '#005cd4',
                    '#00bb61'
                ],
                borderWidth: 0,
                hoverOffset: 8
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        usePointStyle: true,
                        padding: 20
                    }
                }
            }
        }
    });
</script>

  <!-- Recent Reports -->
  <div class="grid grid-cols-12 gap-8">
    <div class="col-span-12 lg:col-span-8 space-y-6">
      <div class="flex items-center justify-between">
        <h4 class="font-headline text-2xl font-bold tracking-tight">Laporan Terbaru</h4>
        <a href="{{ route('admin.laporan.index') }}" class="text-primary font-bold text-sm hover:underline">Lihat semua →</a>
      </div>
      <div class="bg-surface-container-lowest rounded-3xl overflow-hidden border border-outline-variant/10">
        <div class="divide-y divide-outline-variant/10">
          @forelse($recent as $r)
          <div class="p-6 flex flex-col md:flex-row md:items-center gap-6 group hover:bg-surface-container-low transition-all">
            <div class="w-12 h-12 rounded-2xl bg-primary/10 flex items-center justify-center text-primary flex-shrink-0">
              <span class="material-symbols-outlined" style="font-variation-settings:'FILL' 1">description</span>
            </div>
            <div class="flex-grow">
              <div class="flex items-center gap-3 mb-1">
                <span class="text-[10px] font-bold uppercase tracking-widest text-primary bg-primary/5 px-2 py-0.5 rounded">{{ $r->kategori->nama_kategori ?? 'Umum' }}</span>
                <span class="text-on-surface-variant/40 text-xs font-medium">#{{ $r->id_laporan }}</span>
              </div>
              <h5 class="font-headline font-bold text-lg group-hover:text-primary transition-colors">{{ $r->judul }}</h5>
              <p class="text-on-surface-variant text-sm mt-1">Oleh: {{ $r->nama_pelapor }} • {{ $r->created_at->format('d M Y') }}</p>
            </div>
            <div class="flex flex-row md:flex-col items-center md:items-end gap-4 md:gap-2">
              <span class="px-3 py-1 {{ $r->admin_badge_class }} text-[10px] font-bold rounded-full uppercase">{{ $r->status }}</span>
              <a href="{{ route('admin.laporan.show', $r->id_laporan) }}" class="text-primary text-xs font-bold hover:underline flex items-center gap-1">
                <span class="material-symbols-outlined text-sm">open_in_new</span> Detail
              </a>
            </div>
          </div>
          @empty
          <div class="p-12 text-center text-on-surface-variant">
            <span class="material-symbols-outlined text-5xl block mb-4 opacity-30">inbox</span>
            <p>Belum ada laporan masuk.</p>
          </div>
          @endforelse
        </div>
      </div>
    </div>

    <!-- Quick Actions -->
    <aside class="col-span-12 lg:col-span-4 space-y-6">
      <h4 class="font-headline text-2xl font-bold tracking-tight">Aksi Cepat</h4>
      <div class="bg-surface-container p-6 rounded-2xl border border-outline-variant/10 space-y-4">
        <a href="{{ route('admin.laporan.index') }}" class="flex items-center gap-4 p-4 bg-surface rounded-xl hover:bg-primary-container/10 transition-colors group">
          <span class="material-symbols-outlined text-primary group-hover:scale-110 transition-transform text-2xl">inbox</span>
          <div>
            <p class="font-bold text-sm text-on-surface">Kelola Laporan</p>
            <p class="text-xs text-on-surface-variant">Lihat & tindak lanjuti</p>
          </div>
        </a>
        <a href="{{ route('admin.arsip.index') }}" class="flex items-center gap-4 p-4 bg-surface rounded-xl hover:bg-primary-container/10 transition-colors group">
          <span class="material-symbols-outlined text-primary group-hover:scale-110 transition-transform text-2xl">archive</span>
          <div>
            <p class="font-bold text-sm text-on-surface">Arsip Laporan</p>
            <p class="text-xs text-on-surface-variant">Laporan yang diarsipkan</p>
          </div>
        </a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="w-full text-left flex items-center gap-4 p-4 bg-surface rounded-xl hover:bg-error-container/20 transition-colors group">
            <span class="material-symbols-outlined text-error group-hover:scale-110 transition-transform text-2xl">logout</span>
            <div>
              <p class="font-bold text-sm text-on-surface">Keluar</p>
              <p class="text-xs text-on-surface-variant">Akhiri sesi admin</p>
            </div>
          </button>
        </form>
      </div>

      <!-- Distribution -->
      <div class="bg-inverse-surface text-inverse-on-surface p-8 rounded-3xl relative overflow-hidden">
        <div class="relative z-10">
          <span class="text-primary-container font-headline text-sm font-bold tracking-[0.2em] uppercase">Distribusi Status</span>
          <h5 class="text-2xl font-headline font-bold mt-2 mb-6">Laporan</h5>
          <div class="space-y-4">
            <div class="space-y-1">
              <div class="flex justify-between text-xs font-bold opacity-70">
                <span>Menunggu</span><span>{{ $pct($menunggu) }}%</span>
              </div>
              <div class="h-2 bg-white/10 rounded-full overflow-hidden">
                <div class="h-full bg-error rounded-full" style="width: {{ $pct($menunggu) }}%"></div>
              </div>
            </div>
            <div class="space-y-1">
              <div class="flex justify-between text-xs font-bold opacity-70">
                <span>Diproses</span><span>{{ $pct($diproses) }}%</span>
              </div>
              <div class="h-2 bg-white/10 rounded-full overflow-hidden">
                <div class="h-full bg-secondary rounded-full" style="width: {{ $pct($diproses) }}%"></div>
              </div>
            </div>
            <div class="space-y-1">
              <div class="flex justify-between text-xs font-bold opacity-70">
                <span>Selesai</span><span>{{ $pct($selesai) }}%</span>
              </div>
              <div class="h-2 bg-white/10 rounded-full overflow-hidden">
                <div class="h-full bg-primary-container rounded-full shadow-[0_0_10px_rgba(0,209,102,0.5)]" style="width: {{ $pct($selesai) }}%"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </aside>
  </div>
</div>
@endsection