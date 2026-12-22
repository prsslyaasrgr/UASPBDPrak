<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReturController extends Controller
{
    /**
     * Menghitung kuota maksimal retur berdasarkan sisa penerimaan
     * dan stok barang yang belum terjual (FIFO).
     */
    private function hitungKuotaRetur(): array
    {
        // Mengambil stok terbaru setiap barang.
        $stokRows = DB::select(
            "SELECT
                b.id_barang AS idbarang,
                COALESCE((
                    SELECT ks.stok
                    FROM kartu_stok ks
                    WHERE ks.idbarang = b.id_barang
                    ORDER BY ks.idkartu_stok DESC
                    LIMIT 1
                ), 0) AS stok
             FROM v_barang b"
        );

        $stokTersedia = [];

        foreach ($stokRows as $s) {
            $stokTersedia[(int) $s->idbarang] = max(0, (int) $s->stok);
        }

        // Mengurutkan penerimaan dari terbaru ke terlama.
        $detailRows = DB::select(
            "SELECT
                dpr.iddetail_penerimaan,
                dpr.barang_idbarang AS idbarang,
                dpr.jumlah_terima,
                COALESCE((
                    SELECT SUM(dr.jumlah)
                    FROM detail_retur dr
                    WHERE dr.iddetail_penerimaan = dpr.iddetail_penerimaan
                ), 0) AS sudah_diretur
             FROM detail_penerimaan dpr
             JOIN penerimaan pr
                ON pr.idpenerimaan = dpr.idpenerimaan
             ORDER BY pr.idpenerimaan DESC,
                      dpr.iddetail_penerimaan DESC"
        );

        $kuota = [];

        foreach ($detailRows as $row) {
            $idDetail = (int) $row->iddetail_penerimaan;
            $idBarang = (int) $row->idbarang;

            $sisaTerima = max(
                0,
                (int) $row->jumlah_terima - (int) $row->sudah_diretur
            );

            $sisaStokBarang = $stokTersedia[$idBarang] ?? 0;

            $bisaRetur = min($sisaTerima, $sisaStokBarang);
            $kuota[$idDetail] = $bisaRetur;

            // Mengurangi alokasi stok untuk batch penerimaan yang lebih lama.
            $stokTersedia[$idBarang] = max(
                0,
                $sisaStokBarang - $bisaRetur
            );
        }

        return $kuota;
    }

    public function index()
    {
        // Mengambil data retur dan username melalui VIEW v_user.
        $retur = DB::select(
            "SELECT
                r.idretur,
                r.created_at,
                r.idpenerimaan,
                u.username
             FROM retur r
             JOIN v_user u ON u.id_user = r.iduser
             ORDER BY r.idretur DESC"
        );

        $kuota = $this->hitungKuotaRetur();
        $adaRetur = collect($kuota)->contains(fn ($qty) => $qty > 0);

        return view('retur.index', compact('retur', 'adaRetur'));
    }

    public function create(Request $request)
    {
        $idpenerimaan = $request->query('idpenerimaan');
        $kuota = $this->hitungKuotaRetur();

        // Mengumpulkan detail penerimaan yang masih memiliki kuota retur.
        $validDetailIds = array_keys(
            array_filter($kuota, fn ($qty) => $qty > 0)
        );

        $penerimaan = [];

        if (!empty($validDetailIds)) {
            $placeholders = implode(
                ',',
                array_fill(0, count($validDetailIds), '?')
            );

            $penerimaan = DB::select(
                "SELECT DISTINCT
                    pr.idpenerimaan,
                    pr.created_at
                 FROM penerimaan pr
                 JOIN detail_penerimaan dpr
                    ON dpr.idpenerimaan = pr.idpenerimaan
                 WHERE dpr.iddetail_penerimaan IN ({$placeholders})
                 ORDER BY pr.idpenerimaan DESC",
                $validDetailIds
            );
        }

        $detail = [];

        if ($idpenerimaan) {
            // Mengambil detail barang melalui VIEW v_barang dan v_satuan.
            $rows = DB::select(
                "SELECT
                    dpr.iddetail_penerimaan,
                    dpr.barang_idbarang AS idbarang,
                    b.nama_barang,
                    s.nama_satuan,
                    dpr.jumlah_terima,
                    COALESCE((
                        SELECT SUM(dr.jumlah)
                        FROM detail_retur dr
                        WHERE dr.iddetail_penerimaan = dpr.iddetail_penerimaan
                    ), 0) AS sudah_diretur
                 FROM detail_penerimaan dpr
                 JOIN v_barang b
                    ON b.id_barang = dpr.barang_idbarang
                 LEFT JOIN v_satuan s
                    ON s.id_satuan = b.id_satuan
                 WHERE dpr.idpenerimaan = ?",
                [$idpenerimaan]
            );

            foreach ($rows as $row) {
                $maksRetur = $kuota[(int) $row->iddetail_penerimaan] ?? 0;

                // Hanya menampilkan barang yang masih memiliki kuota retur.
                if ($maksRetur > 0) {
                    $row->maks_retur = $maksRetur;
                    $detail[] = $row;
                }
            }
        }

        return view('retur.create', compact(
            'penerimaan',
            'idpenerimaan',
            'detail'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idpenerimaan' => 'required|integer',
            'items' => 'required|array',
        ]);

        $idpenerimaan = (int) $request->idpenerimaan;
        $items = $request->input('items', []);

        DB::beginTransaction();

        try {
            $kuota = $this->hitungKuotaRetur();
            $validItems = [];

            foreach ($items as $item) {
                $idDetailPenerimaan = (int) (
                    $item['iddetail_penerimaan'] ?? 0
                );

                $jumlah = (int) ($item['jumlah'] ?? 0);
                $alasan = trim((string) ($item['alasan'] ?? ''));

                if ($jumlah <= 0 || $idDetailPenerimaan <= 0) {
                    continue;
                }

                $dp = DB::selectOne(
                    "SELECT iddetail_penerimaan
                     FROM detail_penerimaan
                     WHERE iddetail_penerimaan = ?
                       AND idpenerimaan = ?",
                    [$idDetailPenerimaan, $idpenerimaan]
                );

                if (!$dp) {
                    continue;
                }

                $maksRetur = $kuota[$idDetailPenerimaan] ?? 0;

                if ($jumlah > $maksRetur) {
                    DB::rollBack();

                    return back()->with(
                        'error',
                        "Jumlah retur melebihi stok belum terjual (maksimal: {$maksRetur})."
                    );
                }

                $validItems[] = [
                    'iddetail_penerimaan' => $idDetailPenerimaan,
                    'jumlah' => $jumlah,
                    'alasan' => $alasan !== '' ? $alasan : 'Retur barang',
                ];
            }

            if (empty($validItems)) {
                DB::rollBack();

                return back()->with(
                    'error',
                    'Masukkan minimal 1 barang dengan jumlah retur lebih dari 0.'
                );
            }

            // Membuat ID retur baru.
            $idretur = DB::selectOne(
                "SELECT COALESCE(MAX(idretur), 9000) + 1 AS id
                 FROM retur"
            )->id;

            DB::insert(
                "INSERT INTO retur
                    (idretur, created_at, idpenerimaan, iduser)
                 VALUES (?, NOW(), ?, ?)",
                [$idretur, $idpenerimaan, session('iduser')]
            );

            // Membuat ID detail retur baru.
            $iddetailRetur = DB::selectOne(
                "SELECT COALESCE(MAX(iddetail_retur), 10000) AS id
                 FROM detail_retur"
            )->id;

            foreach ($validItems as $v) {
                $iddetailRetur++;

                DB::insert(
                    "INSERT INTO detail_retur
                        (iddetail_retur, jumlah, alasan, idretur,
                         iddetail_penerimaan)
                     VALUES (?, ?, ?, ?, ?)",
                    [
                        $iddetailRetur,
                        $v['jumlah'],
                        $v['alasan'],
                        $idretur,
                        $v['iddetail_penerimaan'],
                    ]
                );

                // INSERT otomatis memicu trigger after_detail_retur_insert.
            }

            DB::commit();

            return redirect('/retur')
                ->with('ok', 'Retur barang berhasil disimpan.');

        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with(
                'error',
                'Gagal menyimpan retur: ' . $e->getMessage()
            );
        }
    }

    public function show($id)
    {
        // Mengambil data retur dan username melalui VIEW v_user.
        $retur = DB::selectOne(
            "SELECT
                r.*,
                u.username
             FROM retur r
             JOIN v_user u ON u.id_user = r.iduser
             WHERE r.idretur = ?",
            [$id]
        );

        abort_if(!$retur, 404);

        // Mengambil nama barang melalui VIEW v_barang.
        $detail = DB::select(
            "SELECT
                dr.*,
                b.nama_barang AS nama_barang
             FROM detail_retur dr
             JOIN detail_penerimaan dpr
                ON dpr.iddetail_penerimaan = dr.iddetail_penerimaan
             JOIN v_barang b
                ON b.id_barang = dpr.barang_idbarang
             WHERE dr.idretur = ?",
            [$id]
        );

        return view('retur.show', compact('retur', 'detail'));
    }
}
