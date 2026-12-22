<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SatuanController extends Controller
{
    // Menampilkan daftar satuan menggunakan VIEW.
    public function index()
    {
        $satuan = DB::select(
            "SELECT
                id_satuan,
                nama_satuan,
                status_satuan
             FROM v_satuan
             ORDER BY id_satuan"
        );

        return view('satuan.index', compact('satuan'));
    }

    // Menambahkan satuan baru.
    public function store(Request $request)
    {
        $request->validate([
            'idsatuan' => 'required|integer',
            'nama_satuan' => 'required|string|max:45',
            'status' => 'required|integer|in:0,1',
        ]);

        try {
            DB::insert(
                "INSERT INTO satuan
                    (idsatuan, nama_satuan, status)
                 VALUES (?, ?, ?)",
                [
                    $request->idsatuan,
                    $request->nama_satuan,
                    $request->status,
                ]
            );

            return redirect('/satuan')
                ->with('success', 'Satuan berhasil ditambah');

        } catch (\Exception $e) {
            return redirect('/satuan')
                ->with('error', 'Gagal menambah satuan: ID mungkin sudah dipakai');
        }
    }

    // Mengubah nama dan status satuan.
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_satuan' => 'required|string|max:45',
            'status' => 'required|integer|in:0,1',
        ]);

        DB::update(
            "UPDATE satuan
             SET nama_satuan = ?, status = ?
             WHERE idsatuan = ?",
            [
                $request->nama_satuan,
                $request->status,
                $id,
            ]
        );

        return redirect('/satuan')
            ->with('success', 'Satuan berhasil diubah');
    }

    // Menghapus satuan.
    public function destroy($id)
    {
        try {
            DB::delete(
                "DELETE FROM satuan WHERE idsatuan = ?",
                [$id]
            );

            return redirect('/satuan')
                ->with('success', 'Satuan berhasil dihapus');

        } catch (\Exception $e) {
            return redirect('/satuan')
                ->with('error', 'Satuan tidak bisa dihapus karena masih dipakai barang');
        }
    }
}
