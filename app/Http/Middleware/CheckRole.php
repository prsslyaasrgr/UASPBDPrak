<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next): Response
    {
        $role = session('nama_role');

        if (!$role) {
            return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if ($role === 'Super Admin') {
            return $next($request);
        }

        $path = $request->segment(1) ?? '';

        if ($path === '') {
            $path = 'dashboard';
        }

        $akses = [
            'Admin' => [
                'dashboard',
                'barang',
                'vendor',
                'pengadaan',
                'penerimaan',
                'penjualan',
                'kartu-stok',
            ],
            'Staff Gudang' => [
                'dashboard',
                'barang',
                'pengadaan',
                'penerimaan',
                'retur',
                'kartu-stok',
            ],
            'Kasir' => [
                'dashboard',
                'penjualan',
            ],
            'Manager' => [
                'dashboard',
                'barang',
                'vendor',
                'pengadaan',
                'penerimaan',
                'retur',
                'penjualan',
                'kartu-stok',
            ],
        ];

        $allowedPaths = $akses[$role] ?? ['dashboard'];

        if (!in_array($path, $allowedPaths, true)) {
            return redirect('/dashboard')
                ->with('error', 'Anda tidak memiliki hak akses untuk halaman tersebut.');
        }

        return $next($request);
    }
}
