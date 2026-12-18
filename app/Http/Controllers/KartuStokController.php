<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    // Menampilkan riwayat stok dan menyediakan filter berdasarkan barang.
    public function index(Request $request)
    {
        $idbarang = $request->idbarang;

        // Mengambil daftar barang beserta stok terkini untuk dropdown filter.
        $barang = DB::select(
            "SELECT idbarang, nama, COALESCE(hitung_stok(idbarang), 0) AS stok
             FROM barang
             ORDER BY nama"
        );

        // Jika barang dipilih, tampilkan riwayat stok barang tersebut.
        if ($idbarang) {
            $kartu = DB::select(
                "SELECT ks.*, b.nama AS nama_barang
                 FROM kartu_stok ks
                 JOIN barang b ON b.idbarang = ks.idbarang
                 WHERE ks.idbarang = ?
                 ORDER BY ks.idkartu_stok DESC",
                [$idbarang]
            );
        } else {
            // Jika tidak ada filter, tampilkan seluruh riwayat stok.
            $kartu = DB::select(
                "SELECT ks.*, b.nama AS nama_barang
                 FROM kartu_stok ks
                 JOIN barang b ON b.idbarang = ks.idbarang
                 ORDER BY ks.idkartu_stok DESC"
            );
        }

        return view('kartu_stok.index', compact('kartu', 'barang', 'idbarang'));
    }
}
