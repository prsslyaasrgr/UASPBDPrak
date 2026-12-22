<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    // Menampilkan daftar barang beserta satuan dan stok.
    public function index()
    {
        $barang = DB::select(
            "SELECT
                id_barang,
                jenis_barang,
                nama_barang,
                id_satuan,
                nama_satuan,
                status_barang,
                harga_barang,
                COALESCE(hitung_stok(id_barang), 0) AS stok
             FROM v_barang
             ORDER BY id_barang"
        );

        return view('barang.index', compact('barang'));
    }

    // Menampilkan form tambah barang.
    public function create()
    {
        $satuan = DB::select(
            "SELECT
                id_satuan,
                nama_satuan
             FROM v_satuan
             WHERE status_satuan = 1
             ORDER BY id_satuan"
        );

        return view('barang.create', compact('satuan'));
    }

    // Menyimpan barang melalui Stored Procedure.
    public function store(Request $request)
    {
        try {
            DB::statement(
                'CALL tambahBarang(?, ?, ?, ?, ?, ?)',
                [
                    $request->idbarang,
                    $request->jenis,
                    $request->nama,
                    $request->idsatuan,
                    $request->status,
                    $request->harga,
                ]
            );

            return redirect('/barang')
                ->with('success', 'Barang berhasil ditambah');

        } catch (\Exception $e) {
            return redirect('/barang')
                ->with('error', 'Gagal menambah barang: satuan tidak aktif, harga negatif, atau ID sudah dipakai');
        }
    }

    // Menghapus barang berdasarkan ID.
    public function destroy($id)
    {
        try {
            DB::delete(
                'DELETE FROM barang WHERE idbarang = ?',
                [$id]
            );

            return redirect('/barang')
                ->with('success', 'Barang berhasil dihapus');

        } catch (\Exception $e) {
            return redirect('/barang')
                ->with('error', 'Barang tidak bisa dihapus karena sudah dipakai transaksi');
        }
    }
}
