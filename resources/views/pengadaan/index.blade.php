@extends('layouts.app')
@section('title', 'Pengadaan')

@section('content')
<h2>Pengadaan</h2>

{{-- Tombol untuk membuka form pengadaan baru --}}
<p><a href="/pengadaan/create" class="tombol">+ Buat Pengadaan</a></p>

{{-- Menampilkan daftar transaksi pengadaan --}}
<table>
    <tr>
        <th>ID</th><th>Waktu</th><th>Vendor</th><th>Pemesan</th>
        <th>Subtotal</th><th>PPN</th><th>Total</th><th>Aksi</th>
    </tr>

    @foreach($pengadaan as $p)
    <tr>
        <td>{{ $p->idpengadaan }}</td>
        <td>{{ $p->waktu }}</td>
        <td>{{ $p->nama_vendor }}</td>
        <td>{{ $p->username }}</td>
        <td>{{ number_format($p->subtotal_nilai, 0, ',', '.') }}</td>
        <td>{{ number_format($p->ppn, 0, ',', '.') }}</td>
        <td>{{ number_format($p->total_nilai, 0, ',', '.') }}</td>
        <td><a href="/pengadaan/{{ $p->idpengadaan }}">Detail</a></td>
    </tr>
    @endforeach
</table>
@endsection
