@extends('layouts.app')
@section('title', 'Data Role')

@section('content')
<h2>Data Role</h2>

{{-- Form untuk menambahkan role baru --}}
<form method="POST" action="/role">
    @csrf
    ID: <input type="number" name="idrole" required>
    Nama: <input type="text" name="nama_role" required>
    <button type="submit">Tambah</button>
</form>

<table>
    <tr><th>No</th><th>ID</th><th>Nama Role</th><th>Aksi</th></tr>
    @foreach($role as $r)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $r->id_role }}</td>

        {{-- Form untuk mengubah nama role --}}
        <form method="POST" action="/role/{{ $r->id_role }}">
            @csrf
            @method('PUT')
            <td><input type="text" name="nama_role" value="{{ $r->nama_role }}"></td>
            <td><button type="submit">Simpan</button>
        </form>

        {{-- Form untuk menghapus role --}}
        <form method="POST" action="/role/{{ $r->id_role }}">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
            </td>
    </tr>
    @endforeach
</table>
@endsection
