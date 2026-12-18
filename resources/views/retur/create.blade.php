@extends('layouts.app')
@section('title', 'Buat Retur')

@section('content')
<div class="page-header">
    <h2>Buat Retur</h2>
    <a href="/retur" class="tombol tombol-secondary">Kembali</a>
</div>

<div class="card">
    <form method="GET" action="/retur/create" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
        <label style="font-weight: 600;">Penerimaan:</label>
        <select name="idpenerimaan" required>
            <option value="">-- Pilih penerimaan --</option>
            @foreach($penerimaan as $p)
                <option value="{{ $p->idpenerimaan }}" {{ $idpenerimaan == $p->idpenerimaan ? 'selected' : '' }}>
                    #{{ $p->idpenerimaan }} - {{ $p->created_at }}
                </option>
            @endforeach
        </select>
        <button type="submit">Tampilkan Barang</button>
    </form>
</div>

@if($idpenerimaan)
    @if(count($detail) > 0)
    <form method="POST" action="/retur" style="background:none; border:none; padding:0; display:block;">
        @csrf
        <input type="hidden" name="idpenerimaan" value="{{ $idpenerimaan }}">

        <div class="table-wrap" style="margin-bottom: 16px;">
            <table>
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th>Satuan</th>
                        <th>Diterima</th>
                        <th>Sudah Diretur</th>
                        <th>Stok Belum Terjual</th>
                        <th>Jumlah Retur</th>
                        <th>Alasan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($detail as $i => $d)
                    <tr>
                        <td><strong>{{ $d->nama_barang }}</strong></td>
                        <td>{{ $d->nama_satuan }}</td>
                        <td>{{ $d->jumlah_terima }}</td>
                        <td>{{ $d->sudah_diretur }}</td>
                        <td><span class="badge badge-success">{{ $d->maks_retur }}</span></td>
                        <td>
                            <input type="hidden" name="items[{{ $i }}][iddetail_penerimaan]" value="{{ $d->iddetail_penerimaan }}">
                            <input type="number"
                                   name="items[{{ $i }}][jumlah]"
                                   min="0"
                                   max="{{ $d->maks_retur }}"
                                   value="0">
                        </td>
                        <td>
                            <input type="text"
                                   name="items[{{ $i }}][alasan]"
                                   placeholder="Alasan retur...">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <button type="submit">Simpan Retur</button>
    </form>
    @else
        <p>Semua barang pada penerimaan ini sudah terjual atau sudah diretur.</p>
    @endif
@endif
@endsection
