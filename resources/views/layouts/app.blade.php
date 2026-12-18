<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Pengelolaan Barang') — Sistem Pengelolaan Barang</title>
    <style>
        :root {
            --bg: #fdf7f9;
            --sidebar-bg: #f4dce3;
            --topbar-bg: #f8e7ec;
            --surface: #ffffff;
            --surface-alt: #faf0f3;
            --border: #e8c7d2;
            --border-strong: #dbaec0;
            --text: #2e1620;
            --muted: #7d5868;
            --primary: #d64579;
            --primary-hover: #be3466;
            --primary-soft: #fce8ef;
            --shadow: 0 4px 16px rgba(185, 58, 104, 0.06);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            display: flex;
            min-height: 100vh;
            line-height: 1.5;
        }

        /* Sidebar */
        .sidebar {
            width: 245px;
            background-color: var(--sidebar-bg);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand {
            padding: 20px 20px 18px;
            border-bottom: 1px solid var(--border);
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--text);
            text-decoration: none;
            display: block;
            line-height: 1.35;
        }

        .brand:hover {
            color: var(--primary);
        }

        .nav-group {
            padding: 16px 12px 4px;
        }

        .nav-label {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            color: var(--primary);
            padding: 0 10px 8px;
        }

        .nav-link {
            display: block;
            padding: 9px 12px;
            margin-bottom: 3px;
            border-radius: 8px;
            color: var(--text);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.65);
            color: var(--primary);
        }

        .nav-link.active {
            background-color: var(--primary);
            color: #ffffff;
            font-weight: 600;
        }

        /* Main Area */
        .main-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            height: 58px;
            background-color: var(--topbar-bg);
            border-bottom: 1px solid var(--border);
            padding: 0 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .topbar-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--text);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .user-pill {
            background-color: var(--surface);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .btn-logout {
            background-color: transparent;
            border: 1px solid var(--border-strong);
            color: var(--text);
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-logout:hover {
            background-color: var(--primary);
            border-color: var(--primary);
            color: #ffffff;
        }

        .content {
            padding: 24px 28px;
            flex: 1;
        }

        /* Page Header & Cards */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }

        .page-header h2,
        h2 {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--text);
        }

        .content > h2 {
            margin-bottom: 16px;
        }

        .card {
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 15px 18px;
            margin-bottom: 18px;
            box-shadow: var(--shadow);
        }

        .inline-form {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .inline-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .inline-group label {
            font-size: 0.84rem;
            font-weight: 600;
            color: var(--text);
            white-space: nowrap;
        }

        /* Alerts */
        .alert {
            padding: 11px 15px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 0.88rem;
            font-weight: 500;
            border: 1px solid transparent;
        }

        .alert-ok {
            background-color: #eaf8f0;
            border-color: #bce6ce;
            color: #16653c;
        }

        .alert-error {
            background-color: #fdecef;
            border-color: #f6bec9;
            color: #a61d37;
        }

        /* Buttons */
        button,
        .tombol {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            background-color: var(--primary);
            color: #ffffff;
            border: 1px solid var(--primary);
            padding: 6px 13px;
            border-radius: 7px;
            font-size: 0.81rem;
            font-weight: 600;
            line-height: 1.25;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        button:hover,
        .tombol:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
            color: #ffffff;
        }

        .tombol-secondary {
            background-color: var(--surface);
            color: var(--text);
            border: 1px solid var(--border-strong);
        }

        .tombol-secondary:hover {
            background-color: var(--primary-soft);
            border-color: var(--primary);
            color: var(--primary);
        }

        .tombol-danger {
            background-color: #c83252;
            border-color: #c83252;
            color: #ffffff;
        }

        .tombol-danger:hover {
            background-color: #a82441;
            border-color: #a82441;
        }

        /* Tombol kecil otomatis di dalam tabel & class .btn-sm */
        td button,
        td .tombol,
        .btn-sm {
            padding: 4px 9px;
            font-size: 0.74rem;
            border-radius: 5px;
        }

        td form {
            display: inline-block;
            margin: 0 3px 3px 0;
        }

        .aksi-group {
            display: flex;
            align-items: center;
            gap: 5px;
            flex-wrap: nowrap;
        }

        .aksi-group form {
            margin: 0;
        }

        /* Forms & Inputs */
        form.form-card {
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            max-width: 560px;
            box-shadow: var(--shadow);
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text);
        }

        input[type="text"],
        input[type="number"],
        input[type="password"],
        input[type="email"],
        input[type="date"],
        select,
        textarea {
            background-color: var(--surface);
            border: 1px solid var(--border-strong);
            color: var(--text);
            padding: 6px 10px;
            border-radius: 7px;
            font-size: 0.85rem;
            font-family: inherit;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(214, 69, 121, 0.15);
        }

        input:disabled,
        select:disabled,
        textarea:disabled {
            background-color: var(--surface-alt);
            color: var(--muted);
            border-color: var(--border);
            cursor: not-allowed;
        }

        td input[type="text"],
        td input[type="number"],
        td select {
            padding: 5px 8px;
            font-size: 0.82rem;
        }

        /* Tables */
        .table-wrap,
        .content > table {
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: var(--shadow);
        }

        .content > table {
            margin-top: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.86rem;
        }

        thead {
            background-color: var(--surface-alt);
        }

        th {
            text-align: left;
            padding: 11px 14px;
            font-size: 0.73rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--muted);
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        td {
            padding: 10px 14px;
            border-bottom: 1px solid #f3dfe6;
            color: var(--text);
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background-color: #fdf2f6;
        }

        td a {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
        }

        td a:hover {
            text-decoration: underline;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 600;
            border: 1px solid transparent;
            white-space: nowrap;
        }

        .badge-info {
            background-color: var(--primary-soft);
            color: #b52b5e;
            border-color: #f3c1d4;
        }

        .badge-success {
            background-color: #e6f6ee;
            color: #176b43;
            border-color: #bce5d0;
        }

        .badge-warning {
            background-color: #fef3e2;
            color: #9a5512;
            border-color: #f6d7a7;
        }

        .badge-danger {
            background-color: #fde8ec;
            color: #b4233c;
            border-color: #f5bcc7;
        }

        #lblTotal {
            color: var(--primary) !important;
        }

        p {
            color: var(--muted);
            font-size: 0.9rem;
            margin-bottom: 14px;
        }

        @media (max-width: 820px) {
            body {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid var(--border);
            }
            .content {
                padding: 18px 16px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar">
        <a href="/dashboard" class="brand">Sistem Pengelolaan Barang</a>

        <div class="nav-group">
            <div class="nav-label">Data Master</div>
            <a href="/barang" class="nav-link {{ request()->is('barang*') ? 'active' : '' }}">Barang</a>
            <a href="/vendor" class="nav-link {{ request()->is('vendor*') ? 'active' : '' }}">Vendor</a>
            <a href="/satuan" class="nav-link {{ request()->is('satuan*') ? 'active' : '' }}">Satuan</a>
            <a href="/margin-penjualan" class="nav-link {{ request()->is('margin-penjualan*') ? 'active' : '' }}">Margin Penjualan</a>
            <a href="/user" class="nav-link {{ request()->is('user*') ? 'active' : '' }}">User</a>
            <a href="/role" class="nav-link {{ request()->is('role*') ? 'active' : '' }}">Role</a>
        </div>

        <div class="nav-group">
            <div class="nav-label">Transaksi</div>
            <a href="/pengadaan" class="nav-link {{ request()->is('pengadaan*') ? 'active' : '' }}">Pengadaan</a>
            <a href="/penerimaan" class="nav-link {{ request()->is('penerimaan*') ? 'active' : '' }}">Penerimaan</a>
            <a href="/retur" class="nav-link {{ request()->is('retur*') ? 'active' : '' }}">Retur</a>
            <a href="/penjualan" class="nav-link {{ request()->is('penjualan*') ? 'active' : '' }}">Penjualan</a>
        </div>

        <div class="nav-group">
            <div class="nav-label">Kartu Stok</div>
            <a href="/kartu-stok" class="nav-link {{ request()->is('kartu-stok*') ? 'active' : '' }}">Kartu Stok</a>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-title">@yield('title', 'Dashboard')</div>
            <div class="topbar-right">
                @if(session('username'))
                    <span class="user-pill">
                        {{ session('username') }}@if(session('nama_role')) &bull; {{ session('nama_role') }}@endif
                    </span>
                @endif
                <form method="POST" action="/logout" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout">Keluar</button>
                </form>
            </div>
        </header>

        <main class="content">
            @if(session('ok'))
                <div class="alert alert-ok">{{ session('ok') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
