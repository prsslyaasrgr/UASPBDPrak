<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerimaanController extends Controller
{
    public function index()
    {
        $penerimaan = DB::table('penerimaan as pr')
            ->join('user as u', 'u.iduser', '=', 'pr.iduser')
            ->select(
                'pr.idpenerimaan',
                'pr.created_at',
                'pr.idpengadaan',
                'u.username'
            )
            ->orderByDesc('pr.idpenerimaan')
            ->get();

        // Ambil semua pengadaan yang masih memiliki sisa barang belum diterima
        $pengadaan = DB::table('pengadaan as p')
            ->join('vendor as v', 'v.idvendor', '=', 'p.vendor_idvendor')
            ->select('p.idpengadaan', 'p.timestamp', 'v.nama_vendor', 'p.status')
            ->whereExists(function ($q) {
                $q->select(DB::raw(1))
                    ->from('detail_pengadaan as dp')
                    ->whereColumn('dp.idpengadaan', 'p.idpengadaan')
                    ->whereRaw('dp.jumlah > COALESCE((
                        SELECT SUM(dpr.jumlah_terima)
                        FROM detail_penerimaan as dpr
                        JOIN penerimaan as pr2 ON pr2.idpenerimaan = dpr.idpenerimaan
                        WHERE pr2.idpengadaan = p.idpengadaan
                          AND dpr.barang_idbarang = dp.idbarang
                    ), 0)');
            })
            ->orderByDesc('p.idpengadaan')
            ->get();

        $adaPengadaan = $pengadaan->isNotEmpty();

        return view('penerimaan.index', compact('penerimaan', 'pengadaan', 'adaPengadaan'));
    }

    public function create(Request $request)
    {
        $idpengadaan = $request->query('idpengadaan');

        $pengadaanList = DB::table('pengadaan as p')
            ->join('vendor as v', 'v.idvendor', '=', 'p.vendor_idvendor')
            ->select('p.idpengadaan', 'p.timestamp', 'v.nama_vendor')
            ->whereExists(function ($q) {
                $q->select(DB::raw(1))
                    ->from('detail_pengadaan as dp')
                    ->whereColumn('dp.idpengadaan', 'p.idpengadaan')
                    ->whereRaw('dp.jumlah > COALESCE((
                        SELECT SUM(dpr.jumlah_terima)
                        FROM detail_penerimaan as dpr
                        JOIN penerimaan as pr2 ON pr2.idpenerimaan = dpr.idpenerimaan
                        WHERE pr2.idpengadaan = p.idpengadaan
                          AND dpr.barang_idbarang = dp.idbarang
                    ), 0)');
            })
            ->orderByDesc('p.idpengadaan')
            ->get();

        $selectedPengadaan = null;
        $items = collect();

        if ($idpengadaan) {
            $selectedPengadaan = DB::table('pengadaan as p')
                ->join('vendor as v', 'v.idvendor', '=', 'p.vendor_idvendor')
                ->select('p.*', 'v.nama_vendor')
                ->where('p.idpengadaan', $idpengadaan)
                ->first();

            $items = DB::table('detail_pengadaan as dp')
                ->join('barang as b', 'b.idbarang', '=', 'dp.idbarang')
                ->leftJoin('satuan as s', 's.idsatuan', '=', 'b.idsatuan')
                ->where('dp.idpengadaan', $idpengadaan)
                ->select(
                    'dp.iddetail_pengadaan',
                    'dp.idbarang',
                    'b.nama as nama_barang',
                    's.nama_satuan',
                    'dp.harga_satuan',
                    'dp.jumlah as jumlah_pesan',
                    DB::raw('COALESCE((
                        SELECT SUM(dpr.jumlah_terima)
                        FROM detail_penerimaan as dpr
                        JOIN penerimaan as pr ON pr.idpenerimaan = dpr.idpenerimaan
                        WHERE pr.idpengadaan = dp.idpengadaan
                          AND dpr.barang_idbarang = dp.idbarang
                    ), 0) as sudah_diterima')
                )
                ->get()
                ->map(function ($row) {
                    $row->sisa = max(0, (int) $row->jumlah_pesan - (int) $row->sudah_diterima);
                    return $row;
                });
        }

        return view('penerimaan.create', compact('pengadaanList', 'selectedPengadaan', 'items'));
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
            $lastId = (int) DB::table('penerimaan')->max('idpenerimaan');
            $newId = $lastId > 0 ? $lastId + 1 : 7001;

            $lastDetailId = (int) DB::table('detail_penerimaan')->max('iddetail_penerimaan');
            $nextDetailId = $lastDetailId > 0 ? $lastDetailId + 1 : 8001;

            $validItems = [];
            foreach ($request->items as $item) {
                $idbarang = (int) ($item['idbarang'] ?? 0);
                $qtyTerima = (int) ($item['jumlah_terima'] ?? 0);

                if ($qtyTerima <= 0) {
                    continue;
                }

                $detailPesan = DB::table('detail_pengadaan')
                    ->where('idpengadaan', $idpengadaan)
                    ->where('idbarang', $idbarang)
                    ->first();

                if (!$detailPesan) {
                    continue;
                }

                $sudahDiterima = (int) DB::table('detail_penerimaan as dpr')
                    ->join('penerimaan as pr', 'pr.idpenerimaan', '=', 'dpr.idpenerimaan')
                    ->where('pr.idpengadaan', $idpengadaan)
                    ->where('dpr.barang_idbarang', $idbarang)
                    ->sum('dpr.jumlah_terima');

                $sisa = (int) $detailPesan->jumlah - $sudahDiterima;

                if ($qtyTerima > $sisa) {
                    DB::rollBack();
                    return back()->with('error', "Jumlah terima melebihi sisa pesanan (sisa maksimal: {$sisa}).");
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
                return back()->with('error', 'Masukkan minimal 1 barang dengan jumlah terima lebih dari 0.');
            }

            DB::table('penerimaan')->insert([
                'idpenerimaan' => $newId,
                'created_at' => now(),
                'status' => '1',
                'idpengadaan' => $idpengadaan,
                'iduser' => $iduser,
            ]);

            foreach ($validItems as $v) {
                DB::table('detail_penerimaan')->insert([
                    'iddetail_penerimaan' => $nextDetailId++,
                    'idpenerimaan' => $newId,
                    'barang_idbarang' => $v['idbarang'],
                    'jumlah_terima' => $v['jumlah_terima'],
                    'harga_satuan_terima' => $v['harga_satuan_terima'],
                    'sub_total_terima' => $v['sub_total_terima'],
                ]);
            }

            // Cek apakah seluruh item pengadaan sudah diterima 100%
            $belumLengkap = DB::table('detail_pengadaan as dp')
                ->where('dp.idpengadaan', $idpengadaan)
                ->whereRaw('dp.jumlah > COALESCE((
                    SELECT SUM(dpr.jumlah_terima)
                    FROM detail_penerimaan as dpr
                    JOIN penerimaan as pr ON pr.idpenerimaan = dpr.idpenerimaan
                    WHERE pr.idpengadaan = dp.idpengadaan
                      AND dpr.barang_idbarang = dp.idbarang
                ), 0)')
                ->exists();

            DB::table('pengadaan')
                ->where('idpengadaan', $idpengadaan)
                ->update(['status' => $belumLengkap ? 'P' : 'S']);

            DB::commit();

            $pesan = $belumLengkap
                ? 'Penerimaan sebagian berhasil disimpan. Pengadaan masih berstatus Proses karena masih ada sisa barang.'
                : 'Penerimaan berhasil disimpan dan seluruh pesanan pengadaan telah selesai.';

            return redirect('/penerimaan')->with('ok', $pesan);
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyimpan penerimaan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $penerimaan = DB::table('penerimaan as pr')
            ->join('user as u', 'u.iduser', '=', 'pr.iduser')
            ->where('pr.idpenerimaan', $id)
            ->select('pr.*', 'u.username')
            ->first();

        abort_if(!$penerimaan, 404);

        $detail = DB::table('detail_penerimaan as dpr')
            ->join('barang as b', 'b.idbarang', '=', 'dpr.barang_idbarang')
            ->leftJoin('satuan as s', 's.idsatuan', '=', 'b.idsatuan')
            ->where('dpr.idpenerimaan', $id)
            ->select(
                'dpr.iddetail_penerimaan',
                'b.idbarang',
                'b.nama as nama_barang',
                's.nama_satuan',
                'dpr.jumlah_terima',
                'dpr.harga_satuan_terima',
                'dpr.sub_total_terima'
            )
            ->get();

        return view('penerimaan.show', compact('penerimaan', 'detail'));
    }
}
