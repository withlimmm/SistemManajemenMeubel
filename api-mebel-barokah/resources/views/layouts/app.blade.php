<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="UD. Barokah — Admin Panel Manajemen Mebel">
    <title>@yield('title', 'Dashboard') — UD. Barokah Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ================================================================
         * DESIGN SYSTEM — UD. Barokah Admin Panel
         * Warna utama: Hijau tua (forest green) + Krem hangat (warm cream)
         * ================================================================ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            /* ── Brand Colors ── */
            --green-900: #1a3a2a;
            --green-800: #1e4d36;
            --green-700: #235c40;
            --green-600: #2d7a55;
            --green-500: #3a9e6e;
            --green-200: #bbf7d0;
            --green-100: #dcfce7;
            --amber-600: #d97706;
            --amber-500: #f59e0b;
            --amber-100: #fef3c7;

            /* ── Semantic Colors ── */
            --red-600: #dc2626;
            --red-500: #ef4444;
            --red-100: #fee2e2;
            --blue-500: #3b82f6;
            --blue-100: #dbeafe;
            --purple-500: #8b5cf6;
            --purple-100: #ede9fe;
            --orange-500: #f97316;
            --orange-100: #ffedd5;

            /* ── Neutral / UI ── */
            --bg-page:    #f5f0eb;
            --bg-card:    #ffffff;
            --border:     #e7e5e4;
            --border-dark:#d6d3d1;
            --text-h:     #1c1917;
            --text-body:  #44403c;
            --text-muted: #a8a29e;
            --text-sub:   #78716c;

            /* ── Layout ── */
            --sidebar-w:  210px;
            --topbar-h:   60px;

            /* ── Elevation ── */
            --shadow-sm: 0 1px 3px rgba(0,0,0,.08);
            --shadow-md: 0 4px 12px rgba(0,0,0,.08);
            --shadow-lg: 0 8px 24px rgba(0,0,0,.10);

            /* ── Shape ── */
            --radius-sm: 6px;
            --radius:    10px;
            --radius-lg: 14px;

            /* ── Motion ── */
            --ease: all .18s ease;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg-page);
            color: var(--text-body);
            min-height: 100vh;
            display: flex;
            font-size: 14px;
            line-height: 1.5;
        }

        /* ════════════════════════════════════════════════════════════════
         * SIDEBAR
         * ════════════════════════════════════════════════════════════════ */
        .sidebar {
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--bg-card);
            border-right: 1px solid var(--border);
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 1.1rem 1.25rem .9rem;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-brand-name {
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-h);
            letter-spacing: -.02em;
        }
        .sidebar-brand-sub {
            font-size: .7rem;
            color: var(--text-muted);
            margin-top: 1px;
        }

        .sidebar-nav {
            padding: .6rem .75rem;
            flex: 1;
            overflow-y: auto;
        }

        /* Label seksi navigasi */
        .nav-section {
            font-size: .62rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .09em;
            color: var(--text-muted);
            padding: .75rem .5rem .2rem;
            margin-top: .25rem;
        }

        /* Item navigasi */
        .nav-link {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .55rem .75rem;
            border-radius: var(--radius-sm);
            font-size: .845rem;
            font-weight: 500;
            color: var(--text-sub);
            text-decoration: none;
            transition: var(--ease);
            margin-bottom: 1px;
            border: none;
            background: none;
            width: 100%;
            cursor: pointer;
        }
        .nav-link:hover {
            background: var(--bg-page);
            color: var(--text-h);
        }
        .nav-link.active {
            background: var(--amber-100);
            color: var(--text-h);
            font-weight: 600;
        }
        .nav-link.active .nav-icon { color: var(--amber-500); }
        .nav-link:hover .nav-icon  { color: var(--green-700); }
        .nav-icon { color: var(--text-muted); flex-shrink: 0; }

        .sidebar-footer {
            padding: .6rem .75rem;
            border-top: 1px solid var(--border);
        }

        /* ════════════════════════════════════════════════════════════════
         * MAIN LAYOUT
         * ════════════════════════════════════════════════════════════════ */
        .main-wrapper {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ════════════════════════════════════════════════════════════════
         * TOPBAR — 3 kolom: kiri (breadcrumb), tengah (slot), kanan (aksi)
         * ════════════════════════════════════════════════════════════════ */
        .topbar {
            height: var(--topbar-h);
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: var(--shadow-sm);
            gap: 1rem;
        }
        .topbar-left  { flex: 1; display: flex; align-items: center; }
        .topbar-center{ flex: 2; display: flex; justify-content: center; }
        .topbar-right { flex: 1; display: flex; align-items: center; justify-content: flex-end; gap: .75rem; }

        /* Breadcrumb */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: .4rem;
            font-size: .82rem;
        }
        .breadcrumb-link    { color: var(--text-muted); text-decoration: none; font-weight: 500; }
        .breadcrumb-sep     { color: var(--text-muted); font-size: .75rem; }
        .breadcrumb-current { color: var(--text-h); font-weight: 600; }

        /* Notifikasi */
        .notif-btn {
            position: relative;
            background: none;
            border: none;
            cursor: pointer;
            color: var(--text-sub);
            padding: .35rem;
            border-radius: var(--radius-sm);
            transition: var(--ease);
            display: flex;
        }
        .notif-btn:hover { background: var(--bg-page); color: var(--text-h); }
        .notif-dot {
            position: absolute;
            top: 3px; right: 3px;
            width: 7px; height: 7px;
            background: var(--red-500);
            border-radius: 50%;
            border: 1.5px solid white;
        }

        /* Avatar user */
        .user-pill {
            display: flex;
            align-items: center;
            gap: .5rem;
            padding: .3rem .5rem;
            border-radius: var(--radius);
            cursor: pointer;
            transition: var(--ease);
        }
        .user-pill:hover { background: var(--bg-page); }
        .user-name { font-size: .82rem; font-weight: 600; color: var(--text-h); }
        .user-role { font-size: .7rem; color: var(--text-muted); }
        .user-avatar {
            width: 32px; height: 32px;
            background: var(--green-100);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--green-700);
            font-weight: 700;
            font-size: .8rem;
            border: 1.5px solid var(--green-200);
        }

        /* ════════════════════════════════════════════════════════════════
         * PAGE CONTENT
         * ════════════════════════════════════════════════════════════════ */
        .page-content {
            padding: 1.5rem 1.75rem;
            flex: 1;
        }

        /* ════════════════════════════════════════════════════════════════
         * REUSABLE COMPONENTS
         * ════════════════════════════════════════════════════════════════ */

        /* Page header */
        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 1.25rem;
        }
        .page-title   { font-size: 1.5rem; font-weight: 700; color: var(--text-h); letter-spacing: -.03em; }
        .page-subtitle{ font-size: .845rem; color: var(--text-sub); margin-top: .2rem; }

        /* Tombol utama */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .575rem 1.1rem;
            background: var(--green-800);
            color: white;
            border: none;
            border-radius: var(--radius);
            font-size: .845rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: var(--ease);
            text-decoration: none;
            white-space: nowrap;
        }
        .btn-primary:hover {
            background: var(--green-900);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(26,58,42,.25);
        }
        .btn-primary:active { transform: translateY(0); }

        /* Tombol sekunder */
        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: .45rem;
            padding: .55rem 1rem;
            background: white;
            color: var(--text-body);
            border: 1px solid var(--border-dark);
            border-radius: var(--radius);
            font-size: .845rem;
            font-weight: 500;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: var(--ease);
            text-decoration: none;
            white-space: nowrap;
        }
        .btn-secondary:hover { background: var(--bg-page); border-color: var(--text-muted); }

        /* Tombol bahaya */
        .btn-danger {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            padding: .45rem .85rem;
            background: var(--red-100);
            color: var(--red-600);
            border: 1px solid #fecaca;
            border-radius: var(--radius-sm);
            font-size: .8rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: var(--ease);
        }
        .btn-danger:hover { background: var(--red-500); color: white; }

        /* Card */
        .card {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }
        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border);
        }
        .card-title { font-size: .9rem; font-weight: 600; color: var(--text-h); }

        /* Badge status */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: .2rem .6rem;
            border-radius: 20px;
            font-size: .72rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .badge-warning  { background: var(--amber-100);  color: #92400e; }
        .badge-info     { background: var(--blue-100);   color: #1e40af; }
        .badge-primary  { background: var(--purple-100); color: #5b21b6; }
        .badge-success  { background: var(--green-100);  color: #166534; }
        .badge-danger   { background: var(--red-100);    color: #991b1b; }
        .badge-secondary{ background: #f4f4f5;           color: #71717a; }

        /* Tabel data */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table thead th {
            padding: .65rem 1.25rem;
            text-align: left;
            font-size: .68rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--text-muted);
            background: var(--bg-page);
            border-bottom: 1px solid var(--border);
        }
        .data-table tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background .12s;
        }
        .data-table tbody tr:last-child { border-bottom: none; }
        .data-table tbody tr:hover { background: #faf9f8; }
        .data-table tbody td {
            padding: .85rem 1.25rem;
            font-size: .855rem;
            color: var(--text-body);
            vertical-align: middle;
        }

        /* Alert Flash */
        .flash-success, .flash-error {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .75rem 1rem;
            border-radius: var(--radius-sm);
            font-size: .845rem;
            margin-bottom: 1.25rem;
            animation: slideDown .3s ease;
        }
        .flash-success { background: var(--green-100); border: 1px solid var(--green-200); color: var(--green-800); }
        .flash-error   { background: var(--red-100);   border: 1px solid #fecaca; color: var(--red-600); }

        @keyframes slideDown {
            from { opacity:0; transform: translateY(-8px); }
            to   { opacity:1; transform: translateY(0); }
        }

        /* Input / Form */
        .form-group { margin-bottom: 1rem; }
        .form-label {
            display: block;
            font-size: .8rem;
            font-weight: 600;
            color: var(--text-h);
            margin-bottom: .35rem;
        }
        .form-label .required { color: var(--red-500); margin-left: 2px; }
        .form-control {
            width: 100%;
            padding: .6rem .85rem;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: .855rem;
            font-family: 'Inter', sans-serif;
            color: var(--text-h);
            background: white;
            transition: var(--ease);
            outline: none;
        }
        .form-control:focus {
            border-color: var(--green-700);
            box-shadow: 0 0 0 3px rgba(35,92,64,.1);
        }
        .form-control.is-invalid { border-color: var(--red-500); }
        .invalid-msg { font-size: .775rem; color: var(--red-500); margin-top: .25rem; }

        /* Pagination */
        .pagination-wrap {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: .9rem 1.25rem;
            border-top: 1px solid var(--border);
            font-size: .82rem;
            color: var(--text-sub);
        }
        .pagination { display: flex; gap: .3rem; }
        .page-btn {
            min-width: 30px; height: 30px;
            display: flex; align-items: center; justify-content: center;
            border-radius: var(--radius-sm);
            font-size: .8rem;
            font-weight: 500;
            text-decoration: none;
            color: var(--text-sub);
            border: 1px solid var(--border);
            background: white;
            transition: var(--ease);
            padding: 0 .45rem;
        }
        .page-btn:hover     { background: var(--bg-page); color: var(--text-h); }
        .page-btn.active    { background: var(--green-800); color: white; border-color: var(--green-800); }
        .page-btn.disabled  { opacity: .4; cursor: not-allowed; pointer-events: none; }

        /* Filter bar */
        .filter-bar {
            display: flex;
            align-items: center;
            gap: .65rem;
            flex-wrap: wrap;
        }
        .filter-select {
            padding: .5rem .85rem;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: .845rem;
            font-family: 'Inter', sans-serif;
            color: var(--text-body);
            background: white;
            cursor: pointer;
            outline: none;
            transition: var(--ease);
        }
        .filter-select:focus { border-color: var(--green-700); }

        .search-input-wrap { position: relative; }
        .search-input {
            padding: .5rem .85rem .5rem 2.4rem;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            font-size: .845rem;
            font-family: 'Inter', sans-serif;
            color: var(--text-body);
            background: white;
            outline: none;
            transition: var(--ease);
            min-width: 240px;
        }
        .search-input:focus { border-color: var(--green-700); }
        .search-icon {
            position: absolute;
            left: .75rem; top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
            display: flex;
        }

        /* Topbar search (untuk halaman Produk) */
        .topbar-search {
            position: relative;
            width: 100%;
            max-width: 340px;
        }
        .topbar-search-icon {
            position: absolute;
            left: .75rem; top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
            display: flex;
        }
        .topbar-search-input {
            width: 100%;
            padding: .5rem .85rem .5rem 2.25rem;
            border: 1.5px solid var(--border);
            border-radius: var(--radius);
            font-size: .845rem;
            font-family: 'Inter', sans-serif;
            color: var(--text-h);
            background: var(--bg-page);
            outline: none;
            transition: var(--ease);
        }
        .topbar-search-input:focus { border-color: var(--green-700); background: white; }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 3rem 1.5rem;
            color: var(--text-muted);
        }
        .empty-state svg { margin: 0 auto 1rem; display: block; opacity: .4; }
        .empty-state h3 { font-size: .9rem; color: var(--text-sub); margin-bottom: .3rem; }
        .empty-state p  { font-size: .82rem; }
    </style>

    {{-- Slot style tambahan per halaman --}}
    @stack('styles')
</head>
<body>

{{-- ════════════════════════════════════════════════════════════════════════
     SIDEBAR NAVIGASI
     ════════════════════════════════════════════════════════════════════════ --}}
<aside class="sidebar" role="navigation" aria-label="Menu utama">
    {{-- Brand --}}
    <div class="sidebar-brand">
        <div class="sidebar-brand-name">UD. Barokah</div>
        <div class="sidebar-brand-sub">Furniture Admin</div>
    </div>

    {{-- Navigation --}}
    <nav class="sidebar-nav">

        {{-- Dashboard --}}
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
           id="nav-dashboard">
            <span class="nav-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            </span>
            Dashboard
        </a>

        {{-- Master Data --}}
        <div class="nav-section">Master Data</div>

        <a href="{{ route('admin.pengguna.index') }}"
           class="nav-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}"
           id="nav-pengguna">
            <span class="nav-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </span>
            Pengguna
        </a>

        <a href="{{ route('admin.kategori.index') }}"
           class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}"
           id="nav-kategori">
            <span class="nav-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
            </span>
            Kategori
        </a>

        <a href="{{ route('admin.produk.index') }}"
           class="nav-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}"
           id="nav-produk">
            <span class="nav-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
            </span>
            Produk
        </a>

        {{-- Transaksi --}}
        <div class="nav-section">Transaksi</div>

        <a href="{{ route('admin.pesanan.index') }}"
           class="nav-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}"
           id="nav-pesanan">
            <span class="nav-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 001.95-1.57L23 6H6"/></svg>
            </span>
            Pesanan
        </a>

        <a href="{{ route('admin.request-custom.index') }}"
           class="nav-link {{ request()->routeIs('admin.request-custom.*') ? 'active' : '' }}"
           id="nav-request">
            <span class="nav-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            </span>
            Request Custom
        </a>

        {{-- Laporan --}}
        <div class="nav-section">Laporan & Audit</div>

        <a href="{{ route('admin.laporan.index') }}"
           class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}"
           id="nav-laporan">
            <span class="nav-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
            </span>
            Laporan Penjualan
        </a>

        <a href="{{ route('admin.stok.index') }}"
           class="nav-link {{ request()->routeIs('admin.stok.*') ? 'active' : '' }}"
           id="nav-stok">
            <span class="nav-icon">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            </span>
            Riwayat Stok
        </a>

    </nav>

    {{-- Logout --}}
    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link" id="btn-logout">
                <span class="nav-icon">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </span>
                Logout
            </button>
        </form>
    </div>
</aside>

{{-- ════════════════════════════════════════════════════════════════════════
     KONTEN UTAMA
     ════════════════════════════════════════════════════════════════════════ --}}
<div class="main-wrapper">

    {{-- ── Topbar ───────────────────────────────────────────────────────── --}}
    <header class="topbar">
        {{-- Kiri: Breadcrumb --}}
        <div class="topbar-left">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('admin.dashboard') }}" class="breadcrumb-link">
                    @yield('breadcrumb-parent', 'UD. Barokah')
                </a>
                <span class="breadcrumb-sep">›</span>
                <span class="breadcrumb-current">@yield('breadcrumb', 'Dashboard')</span>
            </nav>
        </div>

        {{-- Tengah: Slot opsional (contoh: search bar di halaman Produk) --}}
        <div class="topbar-center">
            @yield('topbar-center')
        </div>

        {{-- Kanan: Notifikasi + User --}}
        <div class="topbar-right">
            <button class="notif-btn" id="notif-btn" aria-label="Notifikasi">
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>
                <span class="notif-dot"></span>
            </button>

            <a href="{{ route('admin.profile.index') }}" class="user-pill" id="user-info" style="text-decoration:none">
                <div style="text-align:right">
                    <div class="user-name">{{ auth()->user()->nama_lengkap ?? auth()->user()->username ?? 'Admin' }}</div>
                    <div class="user-role">Admin UD</div>
                </div>
                <div class="user-avatar" style="overflow:hidden">
                    @if(auth()->user()->foto_profil)
                        <img src="{{ asset('storage/' . auth()->user()->foto_profil) }}" style="width:100%; height:100%; object-fit:cover">
                    @else
                        {{ strtoupper(substr(auth()->user()->username ?? 'A', 0, 1)) }}
                    @endif
                </div>
            </a>
        </div>
    </header>

    {{-- ── Konten Halaman ────────────────────────────────────────────────── --}}
    <main class="page-content" id="main-content">

        {{-- Flash Message: Sukses --}}
        @if (session('success'))
            <div class="flash-success" role="alert">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Flash Message: Error --}}
        @if (session('error'))
            <div class="flash-error" role="alert">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

</div>

{{-- Slot script tambahan per halaman --}}
@stack('scripts')
</body>
</html>
