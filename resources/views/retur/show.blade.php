@extends('layouts.app')
@section('title', 'Detail Retur')

@section('content')
<h2>Retur #{{ $retur->idretur }}</h2>

{{-- Menampilkan informasi utama transaksi retur --}}
<p>
    Dari penerimaan: #{{ $retur->idpenerimaan }}<br>
    Petugas: {{ $retur->username }}<br>
    Waktu: {{ $retur->created_at }}
</p>

{{-- Menampilkan barang yang diretur beserta alasannya --}}
<table>
    <tr><th>Barang</th><th>Jumlah</th><th>Alasan</th></tr>
    @foreach($detail as $d)
    <tr>
        <td>{{ $d->nama_barang }}</td>
        <td>{{ $d->jumlah }}</td>
        <td>{{ $d->alasan }}</td>
    </tr>
    @endforeach
</table>
<p><a href="/retur">Kembali</a></p>
@endsection
