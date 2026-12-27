@extends('layouts.mahasiswa')   {{-- samakan dengan halaman Riwayat --}}
@section('title', 'Profil Saya')

@section('content')
<div class="max-w-md mx-auto p-4">
    <h1 class="text-2xl font-bold mb-1">Profil Saya</h1>
    <p class="text-sm text-gray-500 mb-6">Perbarui data bila ada kesalahan saat mendaftar.</p>

    @if (session('status'))
        <div class="mb-4 rounded-lg bg-green-50 text-green-800 px-4 py-3 text-sm">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('profil.update') }}" class="space-y-4 bg-white rounded-2xl border p-5">
        @csrf
        @method('PUT')

<!-- Header -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-on-surface">Profil Saya</h1>
        <p class="text-sm text-on-surface-variant mt-1">
            Perbarui informasi profil akun kamu.
        </p>
    </div>

    <!-- Notifikasi Berhasil -->
    @if (session('status'))
        <div class="mb-4 rounded-xl bg-green-50 text-green-800 px-4 py-3 text-sm flex items-center gap-2">
            <span class="material-symbols-outlined text-lg">check_circle</span>
            {{ session('status') }}
        </div>
    @endif

    <!-- Form Profil -->
    <form method="POST" action="{{ route('profil.update') }}"
        class="space-y-5 bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 shadow-sm">

        @csrf
        @method('PUT')

        <!-- NIM -->
        <div class="space-y-1.5">
            <label class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider ml-1">
                NIM
            </label>

            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-on-surface-variant/50">
                    <span class="material-symbols-outlined text-[18px]">badge</span>
                </div>

                <input type="text" value="{{ $user->nim }}" disabled
                    class="w-full pl-11 pr-4 py-3.5 bg-surface-container-low border-2 border-transparent rounded-xl text-on-surface-variant cursor-not-allowed"/>
            </div>

            <p class="text-xs text-on-surface-variant ml-1">
                NIM tidak dapat diubah.
            </p>
        </div>

        <!-- Nama Lengkap -->
        <div class="space-y-1.5">
            <label for="nama"
                class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider ml-1">
                Nama Lengkap
            </label>

            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-on-surface-variant/50 group-focus-within:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[18px]">person</span>
                </div>

                <input id="nama" name="nama" type="text" required
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('nama', $user->nama_lengkap) }}"
                    class="w-full pl-11 pr-4 py-3.5 bg-surface-container-low border-transparent border-2 rounded-xl focus:bg-surface-container-lowest focus:border-primary focus:ring-0 transition-all font-body placeholder:text-on-surface-variant/30"/>
            </div>

            @error('nama')
                <p class="text-red-600 text-xs mt-1 ml-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email -->
        <div class="space-y-1.5">
            <label for="email"
                class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider ml-1">
                Email
            </label>

            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-on-surface-variant/50 group-focus-within:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[18px]">mail</span>
                </div>

                <input id="email" name="email" type="email" required
                    placeholder="Masukkan alamat email"
                    value="{{ old('email', $user->email) }}"
                    class="w-full pl-11 pr-4 py-3.5 bg-surface-container-low border-transparent border-2 rounded-xl focus:bg-surface-container-lowest focus:border-primary focus:ring-0 transition-all font-body placeholder:text-on-surface-variant/30"/>
            </div>

            @error('email')
                <p class="text-red-600 text-xs mt-1 ml-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Nomor HP -->
        <div class="space-y-1.5">
            <label for="no_hp"
                class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider ml-1">
                Nomor HP
            </label>

            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-on-surface-variant/50 group-focus-within:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[18px]">call</span>
                </div>

                <input id="no_hp" name="no_hp" type="text" required
                    placeholder="Masukkan nomor HP"
                    value="{{ old('no_hp', $user->no_hp) }}"
                    class="w-full pl-11 pr-4 py-3.5 bg-surface-container-low border-transparent border-2 rounded-xl focus:bg-surface-container-lowest focus:border-primary focus:ring-0 transition-all font-body placeholder:text-on-surface-variant/30"/>
            </div>

            @error('no_hp')
                <p class="text-red-600 text-xs mt-1 ml-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Tombol Simpan -->
        <div class="pt-2">
            <button type="submit"
                class="w-full flex items-center justify-center gap-2 bg-primary hover:opacity-90 text-on-primary font-bold rounded-xl py-3.5 transition-all shadow-sm">
                <span class="material-symbols-outlined text-lg">save</span>
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>
@endsection