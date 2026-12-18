@extends('layouts.app')
@section('title', 'Penerimaan')

@section('content')
@php
    $bisaTerima = $adaPengadaan ?? (isset($pengadaan) && count($pengadaan) > 0);
@endphp

<div class="page-header">
    <h2>Penerimaan</h2>
    @if($bisaTerima)
        <a href="/penerimaan/create" class="tombol">+ Terima Barang dari Pengadaan</a>
    @endif
</div>

@if(!$bisaTerima)
    <p>Belum ada pengadaan yang dapat diterima. Buat pengadaan terlebih dahulu atau periksa pengadaan yang sudah diterima.</p>
@endif

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Waktu</th>
                <th>Pengadaan</th>
                <th>Penerima</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penerimaan as $p)
            <tr>
                <td>{{ $p->idpenerimaan }}</td>
                <td>{{ $p->created_at }}</td>
                <td>#{{ $p->idpengadaan }}</td>
                <td>{{ $p->username }}</td>
                <td><a href="/penerimaan/{{ $p->idpenerimaan }}">Detail</a></td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; color:var(--muted);">Belum ada data penerimaan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
