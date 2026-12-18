<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckLogin
{
    public function handle(Request $request, Closure $next)
    {
        // Mengarahkan pengguna yang belum login ke halaman login
        if (!session()->has('iduser')) {
            return redirect('/login');
        }

        return $next($request);
    }
}
