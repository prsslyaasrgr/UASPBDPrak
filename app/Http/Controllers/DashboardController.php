<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Mengambil jumlah data untuk ditampilkan di dashboard.
    public function index()
    {
        $totalBarang = DB::selectOne(
            "SELECT COUNT(*) AS total FROM barang"
        );

        $totalVendor = DB::selectOne(
            "SELECT COUNT(*) AS total FROM vendor"
        );

        $totalSatuan = DB::selectOne(
            "SELECT COUNT(*) AS total FROM satuan"
        );

        $totalUser = DB::selectOne(
            "SELECT COUNT(*) AS total FROM `user`"
        );

        $totalPengadaan = DB::selectOne(
            "SELECT COUNT(*) AS total FROM pengadaan"
        );

        $totalPenjualan = DB::selectOne(
            "SELECT COUNT(*) AS total FROM penjualan"
        );

        // Mengirim seluruh jumlah data ke halaman dashboard.
        return view('dashboard', [
            'totalBarang' => $totalBarang->total,
            'totalVendor' => $totalVendor->total,
            'totalSatuan' => $totalSatuan->total,
            'totalUser' => $totalUser->total,
            'totalPengadaan' => $totalPengadaan->total,
            'totalPenjualan' => $totalPenjualan->total,
        ]);
    }
}
