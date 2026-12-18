@extends('layouts.app')
@section('title', 'Data Margin Penjualan')

@section('content')
<h2>Data Margin Penjualan</h2>

{{-- Form untuk menambahkan margin baru --}}
<form method="POST" action="/margin-penjualan">
    @csrf

    ID:
    <input type="number" name="idmargin" required>

    Persen:
    <input type="number" step="0.1" min="0" max="100" name="persen" required>

    <button type="submit">Tambah</button>
</form>

<br>

<table>
    <tr>
        <th>No</th>
        <th>ID</th>
        <th>Persen (%)</th>
        <th>User</th>
        <th>Status</th>
        <th>Terakhir Diperbarui</th>
        <th>Aksi</th>
    </tr>

    @foreach($margin as $m)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $m->id_margin_penjualan }}</td>

        {{-- Mengubah persentase margin --}}
        <form method="POST" action="/margin-penjualan/{{ $m->id_margin_penjualan }}">
            @csrf
            @method('PUT')

            <td>
                <input
                    type="number"
                    step="0.1"
                    min="0"
                    max="100"
                    name="persen"
                    value="{{ $m->persen_margin }}"
                    required
                >
            </td>

            {{-- Menampilkan user yang mengelola margin --}}
            <td>{{ $m->username_user ?? '-' }}</td>

            <td>
                {{ $m->status_margin == 1 ? 'Aktif' : 'Tidak Aktif' }}
            </td>

            <td>{{ $m->tanggal_update }}</td>

            <td>
                <button type="submit">Simpan</button>
        </form>

                {{-- Menghapus data margin --}}
                <form method="POST" action="/margin-penjualan/{{ $m->id_margin_penjualan }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>

                {{-- Mengaktifkan margin yang dipilih --}}
                @if($m->status_margin != 1)
                <form method="POST" action="/margin-penjualan/{{ $m->id_margin_penjualan }}/aktifkan" style="display:inline;">
                    @csrf
                    <button type="submit">Aktifkan</button>
                </form>
                @endif
            </td>
    </tr>
    @endforeach
</table>
@endsection
