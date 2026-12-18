@extends('layouts.app')
@section('title', 'Detail Penjualan #' . $penjualan->idpenjualan)

@section('content')
<div class="page-header">
    <h2>Detail Penjualan #{{ $penjualan->idpenjualan }}</h2>
    <a href="/penjualan" class="tombol tombol-secondary">Kembali</a>
</div>

<div class="card" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 14px;">
    <div>
        <div class="stat-label">Tanggal</div>
        <strong>{{ $penjualan->created_at }}</strong>
    </div>
    <div>
        <div class="stat-label">User</div>
        <strong>{{ $penjualan->username }}</strong>
    </div>
    <div>
        <div class="stat-label">Margin</div>
        <strong>{{ $penjualan->persen_margin }}%</strong>
    </div>
    <div>
        <div class="stat-label">Subtotal</div>
        <strong>Rp {{ number_format($penjualan->subtotal_nilai, 0, ',', '.') }}</strong>
    </div>
    <div>
        <div class="stat-label">PPN 11%</div>
        <strong>Rp {{ number_format($penjualan->ppn, 0, ',', '.') }}</strong>
    </div>
    <div>
        <div class="stat-label">Total</div>
        <strong style="color: #60a5fa; font-size: 1.05rem;">Rp {{ number_format($penjualan->total_nilai, 0, ',', '.') }}</strong>
    </div>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Subtotal</th>
                <th>Stok Sekarang</th>
            </tr>
        </thead>
        <tbody>
            @foreach($detail as $d)
            <tr>
                <td><strong>{{ $d->nama_barang }}</strong></td>
                <td>{{ $d->jumlah }}</td>
                <td>Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                <td>{{ $d->stok_sekarang }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
