<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    // Menampilkan daftar penjualan.
    public function index()
    {
        $penjualan = DB::select(
            "SELECT
                p.idpenjualan,
                p.created_at,
                u.username,
                p.subtotal_nilai,
                p.ppn,
                p.total_nilai
             FROM penjualan p
             JOIN v_user u ON u.id_user = p.iduser
             ORDER BY p.idpenjualan DESC"
        );

        return view('penjualan.index', compact('penjualan'));
    }

    // Menampilkan form tambah penjualan.
    public function create()
    {
        $margin = DB::selectOne(
            "SELECT
                id_margin_penjualan AS idmargin_penjualan,
                persentase_margin AS persen
             FROM v_margin_penjualan
             WHERE status_margin = 1
             ORDER BY id_margin_penjualan DESC
             LIMIT 1"
        );

        if (!$margin) {
            return redirect('/penjualan')
                ->with('error', 'Belum ada margin penjualan yang aktif.');
        }

        $persen = (float) $margin->persen;

        $barang = DB::select(
            "SELECT
                b.id_barang AS idbarang,
                b.nama_barang AS nama,
                s.nama_satuan,
                COALESCE((
                    SELECT ks.stok
                    FROM kartu_stok ks
                    WHERE ks.idbarang = b.id_barang
                    ORDER BY ks.idkartu_stok DESC
                    LIMIT 1
                ), 0) AS stok,
                ROUND(b.harga_barang * (1 + (? / 100))) AS harga_jual
             FROM v_barang b
             LEFT JOIN v_satuan s
                ON s.nama_satuan = b.nama_satuan
             LEFT JOIN barang br
                ON br.idbarang = b.id_barang
             WHERE b.status_barang = 1
             ORDER BY b.nama_barang",
            [$persen]
        );

        return view('penjualan.create', compact('barang', 'margin'));
    }

    // Menyimpan transaksi penjualan.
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
            "SELECT id_margin_penjualan AS idmargin_penjualan
             FROM v_margin_penjualan
             WHERE status_margin = 1
             ORDER BY id_margin_penjualan DESC
             LIMIT 1"
        );

        if (!$margin) {
            return back()->with('error', 'Margin penjualan aktif tidak ditemukan.');
        }

        DB::transaction(function () use ($items, $margin) {
            $idpenjualan = DB::selectOne(
                "SELECT COALESCE(MAX(idpenjualan), 10000) + 1 AS id
                 FROM penjualan"
            )->id;

            DB::insert(
                "INSERT INTO penjualan
                    (idpenjualan, created_at, subtotal_nilai, ppn,
                     total_nilai, iduser, idmargin_penjualan)
                 VALUES (?, NOW(), 0, 0, 0, ?, ?)",
                [
                    $idpenjualan,
                    session('iduser'),
                    $margin->idmargin_penjualan,
                ]
            );

            $iddetail = DB::selectOne(
                "SELECT COALESCE(MAX(iddetail_penjualan), 11000) AS id
                 FROM detail_penjualan"
            )->id;

            // Harga dan subtotal dihitung otomatis oleh trigger.
            foreach ($items as $item) {
                $jumlah = (int) ($item['jumlah'] ?? 0);
                $idbarang = (int) ($item['idbarang'] ?? 0);

                if ($jumlah > 0 && $idbarang > 0) {
                    $iddetail++;

                    DB::insert(
                        "INSERT INTO detail_penjualan
                            (iddetail_penjualan, harga_satuan, jumlah,
                             subtotal, penjualan_idpenjualan, idbarang)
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

    // Menampilkan detail penjualan.
    public function show($id)
    {
        $penjualan = DB::selectOne(
            "SELECT
                p.*,
                u.username,
                m.persentase_margin AS persen_margin
             FROM penjualan p
             JOIN v_user u
                ON u.id_user = p.iduser
             JOIN v_margin_penjualan m
                ON m.id_margin_penjualan = p.idmargin_penjualan
             WHERE p.idpenjualan = ?",
            [$id]
        );

        abort_if(!$penjualan, 404);

        $detail = DB::select(
            "SELECT
                dp.*,
                b.nama_barang AS nama_barang,
                COALESCE((
                    SELECT ks.stok
                    FROM kartu_stok ks
                    WHERE ks.idbarang = dp.idbarang
                    ORDER BY ks.idkartu_stok DESC
                    LIMIT 1
                ), 0) AS stok_sekarang
             FROM detail_penjualan dp
             JOIN v_barang b
                ON b.id_barang = dp.idbarang
             WHERE dp.penjualan_idpenjualan = ?",
            [$id]
        );

        return view('penjualan.show', compact('penjualan', 'detail'));
    }
}
