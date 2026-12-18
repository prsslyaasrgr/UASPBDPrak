<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarginPenjualanController extends Controller
{
    // Menampilkan daftar margin dan user yang mengelolanya.
    public function index()
    {
        $margin = DB::select(
            "SELECT
                m.idmargin_penjualan AS id_margin_penjualan,
                m.persen AS persen_margin,
                m.status AS status_margin,
                u.username AS username_user,
                m.updated_at AS tanggal_update
             FROM margin_penjualan m
             LEFT JOIN `user` u ON m.iduser = u.iduser
             ORDER BY m.idmargin_penjualan"
        );

        return view('margin.index', compact('margin'));
    }

    // Menambahkan margin baru dengan status tidak aktif.
    public function store(Request $request)
    {
        $request->validate([
            'idmargin' => 'required|integer',
            'persen' => 'required|numeric|min:0|max:100',
        ]);

        try {
            DB::insert(
                'INSERT INTO margin_penjualan
                (idmargin_penjualan, persen, status, iduser, updated_at)
                VALUES (?, ?, 0, ?, NOW())',
                [
                    $request->idmargin,
                    $request->persen,
                    session('iduser')
                ]
            );

            return redirect('/margin-penjualan')
                ->with('success', 'Margin berhasil ditambah');
        } catch (\Exception $e) {
            return redirect('/margin-penjualan')
                ->with('error', 'Gagal menambah margin: ID sudah dipakai');
        }
    }

    // Mengubah persentase margin dan mencatat user yang sedang login.
    public function update(Request $request, $id)
    {
        $request->validate([
            'persen' => 'required|numeric|min:0|max:100',
        ]);

        DB::update(
            'UPDATE margin_penjualan
             SET persen = ?, iduser = ?, updated_at = NOW()
             WHERE idmargin_penjualan = ?',
            [
                $request->persen,
                session('iduser'),
                $id
            ]
        );

        return redirect('/margin-penjualan')
            ->with('success', 'Margin berhasil diubah');
    }

    // Mengaktifkan margin yang dipilih.
    public function aktifkan($id)
    {
        DB::transaction(function () use ($id) {
            DB::update('UPDATE margin_penjualan SET status = 0');

            DB::update(
                'UPDATE margin_penjualan
                 SET status = 1, iduser = ?, updated_at = NOW()
                 WHERE idmargin_penjualan = ?',
                [session('iduser'), $id]
            );
        });

        return redirect('/margin-penjualan')
            ->with('success', 'Margin berhasil diaktifkan');
    }

    // Menghapus margin jika belum digunakan dalam transaksi penjualan.
    public function destroy($id)
    {
        try {
            DB::delete(
                'DELETE FROM margin_penjualan
                 WHERE idmargin_penjualan = ?',
                [$id]
            );

            return redirect('/margin-penjualan')
                ->with('success', 'Margin berhasil dihapus');
        } catch (\Exception $e) {
            return redirect('/margin-penjualan')
                ->with('error', 'Margin tidak bisa dihapus karena sudah dipakai penjualan');
        }
    }
}
