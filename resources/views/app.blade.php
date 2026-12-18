{{--
    Layout utama untuk menu, tampilan, dan notifikasi semua halaman.
--}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Sistem Pengelolaan Barang</title>
    <style>
        body { margin: 0; font-family: "Segoe UI", Arial, sans-serif; font-size: 14px; background: #f8f9fa; color: #212529; }
        .navbar { background: #212529; padding: 0 20px; display: flex; align-items: center; flex-wrap: wrap; }
        .brand { color: #fff; font-size: 17px; margin-right: 20px; padding: 14px 0; }
        .navbar a { color: #adb5bd; text-decoration: none; padding: 15px 10px; }
        .navbar a:hover, .navbar a.active { color: #fff; }
        .container { max-width: 1100px; margin: 24px auto; padding: 0 16px; }
        h2 { margin: 0 0 16px; font-weight: 500; font-size: 22px; }
        .alert { padding: 10px 14px; border-radius: 4px; margin-bottom: 14px; border: 1px solid; }
        .alert-success { background: #d1e7dd; color: #0f5132; border-color: #badbcc; }
        .alert-danger { background: #f8d7da; color: #842029; border-color: #f5c2c7; }
        .container > form { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-bottom: 16px; }
        input[type=text], input[type=number], select { padding: 5px 8px; font-size: 13px; border: 1px solid #ced4da; border-radius: 4px; background: #fff; color: #212529; }
        td input[type=text] { width: 100%; min-width: 100px; }
        td input[type=number] { width: 100px; }
        button, .tombol { padding: 5px 12px; font-size: 13px; border: 1px solid #0d6efd; border-radius: 4px; background: #0d6efd; color: #fff; cursor: pointer; text-decoration: none; display: inline-block; }
        form:has(input[name=_method][value=DELETE]) button { background: #dc3545; border-color: #dc3545; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { padding: 8px 10px; border: 1px solid #dee2e6; text-align: left; vertical-align: middle; }
        th { background: #e9ecef; }
        td form { display: inline; }
    </style>
</head>
<body>
    {{-- Mengambil role pengguna untuk menentukan menu yang ditampilkan --}}
    @php($role = session('nama_role'))
    <div class="navbar">
        <span class="brand">Sistem Pengelolaan Barang</span>

        {{-- Menu khusus Super Admin --}}
        @if($role === 'Super Admin')
            <a href="/dashboard">Dashboard</a>
            <a href="/barang">Barang</a>
            <a href="/satuan">Satuan</a>
            <a href="/vendor">Vendor</a>
            <a href="/pengadaan">Pengadaan</a>
            <a href="/penerimaan">Penerimaan</a>
            <a href="/retur">Retur</a>
            <a href="/penjualan">Penjualan</a>
            <a href="/kartu-stok">Kartu Stok</a>
            <a href="/margin-penjualan">Margin</a>
            <a href="/user">User</a>
            <a href="/role">Role</a>

        {{-- Menu untuk Admin --}}
        @elseif($role === 'Admin')
            <a href="/dashboard">Dashboard</a>
            <a href="/barang">Barang</a>
            <a href="/vendor">Vendor</a>
            <a href="/pengadaan">Pengadaan</a>
            <a href="/penerimaan">Penerimaan</a>
            <a href="/penjualan">Penjualan</a>
            <a href="/kartu-stok">Kartu Stok</a>

        {{-- Menu untuk Staff Gudang --}}
        @elseif($role === 'Staff Gudang')
            <a href="/dashboard">Dashboard</a>
            <a href="/barang">Barang</a>
            <a href="/pengadaan">Pengadaan</a>
            <a href="/penerimaan">Penerimaan</a>
            <a href="/retur">Retur</a>
            <a href="/kartu-stok">Kartu Stok</a>

        {{-- Menu untuk Kasir --}}
        @elseif($role === 'Kasir')
            <a href="/penjualan">Penjualan</a>

        {{-- Menu untuk Manager --}}
        @elseif($role === 'Manager')
            <a href="/dashboard">Dashboard</a>
            <a href="/barang">Barang</a>
            <a href="/vendor">Vendor</a>
            <a href="/pengadaan">Pengadaan</a>
            <a href="/penerimaan">Penerimaan</a>
            <a href="/retur">Retur</a>
            <a href="/penjualan">Penjualan</a>
            <a href="/kartu-stok">Kartu Stok</a>
        @endif

        {{-- Tombol logout jika pengguna sudah login --}}
        @if(session('iduser'))
            <form action="{{ url('/logout') }}" method="POST" style="margin-left:auto; margin-bottom:0;">
                @csrf
                <button type="submit">Logout ({{ session('username') }})</button>
            </form>
        @endif
    </div>

    <div class="container">
        {{-- Menampilkan notifikasi berhasil --}}
        @if(session('success') || session('ok'))
            <div class="alert alert-success">{{ session('success') ?? session('ok') }}</div>
        @endif

        {{-- Menampilkan notifikasi gagal dan validasi --}}
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        {{-- Tempat menampilkan isi halaman --}}
        @yield('content')
    </div>
</body>
</html>
