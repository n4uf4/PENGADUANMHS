<!DOCTYPE html>
<html class="light" lang="id">
<head>
  <title>@yield('title', 'Sistem Pengaduan Mahasiswa')</title>
  @include('partials.head')
  @stack('styles')
</head>
<body class="flex min-h-screen items-center justify-center p-4">
  @yield('content')

  @stack('scripts')
</body>
</html>