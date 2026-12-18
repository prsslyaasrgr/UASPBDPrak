@extends('layouts.app')
@section('title', 'Data Barang')

@section('content')
<div class="page-header">
    <h2>Data Barang</h2>
    <a href="/barang/create" class="tombol">+ Tambah Barang</a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Jenis</th>
                <th>Nama Barang</th>
                <th>Satuan</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barang as $b)
            <tr>
                <td>#{{ $b->id_barang }}</td>
                <td><span class="badge badge-info">{{ $b->jenis_barang }}</span></td>
                <td><strong>{{ $b->nama_barang }}</strong></td>
                <td>{{ $b->nama_satuan }}</td>
                <td>Rp {{ number_format($b->harga_barang, 0, ',', '.') }}</td>
                <td>
                    @if($b->stok <= 0)
                        <span class="badge badge-danger">0</span>
                    @else
                        <span class="badge badge-success">{{ $b->stok }}</span>
                    @endif
                </td>
                <td>
                    @if($b->status_barang == 1)
                        <span class="badge badge-success">Aktif</span>
                    @else
                        <span class="badge badge-danger">Nonaktif</span>
                    @endif
                </td>
                <td>
                    <form method="POST" action="/barang/{{ $b->id_barang }}" onsubmit="return confirm('Hapus barang ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="padding: 5px 10px; font-size: 0.78rem;">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center; color:var(--muted);">Belum ada data barang.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
