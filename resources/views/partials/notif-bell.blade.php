@php
  $unread = auth()->user()->notifikasi()->belumDibaca()->count();
@endphp
<a href="{{ route('mahasiswa.notifikasi.index') }}" title="Notifikasi"
  class="w-10 h-10 rounded-full bg-surface-container flex items-center justify-center hover:bg-primary-container/20 transition-colors relative">
  <span class="material-symbols-outlined text-on-surface-variant" @if($unread > 0) style="font-variation-settings:'FILL' 1" @endif>
    {{ $unread > 0 ? 'mark_email_unread' : 'mail' }}
  </span>
  @if($unread > 0)
  <span class="absolute -top-1 -right-1 min-w-[20px] h-5 px-1 bg-error text-on-error text-[10px] font-bold rounded-full border-2 border-surface flex items-center justify-center">
    {{ $unread > 9 ? '9+' : $unread }}
  </span>
  @endif
</a>