@extends('layouts.app')
@section('title', 'Detail Pengadaan')

@section('content')
<h2>Pengadaan #{{ $pengadaan->idpengadaan }}</h2>

{{-- Menampilkan informasi utama pengadaan --}}
<p>
    Vendor: {{ $pengadaan->nama_vendor }}<br>
    Pemesan: {{ $pengadaan->username }}<br>
    Waktu: {{ $pengadaan->timestamp }}
</p>

{{-- Menampilkan rincian barang yang dipesan --}}
<table>
    <tr>
        <th>Barang</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th>
    </tr>

    @foreach($detail as $d)
    <tr>
        <td>{{ $d->nama_barang }}</td>
        <td>{{ $d->jumlah }}</td>
        <td>{{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
        <td>{{ number_format($d->subtotal, 0, ',', '.') }}</td>
    </tr>
    @endforeach
</table>

{{-- Menampilkan ringkasan total pengadaan --}}
<p>
    Subtotal: {{ number_format($pengadaan->subtotal_nilai, 0, ',', '.') }}<br>
    PPN: {{ number_format($pengadaan->ppn, 0, ',', '.') }}<br>
    <b>Total: {{ number_format($pengadaan->total_nilai, 0, ',', '.') }}</b>
</p>

<a href="/pengadaan">Kembali</a>
@endsection
