@extends('layouts.guest')
@section('title', 'Password Baru')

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
            Buat Password Baru
        </h1>

        <p class="text-sm text-on-surface-variant mt-2 leading-relaxed">
            Buat password baru untuk akunmu. Pastikan password mudah diingat dan tidak mudah ditebak.
        </p>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('password.update') }}"
        class="space-y-5 bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-5 shadow-sm">

        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <!-- Email -->
        <div class="space-y-1.5">
            <label for="email"
                class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider ml-1">
                Email
            </label>

            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-on-surface-variant/50">
                    <span class="material-symbols-outlined text-[18px]">mail</span>
                </div>

                <input id="email" name="email" type="email"
                    value="{{ old('email', $email) }}" readonly
                    class="w-full pl-11 pr-4 py-3.5 bg-surface-container-low border-2 border-transparent rounded-xl text-on-surface-variant cursor-not-allowed"/>
            </div>

            @error('email')
                <p class="text-red-600 text-xs mt-1 ml-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Password Baru -->
        <div class="space-y-1.5">
            <label for="password"
                class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider ml-1">
                Password Baru
            </label>

            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-on-surface-variant/50 group-focus-within:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[18px]">lock</span>
                </div>

                <input id="password" name="password" type="password"
                    placeholder="Masukkan password baru" required
                    class="w-full pl-11 pr-12 py-3.5 bg-surface-container-low border-transparent border-2 rounded-xl focus:bg-surface-container-lowest focus:border-primary focus:ring-0 transition-all font-body placeholder:text-on-surface-variant/30"/>

                <button type="button" onclick="togglePassword('password', 'eye-password')"
                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-on-surface-variant/50 hover:text-primary">
                    <span id="eye-password" class="material-symbols-outlined text-[20px]">visibility</span>
                </button>
            </div>

            @error('password')
                <p class="text-red-600 text-xs mt-1 ml-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- Konfirmasi Password -->
        <div class="space-y-1.5">
            <label for="password_confirmation"
                class="block text-xs font-bold text-on-surface-variant uppercase tracking-wider ml-1">
                Konfirmasi Password
            </label>

            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-on-surface-variant/50 group-focus-within:text-primary transition-colors">
                    <span class="material-symbols-outlined text-[18px]">lock</span>
                </div>

                <input id="password_confirmation" name="password_confirmation"
                    type="password" placeholder="Ulangi password baru" required
                    class="w-full pl-11 pr-12 py-3.5 bg-surface-container-low border-transparent border-2 rounded-xl focus:bg-surface-container-lowest focus:border-primary focus:ring-0 transition-all font-body placeholder:text-on-surface-variant/30"/>

                <button type="button" onclick="togglePassword('password_confirmation', 'eye-confirm')"
                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-on-surface-variant/50 hover:text-primary">
                    <span id="eye-confirm" class="material-symbols-outlined text-[20px]">visibility</span>
                </button>
            </div>
        </div>

        <!-- Tombol Simpan -->
        <div class="pt-2">
            <button type="submit"
                class="w-full flex items-center justify-center gap-2 bg-primary hover:opacity-90 text-on-primary font-bold rounded-xl py-3.5 transition-all shadow-sm">
                <span class="material-symbols-outlined text-lg">save</span>
                Simpan Password
            </button>
        </div>

    </form>

    <!-- Kembali ke Login -->
    <div class="mt-6 text-center">
        <a href="{{ route('login') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-primary hover:opacity-75 transition-opacity">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Kembali ke Login
        </a>
    </div>

</div>

<!-- Script Toggle Password -->
<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (input.type === 'password') {
            input.type = 'text';
            icon.textContent = 'visibility_off';
        } else {
            input.type = 'password';
            icon.textContent = 'visibility';
        }
    }
</script>
@endsection