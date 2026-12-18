@extends('layouts.app')
@section('title', 'Data User')

@section('content')
<h2>Data User</h2>

{{-- Form untuk menambahkan user baru --}}
<form method="POST" action="/user">
    @csrf
    ID: <input type="number" name="iduser" required>
    Username: <input type="text" name="username" required>
    Password: <input type="text" name="password" required>
    Role:
    <select name="idrole">
        @foreach($role as $r)
            <option value="{{ $r->id_role }}">{{ $r->nama_role }}</option>
        @endforeach
    </select>
    <button type="submit">Tambah</button>
</form>

<table>
    <tr><th>No</th><th>ID</th><th>Username</th><th>Role</th><th>Aksi</th></tr>
    @foreach($user as $u)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $u->id_user }}</td>

        {{-- Form untuk mengubah username dan role user --}}
        <form method="POST" action="/user/{{ $u->id_user }}">
            @csrf
            @method('PUT')
            <td><input type="text" name="username" value="{{ $u->username_user }}"></td>
            <td>
                <select name="idrole">
                    @foreach($role as $r)
                        <option value="{{ $r->id_role }}" {{ $r->id_role == $u->id_role ? 'selected' : '' }}>
                            {{ $r->nama_role }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td><button type="submit">Simpan</button>
        </form>

        {{-- Form untuk menghapus user --}}
        <form method="POST" action="/user/{{ $u->id_user }}">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
            </td>
    </tr>
    @endforeach
</table>
@endsection
