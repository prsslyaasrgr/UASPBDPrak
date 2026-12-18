@extends('layouts.app')
@section('title', 'Margin Baru')

@section('content')
<h4>Margin Baru</h4>
<p class="text-muted">Margin baru otomatis aktif, margin lama dinonaktifkan.</p>

{{-- Form untuk memasukkan persentase margin baru --}}
<form method="POST" action="/margin" style="max-width:400px">
    @csrf

    <div class="mb-3">
        <label class="form-label">Persentase Margin (%)</label>
        <input type="number" name="persen" step="0.1" min="0" class="form-control" required>
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="/margin" class="btn btn-secondary">Batal</a>
</form>
@endsection
