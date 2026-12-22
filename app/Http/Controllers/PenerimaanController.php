<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    public function index()
    {
        // Menampilkan data penerimaan melalui VIEW v_user.
        $penerimaan = DB::select("
            SELECT
                pr.idpenerimaan,
                pr.created_at,
                pr.idpengadaan,
                u.username
            FROM penerimaan AS pr
            JOIN v_user AS u ON u.id_user = pr.iduser
            ORDER BY pr.idpenerimaan DESC
        ");

        // Mengambil pengadaan yang masih memiliki sisa barang.
        $pengadaan = DB::select("
            SELECT
                p.idpengadaan,
                p.timestamp,
                v.nama_vendor,
                p.status
            FROM pengadaan AS p
            JOIN v_vendor AS v ON v.id_vendor = p.vendor_idvendor
            WHERE EXISTS (
                SELECT 1
                FROM detail_pengadaan AS dp
                WHERE dp.idpengadaan = p.idpengadaan
                  AND dp.jumlah > COALESCE((
                      SELECT SUM(dpr.jumlah_terima)
                      FROM detail_penerimaan AS dpr
                      JOIN penerimaan AS pr2
                          ON pr2.idpenerimaan = dpr.idpenerimaan
                      WHERE pr2.idpengadaan = p.idpengadaan
                        AND dpr.barang_idbarang = dp.idbarang
                  ), 0)
            )
            ORDER BY p.idpengadaan DESC
        ");

        $adaPengadaan = count($pengadaan) > 0;

        return view('penerimaan.index', compact(
            'penerimaan',
            'pengadaan',
            'adaPengadaan'
        ));
    }

    public function create(Request $request)
    {
        $idpengadaan = $request->query('idpengadaan');

        // Mengambil daftar pengadaan yang masih memiliki sisa barang.
        $pengadaanList = DB::select("
            SELECT
                p.idpengadaan,
                p.timestamp,
                v.nama_vendor
            FROM pengadaan AS p
            JOIN v_vendor AS v ON v.id_vendor = p.vendor_idvendor
            WHERE EXISTS (
                SELECT 1
                FROM detail_pengadaan AS dp
                WHERE dp.idpengadaan = p.idpengadaan
                  AND dp.jumlah > COALESCE((
                      SELECT SUM(dpr.jumlah_terima)
                      FROM detail_penerimaan AS dpr
                      JOIN penerimaan AS pr2
                          ON pr2.idpenerimaan = dpr.idpenerimaan
                      WHERE pr2.idpengadaan = p.idpengadaan
                        AND dpr.barang_idbarang = dp.idbarang
                  ), 0)
            )
            ORDER BY p.idpengadaan DESC
        ");

        $selectedPengadaan = null;
        $items = collect();

        if ($idpengadaan) {

            // Mengambil pengadaan yang dipilih.
            $selectedPengadaan = DB::selectOne("
                SELECT
                    p.*,
                    v.nama_vendor
                FROM pengadaan AS p
                JOIN v_vendor AS v ON v.id_vendor = p.vendor_idvendor
                WHERE p.idpengadaan = ?
            ", [$idpengadaan]);

            // Mengambil detail barang melalui VIEW v_barang dan v_satuan.
            $items = collect(DB::select("
                SELECT
                    dp.iddetail_pengadaan,
                    dp.idbarang,
                    b.nama_barang,
                    s.nama_satuan,
                    dp.harga_satuan,
                    dp.jumlah AS jumlah_pesan,
                    COALESCE((
                        SELECT SUM(dpr.jumlah_terima)
                        FROM detail_penerimaan AS dpr
                        JOIN penerimaan AS pr
                            ON pr.idpenerimaan = dpr.idpenerimaan
                        WHERE pr.idpengadaan = dp.idpengadaan
                          AND dpr.barang_idbarang = dp.idbarang
                    ), 0) AS sudah_diterima
                FROM detail_pengadaan AS dp
                JOIN v_barang AS b
                    ON b.id_barang = dp.idbarang
                LEFT JOIN v_satuan AS s
                    ON s.nama_satuan = b.nama_satuan
                WHERE dp.idpengadaan = ?
            ", [$idpengadaan]))->map(function ($row) {
                $row->sisa = max(
                    0,
                    (int) $row->jumlah_pesan - (int) $row->sudah_diterima
                );

                return $row;
            });
        }

        return view('penerimaan.create', compact(
            'pengadaanList',
            'selectedPengadaan',
            'items'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idpengadaan' => 'required|integer',
            'items' => 'required|array',
        ]);

        $idpengadaan = (int) $request->idpengadaan;
        $iduser = session('iduser');

        DB::beginTransaction();

        try {

            // Membuat ID penerimaan baru.
            $lastId = DB::selectOne("
                SELECT COALESCE(MAX(idpenerimaan), 0) AS id_terakhir
                FROM penerimaan
            ");

            $newId = (int) $lastId->id_terakhir + 1;

            if ($newId == 1) {
                $newId = 7001;
            }

            // Membuat ID detail penerimaan baru.
            $lastDetailId = DB::selectOne("
                SELECT COALESCE(MAX(iddetail_penerimaan), 0) AS id_terakhir
                FROM detail_penerimaan
            ");

            $nextDetailId = (int) $lastDetailId->id_terakhir + 1;

            if ($nextDetailId == 1) {
                $nextDetailId = 8001;
            }

            $validItems = [];

            // Validasi setiap barang yang akan diterima.
            foreach ($request->items as $item) {

                $idbarang = (int) ($item['idbarang'] ?? 0);
                $qtyTerima = (int) ($item['jumlah_terima'] ?? 0);

                if ($qtyTerima <= 0) {
                    continue;
                }

                // Mengambil detail barang dari pengadaan.
                $detailPesan = DB::selectOne("
                    SELECT jumlah, harga_satuan
                    FROM detail_pengadaan
                    WHERE idpengadaan = ?
                      AND idbarang = ?
                ", [$idpengadaan, $idbarang]);

                if (!$detailPesan) {
                    continue;
                }

                // Menghitung jumlah barang yang sudah diterima.
                $hasilTerima = DB::selectOne("
                    SELECT COALESCE(SUM(dpr.jumlah_terima), 0) AS total_diterima
                    FROM detail_penerimaan AS dpr
                    JOIN penerimaan AS pr
                        ON pr.idpenerimaan = dpr.idpenerimaan
                    WHERE pr.idpengadaan = ?
                      AND dpr.barang_idbarang = ?
                ", [$idpengadaan, $idbarang]);

                $sudahDiterima = (int) $hasilTerima->total_diterima;

                // Menghitung sisa barang yang belum diterima.
                $sisa = (int) $detailPesan->jumlah - $sudahDiterima;

                if ($qtyTerima > $sisa) {
                    DB::rollBack();

                    return back()->with(
                        'error',
                        "Jumlah terima melebihi sisa pesanan (sisa maksimal: {$sisa})."
                    );
                }

                $validItems[] = [
                    'idbarang' => $idbarang,
                    'jumlah_terima' => $qtyTerima,
                    'harga_satuan_terima' => (int) $detailPesan->harga_satuan,
                    'sub_total_terima' => $qtyTerima * (int) $detailPesan->harga_satuan,
                ];
            }

            if (empty($validItems)) {
                DB::rollBack();

                return back()->with(
                    'error',
                    'Masukkan minimal 1 barang dengan jumlah terima lebih dari 0.'
                );
            }

            // Menyimpan data utama penerimaan.
            DB::insert("
                INSERT INTO penerimaan
                    (idpenerimaan, created_at, status, idpengadaan, iduser)
                VALUES (?, ?, ?, ?, ?)
            ", [
                $newId,
                now(),
                '1',
                $idpengadaan,
                $iduser,
            ]);

            // Menyimpan setiap detail barang yang diterima.
            foreach ($validItems as $v) {

                DB::insert("
                    INSERT INTO detail_penerimaan
                        (
                            iddetail_penerimaan,
                            idpenerimaan,
                            barang_idbarang,
                            jumlah_terima,
                            harga_satuan_terima,
                            sub_total_terima
                        )
                    VALUES (?, ?, ?, ?, ?, ?)
                ", [
                    $nextDetailId++,
                    $newId,
                    $v['idbarang'],
                    $v['jumlah_terima'],
                    $v['harga_satuan_terima'],
                    $v['sub_total_terima'],
                ]);

                // INSERT otomatis memicu trigger after_detail_penerimaan_insert.
            }

            // Memeriksa apakah seluruh barang pengadaan sudah diterima.
            $cekBelumLengkap = DB::selectOne("
                SELECT EXISTS (
                    SELECT 1
                    FROM detail_pengadaan AS dp
                    WHERE dp.idpengadaan = ?
                      AND dp.jumlah > COALESCE((
                          SELECT SUM(dpr.jumlah_terima)
                          FROM detail_penerimaan AS dpr
                          JOIN penerimaan AS pr
                              ON pr.idpenerimaan = dpr.idpenerimaan
                          WHERE pr.idpengadaan = dp.idpengadaan
                            AND dpr.barang_idbarang = dp.idbarang
                      ), 0)
                ) AS belum_lengkap
            ", [$idpengadaan]);

            $belumLengkap = (bool) $cekBelumLengkap->belum_lengkap;

            // Memperbarui status pengadaan.
            DB::update("
                UPDATE pengadaan
                SET status = ?
                WHERE idpengadaan = ?
            ", [
                $belumLengkap ? 'P' : 'S',
                $idpengadaan,
            ]);

            DB::commit();

            $pesan = $belumLengkap
                ? 'Penerimaan sebagian berhasil disimpan. Pengadaan masih berstatus Proses karena masih ada sisa barang.'
                : 'Penerimaan berhasil disimpan dan seluruh pesanan pengadaan telah selesai.';

            return redirect('/penerimaan')->with('ok', $pesan);

        } catch (\Throwable $e) {

            DB::rollBack();

            return back()->with(
                'error',
                'Gagal menyimpan penerimaan: ' . $e->getMessage()
            );
        }
    }

    public function show($id)
    {
        // Mengambil data penerimaan melalui VIEW v_user.
        $penerimaan = DB::selectOne("
            SELECT
                pr.*,
                u.username
            FROM penerimaan AS pr
            JOIN v_user AS u ON u.id_user = pr.iduser
            WHERE pr.idpenerimaan = ?
        ", [$id]);

        abort_if(!$penerimaan, 404);

        // Mengambil detail barang melalui VIEW v_barang dan v_satuan.
        $detail = DB::select("
            SELECT
                dpr.iddetail_penerimaan,
                b.id_barang AS idbarang,
                b.nama_barang,
                s.nama_satuan,
                dpr.jumlah_terima,
                dpr.harga_satuan_terima,
                dpr.sub_total_terima
            FROM detail_penerimaan AS dpr
            JOIN v_barang AS b
                ON b.id_barang = dpr.barang_idbarang
            LEFT JOIN v_satuan AS s
                ON s.nama_satuan = b.nama_satuan
            WHERE dpr.idpenerimaan = ?
        ", [$id]);

        return view('penerimaan.show', compact(
            'penerimaan',
            'detail'
        ));
    }
}
