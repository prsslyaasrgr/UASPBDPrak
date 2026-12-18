@extends('layouts.app')
@section('title', 'Detail Penerimaan')

@section('content')
<h2>Penerimaan #{{ $penerimaan->idpenerimaan }}</h2>

{{-- Menampilkan informasi utama penerimaan --}}
<p>
    Dari pengadaan: #{{ $penerimaan->idpengadaan }}<br>
    Penerima: {{ $penerimaan->username }}<br>
    Waktu: {{ $penerimaan->created_at }}
</p>

{{-- Menampilkan rincian barang yang diterima --}}
<table>
    <tr><th>ID Detail</th><th>Barang</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr>
    @foreach($detail as $d)
    <tr>
        <td>{{ $d->iddetail_penerimaan }}</td>
        <td>{{ $d->nama_barang }}</td>
        <td>{{ $d->jumlah_terima }}</td>
        <td>{{ number_format($d->harga_satuan_terima, 0, ',', '.') }}</td>
        <td>{{ number_format($d->sub_total_terima, 0, ',', '.') }}</td>
    </tr>
    @endforeach
</table>
<p><a href="/penerimaan">Kembali</a></p>
@endsection
