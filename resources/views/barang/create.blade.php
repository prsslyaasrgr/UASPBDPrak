@extends('layouts.app')
@section('title', 'Tambah Barang')

@section('content')
<div class="page-header">
    <h2>Tambah Barang</h2>
    <a href="/barang" class="tombol tombol-secondary">Kembali</a>
</div>

<div class="card" style="max-width: 600px;">
    <form method="POST" action="/barang" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 14px;">
        @csrf

        <div>
            <label style="display:block; margin-bottom:5px; color:var(--muted);">ID Barang</label>
            <input type="number" name="idbarang" required style="width:100%;">
        </div>

        <div>
            <label style="display:block; margin-bottom:5px; color:var(--muted);">Jenis (1 Huruf)</label>
            <input type="text" name="jenis" maxlength="1" required style="width:100%;">
        </div>

        <div style="grid-column: 1 / -1;">
            <label style="display:block; margin-bottom:5px; color:var(--muted);">Nama Barang</label>
            <input type="text" name="nama" required style="width:100%;">
        </div>

        <div>
            <label style="display:block; margin-bottom:5px; color:var(--muted);">Satuan</label>
            <select name="idsatuan" style="width:100%;">
                @foreach($satuan as $s)
                    <option value="{{ $s->id_satuan }}">{{ $s->nama_satuan }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label style="display:block; margin-bottom:5px; color:var(--muted);">Harga</label>
            <input type="number" name="harga" min="0" required style="width:100%;">
        </div>

        <div>
            <label style="display:block; margin-bottom:5px; color:var(--muted);">Status</label>
            <select name="status" style="width:100%;">
                <option value="1">Aktif</option>
                <option value="0">Tidak Aktif</option>
            </select>
        </div>

        <div style="grid-column: 1 / -1; display:flex; gap:10px; margin-top:4px;">
            <button type="submit">Simpan</button>
            <a href="/barang" class="tombol tombol-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
