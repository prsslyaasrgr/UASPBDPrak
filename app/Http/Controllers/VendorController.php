<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VendorController extends Controller
{
    // Menampilkan daftar vendor.
    public function index()
    {
        $vendor = DB::select(
            "SELECT idvendor AS id_vendor, nama_vendor,
                    badan_hukum AS badan_hukum_vendor, status AS status_vendor
             FROM vendor ORDER BY idvendor"
        );

        return view('vendor.index', compact('vendor'));
    }

    // Menambahkan vendor baru ke database.
    public function store(Request $request)
    {
        try {
            DB::insert(
                'INSERT INTO vendor (idvendor, nama_vendor, badan_hukum, status) VALUES (?, ?, ?, ?)',
                [$request->idvendor, $request->nama_vendor, $request->badan_hukum, $request->status]
            );

            return redirect('/vendor')->with('success', 'Vendor berhasil ditambah');
        } catch (\Exception $e) {
            return redirect('/vendor')->with('error', 'Gagal menambah vendor: ID mungkin sudah dipakai');
        }
    }

    // Mengubah data vendor berdasarkan ID.
    public function update(Request $request, $id)
    {
        DB::update(
            'UPDATE vendor SET nama_vendor = ?, badan_hukum = ?, status = ? WHERE idvendor = ?',
            [$request->nama_vendor, $request->badan_hukum, $request->status, $id]
        );

        return redirect('/vendor')->with('success', 'Vendor berhasil diubah');
    }

    // Menghapus vendor jika belum digunakan dalam transaksi pengadaan.
    public function destroy($id)
    {
        try {
            DB::delete('DELETE FROM vendor WHERE idvendor = ?', [$id]);

            return redirect('/vendor')->with('success', 'Vendor berhasil dihapus');
        } catch (\Exception $e) {
            return redirect('/vendor')->with('error', 'Vendor tidak bisa dihapus karena masih dipakai pengadaan');
        }
    }
}
