@extends('layouts.app')
@section('title', 'Kartu Stok')

@section('content')
<h2>Kartu Stok</h2>

{{-- Memilih barang untuk melihat riwayat stok --}}
<form method="GET" action="/kartu-stok">
    Barang:
    <select name="idbarang">
        <option value="">Semua barang</option>
        @foreach($barang as $b)
            <option value="{{ $b->idbarang }}" {{ $idbarang == $b->idbarang ? 'selected' : '' }}>
                {{ $b->nama }} (stok {{ $b->stok }})
            </option>
        @endforeach
    </select>
    <button type="submit">Filter</button>
</form>

{{-- Menampilkan riwayat barang masuk dan keluar --}}
<table>
    <tr>
        <th>ID</th><th>Barang</th><th>Jenis</th><th>Masuk</th>
        <th>Keluar</th><th>Stok</th><th>ID Transaksi</th><th>Waktu</th>
    </tr>
    @foreach($kartu as $k)
    <tr>
        <td>{{ $k->idkartu_stok }}</td>
        <td>{{ $k->nama_barang }}</td>
        <td>{{ $k->jenis_transaksi == 'M' ? 'M (masuk)' : 'K (keluar)' }}</td>
        <td>{{ $k->masuk }}</td>
        <td>{{ $k->keluar }}</td>
        <td>{{ $k->stok }}</td>
        <td>{{ $k->idtransaksi }}</td>
        <td>{{ $k->created_at }}</td>
    </tr>
    @endforeach
</table>
@endsection
