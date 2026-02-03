<?php

namespace App\Http\Middleware;

use Closure;

use Illuminate\Support\Facades\Auth;

class RoleMiddleware

{

    public function handle($request, Closure $next, $role)

    {

        // Jika belum login

        if (!Auth::check()) {

            return redirect()->route('login');

        }

        // Jika role tidak cocok

        if (Auth::user()->role !== $role) {

            abort(403, 'Akses ditolak.');

        }

        return $next($request);

    }

}
