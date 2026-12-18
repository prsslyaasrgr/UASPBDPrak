@extends('layouts.app')
@section('title', 'Tambah Pengadaan')

@section('content')
<div class="page-header">
    <h2>Tambah Pengadaan</h2>
    <a href="/pengadaan" class="tombol tombol-secondary">Kembali</a>
</div>

<form method="POST" action="/pengadaan" style="background:none; border:none; padding:0; display:block;">
    @csrf

    <div class="card" style="padding: 14px 18px; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
            <label style="font-weight: 600;">Vendor:</label>
            <select name="idvendor" required>
                <option value="">-- Pilih Vendor --</option>
                @foreach($vendor as $v)
                    <option value="{{ $v->idvendor }}">{{ $v->nama_vendor }}</option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; gap: 18px; align-items: center; flex-wrap: wrap; font-size: 0.9rem;">
            <div>Subtotal: <strong id="lblSubtotal">Rp 0</strong></div>
            <div>PPN (11%): <strong id="lblPpn">Rp 0</strong></div>
            <div style="font-size: 1.05rem;">Total: <strong id="lblTotal" style="color: #60a5fa;">Rp 0</strong></div>
            <button type="submit">Simpan Pengadaan</button>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Barang</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barang as $i => $b)
                <tr class="baris-barang" data-harga="{{ (int) $b->harga }}">
                    <td>#{{ $b->idbarang }}</td>
                    <td><strong>{{ $b->nama_barang }}</strong></td>
                    <td>
                        Rp {{ number_format($b->harga, 0, ',', '.') }}
                        <input type="hidden" name="items[{{ $i }}][idbarang]" value="{{ $b->idbarang }}">
                        <input type="hidden" name="items[{{ $i }}][harga_satuan]" value="{{ (int) $b->harga }}">
                    </td>
                    <td>
                        <input type="number"
                               class="input-qty"
                               name="items[{{ $i }}][jumlah]"
                               min="0"
                               value="0"
                               oninput="hitungTotal()">
                    </td>
                    <td class="cell-subtotal">Rp 0</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</form>
@endsection

@push('scripts')
<script>
    function formatRp(n) {
        return 'Rp ' + Math.round(n).toLocaleString('id-ID');
    }

    function hitungTotal() {
        let subtotal = 0;
        document.querySelectorAll('.baris-barang').forEach(row => {
            const harga = parseInt(row.dataset.harga, 10) || 0;
            const qty = parseInt(row.querySelector('.input-qty').value, 10) || 0;
            const sub = harga * qty;
            subtotal += sub;
            row.querySelector('.cell-subtotal').textContent = formatRp(sub);
        });

        const ppn = Math.round(subtotal * 0.11);
        const total = subtotal + ppn;

        document.getElementById('lblSubtotal').textContent = formatRp(subtotal);
        document.getElementById('lblPpn').textContent = formatRp(ppn);
        document.getElementById('lblTotal').textContent = formatRp(total);
    }
</script>
@endpush
