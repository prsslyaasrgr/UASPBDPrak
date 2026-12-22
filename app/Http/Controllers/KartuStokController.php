<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    // Menampilkan riwayat stok dan filter berdasarkan barang.
    public function index(Request $request)
    {
        $idbarang = $request->idbarang;

        // Mengambil daftar barang melalui VIEW v_barang.
        $barang = DB::select(
            "SELECT
                id_barang AS idbarang,
                nama_barang AS nama,
                COALESCE(hitung_stok(id_barang), 0) AS stok
             FROM v_barang
             ORDER BY nama_barang"
        );

        // Jika barang dipilih, tampilkan riwayat stok barang tersebut.
        if ($idbarang) {
            $kartu = DB::select(
                "SELECT
                    ks.*,
                    b.nama_barang AS nama_barang
                 FROM kartu_stok ks
                 JOIN v_barang b
                    ON b.id_barang = ks.idbarang
                 WHERE ks.idbarang = ?
                 ORDER BY ks.idkartu_stok DESC",
                [$idbarang]
            );
        } else {
            // Jika tidak ada filter, tampilkan seluruh riwayat stok.
            $kartu = DB::select(
                "SELECT
                    ks.*,
                    b.nama_barang AS nama_barang
                 FROM kartu_stok ks
                 JOIN v_barang b
                    ON b.id_barang = ks.idbarang
                 ORDER BY ks.idkartu_stok DESC"
            );
        }

        return view('kartu_stok.index', compact(
            'kartu',
            'barang',
            'idbarang'
        ));
    }
}
