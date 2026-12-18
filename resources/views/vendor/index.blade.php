{{--
    HALAMAN VENDOR
    Data dari VendorController@index: $vendor
    Kolom: id_vendor, nama_vendor, badan_hukum_vendor, status_vendor
    Status vendor bertipe CHAR(1), jadi dibandingkan dengan teks '1' dan '0'.
--}}
@extends('layouts.app')
@section('title', 'Data Vendor')

@section('content')
<h2>Data Vendor</h2>

{{-- Form tambah -> POST /vendor --}}
<form method="POST" action="/vendor">
    @csrf
    ID: <input type="number" name="idvendor" required>
    Nama: <input type="text" name="nama_vendor" required>
    Badan Hukum:
    <select name="badan_hukum">
        <option value="Y">Y</option>
        <option value="N">N</option>
    </select>
    Status:
    <select name="status">
        <option value="1">Aktif</option>
        <option value="0">Tidak Aktif</option>
    </select>
    <button type="submit">Tambah</button>
</form>

<table>
    <tr><th>No</th><th>ID</th><th>Nama Vendor</th><th>Badan Hukum</th><th>Status</th><th>Aksi</th></tr>
    @foreach($vendor as $v)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $v->id_vendor }}</td>

        {{-- Form edit -> PUT /vendor/{id} --}}
        <form method="POST" action="/vendor/{{ $v->id_vendor }}">
            @csrf @method('PUT')
            <td><input type="text" name="nama_vendor" value="{{ $v->nama_vendor }}"></td>
            <td>
                <select name="badan_hukum">
                    <option value="Y" {{ $v->badan_hukum_vendor == 'Y' ? 'selected' : '' }}>Y</option>
                    <option value="N" {{ $v->badan_hukum_vendor == 'N' ? 'selected' : '' }}>N</option>
                </select>
            </td>
            <td>
                <select name="status">
                    <option value="1" {{ $v->status_vendor == '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ $v->status_vendor == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                </select>
            </td>
            <td><button type="submit">Simpan</button>
        </form>

        {{-- Form hapus -> DELETE /vendor/{id} --}}
        <form method="POST" action="/vendor/{{ $v->id_vendor }}">
            @csrf @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
            </td>
    </tr>
    @endforeach
</table>
@endsection
