@extends('layouts.app')
@section('title', 'Data Penjualan')

@section('content')
<div class="page-header">
    <h2>Data Penjualan</h2>
    <a href="/penjualan/create" class="tombol">+ Penjualan Baru</a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>User</th>
                <th>Subtotal</th>
                <th>PPN</th>
                <th>Total</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penjualan as $p)
            <tr>
                <td>#{{ $p->idpenjualan }}</td>
                <td>{{ $p->created_at }}</td>
                <td>{{ $p->username }}</td>
                <td>Rp {{ number_format($p->subtotal_nilai, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($p->ppn, 0, ',', '.') }}</td>
                <td><strong>Rp {{ number_format($p->total_nilai, 0, ',', '.') }}</strong></td>
                <td><a href="/penjualan/{{ $p->idpenjualan }}" class="tombol tombol-secondary" style="padding: 5px 10px; font-size: 0.78rem;">Detail</a></td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center; color:var(--muted);">Belum ada data penjualan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
