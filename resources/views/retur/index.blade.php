@extends('layouts.app')
@section('title', 'Retur')

@section('content')
<h2>Retur</h2>

{{-- Tombol retur muncul jika masih ada barang yang bisa diretur --}}
@if($adaRetur)
    <p><a href="/retur/create" class="tombol">+ Buat Retur</a></p>
@else
    <p>Tidak ada barang yang dapat diretur. Semua barang yang diterima sudah habis kuota retur atau belum ada penerimaan.</p>
@endif

{{-- Menampilkan daftar transaksi retur --}}
<table>
    <tr><th>ID</th><th>Waktu</th><th>Penerimaan</th><th>Petugas</th><th>Aksi</th></tr>
    @forelse($retur as $r)
    <tr>
        <td>{{ $r->idretur }}</td>
        <td>{{ $r->created_at }}</td>
        <td>#{{ $r->idpenerimaan }}</td>
        <td>{{ $r->username }}</td>
        <td><a href="/retur/{{ $r->idretur }}">Detail</a></td>
    </tr>
    @empty
    <tr><td colspan="5">Belum ada data retur.</td></tr>
    @endforelse
</table>
@endsection
