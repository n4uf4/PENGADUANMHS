<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Dipakai di route sebagai: ->middleware('role:admin') atau 'role:mahasiswa'
     * Pengganti: if ($_SESSION['role'] != 'admin') { header(...); exit; }
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        // Belum login -> ke halaman login
        if (! $user) {
            return redirect()->route('login');
        }

        // Role tidak cocok -> arahkan ke dashboard miliknya sendiri
        if ($user->role !== $role) {
            return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'mahasiswa.dashboard');
        }

        return $next($request);
    }
}
