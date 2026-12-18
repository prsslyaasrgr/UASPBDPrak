<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    // Menampilkan daftar barang beserta satuan dan stoknya.
    public function index()
    {
        $barang = DB::select(
            "SELECT b.idbarang AS id_barang, b.jenis AS jenis_barang, b.nama AS nama_barang,
                    b.idsatuan AS id_satuan, s.nama_satuan AS nama_satuan,
                    b.harga AS harga_barang, b.status AS status_barang,
                    COALESCE(hitung_stok(b.idbarang), 0) AS stok
             FROM barang b
             LEFT JOIN satuan s ON b.idsatuan = s.idsatuan
             ORDER BY b.idbarang"
        );

        return view('barang.index', compact('barang'));
    }

    // Menampilkan form tambah barang dengan pilihan satuan aktif.
    public function create()
    {
        $satuan = DB::select(
            "SELECT idsatuan AS id_satuan, nama_satuan
             FROM satuan
             WHERE status = 1
             ORDER BY idsatuan"
        );

        return view('barang.create', compact('satuan'));
    }

    // Menyimpan barang baru melalui Stored Procedure tambahBarang.
    public function store(Request $request)
    {
        try {
            DB::statement('CALL tambahBarang(?, ?, ?, ?, ?, ?)', [
                $request->idbarang,
                $request->jenis,
                $request->nama,
                $request->idsatuan,
                $request->status,
                $request->harga,
            ]);

            return redirect('/barang')->with('success', 'Barang berhasil ditambah');

        } catch (\Exception $e) {
            return redirect('/barang')->with('error', 'Gagal menambah barang: satuan tidak aktif, harga negatif, atau ID sudah dipakai');
        }
    }

    // Menghapus barang berdasarkan ID.
    public function destroy($id)
    {
        try {
            DB::delete('DELETE FROM barang WHERE idbarang = ?', [$id]);

            return redirect('/barang')->with('success', 'Barang berhasil dihapus');

        } catch (\Exception $e) {
            return redirect('/barang')->with('error', 'Barang tidak bisa dihapus karena sudah dipakai transaksi');
        }
    }
}
