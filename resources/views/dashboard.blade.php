@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php
    $role = session('nama_role');
@endphp

<div class="page-header">
    <div>
        <h2>Dashboard Sistem Pengelolaan Barang</h2>
        <div style="color: var(--muted); font-size: 0.86rem;">
            Halo, <strong style="color: var(--text);">{{ session('username') }}</strong> ({{ $role }})
        </div>
    </div>

    @if(in_array($role, ['Super Admin', 'Admin', 'Kasir', 'Manager'], true))
        <a href="/penjualan/create" class="tombol">+ Tambah Penjualan</a>
    @endif
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 20px;">
    <div class="card" style="margin-bottom: 0;">
        <div class="stat-label">Total Barang</div>
        <div style="font-size: 1.7rem; font-weight: 800;">{{ $totalBarang }}</div>
    </div>

    <div class="card" style="margin-bottom: 0;">
        <div class="stat-label">Total Penjualan</div>
        <div style="font-size: 1.7rem; font-weight: 800;">{{ $totalPenjualan }}</div>
    </div>

    <div class="card" style="margin-bottom: 0;">
        <div class="stat-label">Total Pengadaan</div>
        <div style="font-size: 1.7rem; font-weight: 800;">{{ $totalPengadaan }}</div>
    </div>

    <div class="card" style="margin-bottom: 0;">
        <div class="stat-label">Total Vendor</div>
        <div style="font-size: 1.7rem; font-weight: 800;">{{ $totalVendor }}</div>
    </div>

    <div class="card" style="margin-bottom: 0;">
        <div class="stat-label">Total Satuan</div>
        <div style="font-size: 1.7rem; font-weight: 800;">{{ $totalSatuan }}</div>
    </div>

    <div class="card" style="margin-bottom: 0;">
        <div class="stat-label">Total User</div>
        <div style="font-size: 1.7rem; font-weight: 800;">{{ $totalUser }}</div>
    </div>
</div>
@endsection
