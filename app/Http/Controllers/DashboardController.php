<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Mengambil jumlah data untuk ditampilkan di dashboard.
    public function index()
    {
        // Menghitung jumlah barang melalui VIEW v_barang.
        $totalBarang = DB::selectOne(
            "SELECT COUNT(*) AS total FROM v_barang"
        );

        // Menghitung jumlah vendor melalui VIEW v_vendor.
        $totalVendor = DB::selectOne(
            "SELECT COUNT(*) AS total FROM v_vendor"
        );

        // Menghitung jumlah satuan melalui VIEW v_satuan.
        $totalSatuan = DB::selectOne(
            "SELECT COUNT(*) AS total FROM v_satuan"
        );

        // Menghitung jumlah pengguna melalui VIEW v_user.
        $totalUser = DB::selectOne(
            "SELECT COUNT(*) AS total FROM v_user"
        );

        // Menghitung jumlah transaksi pengadaan.
        $totalPengadaan = DB::selectOne(
            "SELECT COUNT(*) AS total FROM pengadaan"
        );

        // Menghitung jumlah transaksi penjualan.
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
