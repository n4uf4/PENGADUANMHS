@extends('layouts.guest')
@section('title', 'Lupa Password')

@section('content')
<div class="max-w-md mx-auto p-4">

    <!-- Header -->
    <div class="mb-6">
        <div class="w-14 h-14 rounded-2xl bg-primary-container/30 flex items-center justify-center mb-4">
            <span class="material-symbols-outlined text-primary text-3xl">
                lock_reset
            </span>
        </div>

        <h1 class="text-2xl font-bold text-on-surface">
            Lupa Password?
        </h1>

        <p class="text-sm text-on-surface-variant mt-2 leading-relaxed">
            Jangan khawatir! Masukkan email akunmu. Kami akan mengirimkan tautan untuk membuat password baru.
        </p>
    </div>

    <!-- Notifikasi -->
    @if (session('status'))
        <div class="mb-4 rounded-xl bg-green-50 text-green-800 px-4 py-3 text-sm flex items-center gap-2">
            <span class="material-symbols-outlined text-lg">
                check_circle
            </span>
            {{ session('status') }}
        </div>
    @endif

    <!-- Form -->
    <form method="POST" action="{{ route('password.email') }}"
        class="space-y-5 bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 shadow-sm">

        @csrf

        <!-- Email -->
        <div class="space-y-1.5">
            <label for="email"
                class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider ml-1">
                Email
            </label>

            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-on-surface-variant/50 group-focus-within:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[18px]">
                        mail
                    </span>
                </div>

                <input id="email" name="email" type="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan alamat email"
                    required autofocus
                    class="w-full pl-11 pr-4 py-3.5 bg-surface-container-low border-transparent border-2 rounded-xl focus:bg-surface-container-lowest focus:border-primary focus:ring-0 transition-all font-body placeholder:text-on-surface-variant/30"/>
            </div>

            @error('email')
                <p class="text-red-600 text-xs mt-1 ml-1">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <!-- Tombol Kirim -->
        <button type="submit"
            class="w-full flex items-center justify-center gap-2 bg-primary hover:opacity-90 text-on-primary font-bold rounded-xl py-3.5 transition-all shadow-sm">
            <span class="material-symbols-outlined text-lg">
                send
            </span>
            Kirim Tautan Reset
        </button>

    </form>

    <!-- Kembali ke Login -->
    <div class="mt-6 text-center">
        <a href="{{ route('login') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-primary hover:opacity-75 transition-opacity">
            <span class="material-symbols-outlined text-lg">
                arrow_back
            </span>
            Kembali ke Login
        </a>
    </div>

</div>
@endsection
