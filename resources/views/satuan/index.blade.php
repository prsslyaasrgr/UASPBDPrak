@extends('layouts.app')
@section('title', 'Data Satuan')

@section('content')
<h2>Data Satuan</h2>

{{-- Form untuk menambahkan satuan baru --}}
<form method="POST" action="/satuan">
    @csrf
    ID: <input type="number" name="idsatuan" required>
    Nama: <input type="text" name="nama_satuan" required>
    Status:
    <select name="status">
        <option value="1">Aktif</option>
        <option value="0">Tidak Aktif</option>
    </select>
    <button type="submit">Tambah</button>
</form>

<table>
    <tr><th>No</th><th>ID</th><th>Nama Satuan</th><th>Status</th><th>Aksi</th></tr>
    @foreach($satuan as $s)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $s->id_satuan }}</td>

        {{-- Form untuk mengubah nama dan status satuan --}}
        <form method="POST" action="/satuan/{{ $s->id_satuan }}">
            @csrf
            @method('PUT')
            <td><input type="text" name="nama_satuan" value="{{ $s->nama_satuan }}"></td>
            <td>
                <select name="status">
                    <option value="1" {{ $s->status_satuan == 1 ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ $s->status_satuan == 0 ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </td>
            <td><button type="submit">Simpan</button>
        </form>

        {{-- Form untuk menghapus satuan --}}
        <form method="POST" action="/satuan/{{ $s->id_satuan }}">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
            </td>
    </tr>
    @endforeach
</table>
@endsection
