<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualan = DB::select(
            "SELECT p.idpenjualan, p.created_at, u.username,
                    p.subtotal_nilai, p.ppn, p.total_nilai
             FROM penjualan p
             JOIN `user` u ON u.iduser = p.iduser
             ORDER BY p.idpenjualan DESC"
        );

        return view('penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        $margin = DB::selectOne(
            "SELECT idmargin_penjualan, persen
             FROM margin_penjualan
             WHERE status = 1
             ORDER BY idmargin_penjualan DESC
             LIMIT 1"
        );

        if (!$margin) {
            return redirect('/penjualan')
                ->with('error', 'Belum ada margin penjualan yang aktif.');
        }

        $persen = (float) $margin->persen;

        $barang = DB::select(
            "SELECT b.idbarang,
                    b.nama,
                    s.nama_satuan,
                    COALESCE((
                        SELECT ks.stok
                        FROM kartu_stok ks
                        WHERE ks.idbarang = b.idbarang
                        ORDER BY ks.idkartu_stok DESC
                        LIMIT 1
                    ), 0) AS stok,
                    ROUND(b.harga * (1 + (? / 100))) AS harga_jual
             FROM barang b
             LEFT JOIN satuan s ON s.idsatuan = b.idsatuan
             WHERE b.status = 1
             ORDER BY b.nama",
            [$persen]
        );

        return view('penjualan.create', compact('barang', 'margin'));
    }

    public function store(Request $request)
    {
        $items = $request->input('items', []);

        $adaItem = false;
        foreach ($items as $item) {
            if (((int) ($item['jumlah'] ?? 0)) > 0) {
                $adaItem = true;
                break;
            }
        }

        if (!$adaItem) {
            return back()->with('error', 'Isi jumlah minimal satu barang.');
        }

        $margin = DB::selectOne(
            "SELECT idmargin_penjualan
             FROM margin_penjualan
             WHERE status = 1
             ORDER BY idmargin_penjualan DESC
             LIMIT 1"
        );

        if (!$margin) {
            return back()->with('error', 'Margin penjualan aktif tidak ditemukan.');
        }

        DB::transaction(function () use ($items, $margin) {
            $idpenjualan = DB::selectOne(
                "SELECT COALESCE(MAX(idpenjualan), 10000) + 1 AS id FROM penjualan"
            )->id;

            DB::insert(
                "INSERT INTO penjualan
                    (idpenjualan, created_at, subtotal_nilai, ppn, total_nilai, iduser, idmargin_penjualan)
                 VALUES (?, NOW(), 0, 0, 0, ?, ?)",
                [
                    $idpenjualan,
                    session('iduser'),
                    $margin->idmargin_penjualan,
                ]
            );

            $iddetail = DB::selectOne(
                "SELECT COALESCE(MAX(iddetail_penjualan), 11000) AS id FROM detail_penjualan"
            )->id;

            // Menyimpan detail barang; harga dan subtotal dihitung oleh Trigger.
            foreach ($items as $item) {
                $jumlah = (int) ($item['jumlah'] ?? 0);
                $idbarang = (int) ($item['idbarang'] ?? 0);

                if ($jumlah > 0 && $idbarang > 0) {
                    $iddetail++;

                    DB::insert(
                        "INSERT INTO detail_penjualan
                            (iddetail_penjualan, harga_satuan, jumlah, subtotal, penjualan_idpenjualan, idbarang)
                         VALUES (?, 0, ?, 0, ?, ?)",
                        [
                            $iddetail,
                            $jumlah,
                            $idpenjualan,
                            $idbarang,
                        ]
                    );
                }
            }
        });

        return redirect('/penjualan')
            ->with('ok', 'Penjualan berhasil disimpan.');
    }

    public function show($id)
    {
        $penjualan = DB::selectOne(
            "SELECT p.*, u.username, m.persen AS persen_margin
             FROM penjualan p
             JOIN `user` u ON u.iduser = p.iduser
             JOIN margin_penjualan m ON m.idmargin_penjualan = p.idmargin_penjualan
             WHERE p.idpenjualan = ?",
            [$id]
        );

        abort_if(!$penjualan, 404);

        $detail = DB::select(
            "SELECT dp.*,
                    b.nama AS nama_barang,
                    COALESCE((
                        SELECT ks.stok
                        FROM kartu_stok ks
                        WHERE ks.idbarang = dp.idbarang
                        ORDER BY ks.idkartu_stok DESC
                        LIMIT 1
                    ), 0) AS stok_sekarang
             FROM detail_penjualan dp
             JOIN barang b ON b.idbarang = dp.idbarang
             WHERE dp.penjualan_idpenjualan = ?",
            [$id]
        );

        return view('penjualan.show', compact('penjualan', 'detail'));
    }
}
