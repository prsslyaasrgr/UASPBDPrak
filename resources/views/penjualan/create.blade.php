@extends('layouts.app')
@section('title', 'Tambah Penjualan')

@section('content')
<div class="page-header">
    <div>
        <h2>Tambah Penjualan</h2>
        <div style="color: var(--muted); font-size: 0.85rem;">
            Margin aktif: <span class="badge badge-info">{{ $margin->persen }}%</span>
        </div>
    </div>
    <a href="/penjualan" class="tombol tombol-secondary">Kembali</a>
</div>

<form method="POST" action="/penjualan" id="formPenjualan" style="background:none; border:none; padding:0; display:block;">
    @csrf

    <div class="card" style="padding: 14px 18px; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
        <input type="text" id="cariProduk" placeholder="Cari nama barang..." style="width: 100%; max-width: 340px;">
        <div style="display: flex; gap: 18px; align-items: center; flex-wrap: wrap; font-size: 0.9rem;">
            <div>Subtotal: <strong id="lblSubtotal">Rp 0</strong></div>
            <div>PPN (11%): <strong id="lblPpn">Rp 0</strong></div>
            <div style="font-size: 1.05rem;">Total: <strong id="lblTotal" style="color: #60a5fa;">Rp 0</strong></div>
            <button type="submit">Simpan Penjualan</button>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Barang</th>
                    <th>Satuan</th>
                    <th>Stok</th>
                    <th>Harga Jual</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($barang as $i => $b)
                <tr class="baris-produk" data-nama="{{ strtolower($b->nama) }}" data-harga="{{ (int) $b->harga_jual }}">
                    <td>#{{ $b->idbarang }}</td>
                    <td><strong>{{ $b->nama }}</strong></td>
                    <td>{{ $b->nama_satuan }}</td>
                    <td>
                        @if($b->stok <= 0)
                            <span class="badge badge-danger">Habis</span>
                        @else
                            <span class="badge badge-success">{{ $b->stok }}</span>
                        @endif
                    </td>
                    <td>Rp {{ number_format($b->harga_jual, 0, ',', '.') }}</td>
                    <td>
                        <input type="hidden" name="items[{{ $i }}][idbarang]" value="{{ $b->idbarang }}" {{ $b->stok <= 0 ? 'disabled' : '' }}>
                        <input type="number"
                               class="input-qty"
                               name="items[{{ $i }}][jumlah]"
                               min="0"
                               max="{{ $b->stok }}"
                               value="0"
                               {{ $b->stok <= 0 ? 'disabled' : '' }}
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
        document.querySelectorAll('.baris-produk').forEach(row => {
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

    document.getElementById('cariProduk').addEventListener('input', function (e) {
        const q = e.target.value.toLowerCase().trim();
        document.querySelectorAll('.baris-produk').forEach(row => {
            row.style.display = row.dataset.nama.includes(q) ? '' : 'none';
        });
    });
</script>
@endpush
