@extends('layouts.app')
@section('title', 'Tambah Penerimaan')

@section('content')
<div class="page-header">
    <h2>Tambah Penerimaan Barang</h2>
    <a href="/penerimaan" class="tombol tombol-secondary">Kembali</a>
</div>

<div class="card">
    <form method="GET" action="/penerimaan/create" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
        <label style="font-weight: 600;">Pilih Pengadaan:</label>
        <select name="idpengadaan" onchange="this.form.submit()" required>
            <option value="">-- Pilih ID Pengadaan --</option>
            @foreach($pengadaanList as $p)
                <option value="{{ $p->idpengadaan }}" {{ request('idpengadaan') == $p->idpengadaan ? 'selected' : '' }}>
                    #{{ $p->idpengadaan }} — {{ $p->nama_vendor }} ({{ $p->timestamp }})
                </option>
            @endforeach
        </select>
        <button type="submit" class="tombol-secondary">Tampilkan</button>
    </form>
</div>

@if($selectedPengadaan)
<form method="POST" action="/penerimaan" style="background:none; border:none; padding:0; display:block;">
    @csrf
    <input type="hidden" name="idpengadaan" value="{{ $selectedPengadaan->idpengadaan }}">

    <div class="table-wrap" style="margin-bottom: 16px;">
        <table>
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Satuan</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah Pesan</th>
                    <th>Sudah Diterima</th>
                    <th>Sisa</th>
                    <th>Terima Sekarang</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $i => $item)
                <tr>
                    <td><strong>{{ $item->nama_barang }}</strong></td>
                    <td>{{ $item->nama_satuan }}</td>
                    <td>Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                    <td>{{ $item->jumlah_pesan }}</td>
                    <td>{{ $item->sudah_diterima }}</td>
                    <td>
                        @if($item->sisa > 0)
                            <span class="badge badge-warning">{{ $item->sisa }}</span>
                        @else
                            <span class="badge badge-success">Lengkap</span>
                        @endif
                    </td>
                    <td>
                        <input type="hidden" name="items[{{ $i }}][idbarang]" value="{{ $item->idbarang }}">
                        <input type="number"
                               name="items[{{ $i }}][jumlah_terima]"
                               min="0"
                               max="{{ $item->sisa }}"
                               value="{{ $item->sisa }}"
                               {{ $item->sisa <= 0 ? 'disabled' : '' }}>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <button type="submit">Simpan Penerimaan</button>
</form>
@endif
@endsection
