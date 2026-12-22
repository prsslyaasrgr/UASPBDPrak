<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengadaanController extends Controller
{
    // Menampilkan daftar pengadaan.
    public function index()
    {
        $pengadaan = DB::select(
            "SELECT
                p.idpengadaan,
                p.`timestamp` AS waktu,
                v.nama_vendor,
                u.username,
                p.subtotal_nilai,
                p.ppn,
                p.total_nilai
             FROM pengadaan p
             JOIN v_vendor v
                ON v.id_vendor = p.vendor_idvendor
             JOIN v_user u
                ON u.id_user = p.user_iduser
             ORDER BY p.idpengadaan DESC"
        );

        return view('pengadaan.index', compact('pengadaan'));
    }

    // Menampilkan form tambah pengadaan.
    public function create()
    {
        $vendor = DB::select(
            "SELECT
                id_vendor AS idvendor,
                nama_vendor
             FROM v_vendor
             WHERE status_vendor = '1'"
        );

        $barang = DB::select(
            "SELECT
                id_barang AS idbarang,
                nama_barang,
                harga_barang AS harga
             FROM v_barang
             WHERE status_barang = 1
             ORDER BY nama_barang"
        );

        return view('pengadaan.create', compact('vendor', 'barang'));
    }

    // Menyimpan pengadaan dan detail barang.
    public function store(Request $request)
    {
        $request->validate([
            'idvendor' => 'required',
        ]);

        $items = $request->input('items', []);

        // Mengambil harga resmi barang melalui VIEW v_barang.
        $hargaDb = collect(DB::select(
            "SELECT
                id_barang AS idbarang,
                harga_barang AS harga
             FROM v_barang
             WHERE status_barang = 1"
        ))->pluck('harga', 'idbarang');

        $validItems = [];
        $subtotal = 0;

        foreach ($items as $item) {
            $jumlah = (int) ($item['jumlah'] ?? 0);
            $idbarang = (int) ($item['idbarang'] ?? 0);

            if ($jumlah > 0 && isset($hargaDb[$idbarang])) {
                $hargaSatuan = (int) $hargaDb[$idbarang];
                $sub = $jumlah * $hargaSatuan;
                $subtotal += $sub;

                $validItems[] = [
                    'idbarang' => $idbarang,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal' => $sub,
                ];
            }
        }

        if ($subtotal == 0 || empty($validItems)) {
            return back()->with('error', 'Isi minimal satu barang');
        }

        $ppn = round($subtotal * 0.11);
        $total = $subtotal + $ppn;

        DB::transaction(function () use (
            $request,
            $validItems,
            $subtotal,
            $ppn,
            $total
        ) {
            $idpengadaan = DB::selectOne(
                "SELECT COALESCE(MAX(idpengadaan), 5000) + 1 AS id
                 FROM pengadaan"
            )->id;

            DB::insert(
                "INSERT INTO pengadaan
                    (idpengadaan, `timestamp`, user_iduser, status,
                     vendor_idvendor, subtotal_nilai, ppn, total_nilai)
                 VALUES (?, NOW(), ?, '1', ?, ?, ?, ?)",
                [
                    $idpengadaan,
                    session('iduser'),
                    $request->idvendor,
                    $subtotal,
                    $ppn,
                    $total
                ]
            );

            $iddetail = DB::selectOne(
                "SELECT COALESCE(MAX(iddetail_pengadaan), 6000) AS id
                 FROM detail_pengadaan"
            )->id;

            foreach ($validItems as $item) {
                $iddetail++;

                DB::insert(
                    "INSERT INTO detail_pengadaan
                        (iddetail_pengadaan, harga_satuan, jumlah,
                         subtotal, idbarang, idpengadaan)
                     VALUES (?, ?, ?, ?, ?, ?)",
                    [
                        $iddetail,
                        $item['harga_satuan'],
                        $item['jumlah'],
                        $item['subtotal'],
                        $item['idbarang'],
                        $idpengadaan
                    ]
                );
            }
        });

        return redirect('/pengadaan')
            ->with('ok', 'Pengadaan berhasil disimpan');
    }

    // Menampilkan detail pengadaan.
    public function show($id)
    {
        $pengadaan = DB::selectOne(
            "SELECT
                p.*,
                v.nama_vendor,
                u.username
             FROM pengadaan p
             JOIN v_vendor v
                ON v.id_vendor = p.vendor_idvendor
             JOIN v_user u
                ON u.id_user = p.user_iduser
             WHERE p.idpengadaan = ?",
            [$id]
        );

        $detail = DB::select(
            "SELECT
                dp.*,
                b.nama_barang
             FROM detail_pengadaan dp
             JOIN v_barang b
                ON b.id_barang = dp.idbarang
             WHERE dp.idpengadaan = ?",
            [$id]
        );

        return view('pengadaan.show', compact('pengadaan', 'detail'));
    }
}
