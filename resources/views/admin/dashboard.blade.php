<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Ruang Karya</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --hijau: #315b46;
            --hijau-aktif: #47745d;
            --hijau-muda: #e8efe9;
            --krem: #f7f5ef;
            --teks: #263b32;
            --abu: #78847c;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--krem);
            color: var(--teks);
            font-family: Arial, sans-serif;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--hijau);
            color: white;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .brand {
            font-size: 25px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .brand i {
            font-size: 24px;
        }

        .brand-desc {
            color: #d6e2d9;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .sidebar-divider {
            border-color: rgba(255,255,255,.2);
            margin-bottom: 15px;
        }

        .menu-label {
            font-size: 11px;
            color: #c6d6cc;
            letter-spacing: 1px;
            margin: 18px 12px 10px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 12px;
            margin-bottom: 7px;
            border-radius: 10px;
            text-decoration: none;
            color: #f2f6f3;
            font-size: 14px;
            transition: .2s;
        }

        .menu-link i {
            width: 19px;
            text-align: center;
            flex-shrink: 0;
        }

        .menu-link:hover,
        .menu-link.active {
            background: var(--hijau-aktif);
            color: white;
        }

        .menu-link.active {
            font-weight: bold;
        }

        .logout-btn {
            width: 100%;
            margin-top: auto;
            padding: 12px;
            border: 1px solid #91aa9b;
            border-radius: 9px;
            background: transparent;
            color: white;
            transition: .2s;
        }

        .logout-btn:hover {
            background: var(--hijau-aktif);
        }

        /* KONTEN */
        .main-content {
            margin-left: 250px;
            padding: 35px 38px;
            min-height: 100vh;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .page-header h1 {
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .page-subtitle {
            color: var(--abu);
            font-size: 15px;
        }

        .admin-badge {
            background: white;
            padding: 12px 18px;
            border: 1px solid #e9e7df;
            border-radius: 10px;
            white-space: nowrap;
        }

        .feature-link {
            display: block;
            height: 100%;
            text-decoration: none;
            color: inherit;
        }

        .feature-link:hover .summary-card {
            transform: translateY(-2px);
            border-color: #cbdccf;
            box-shadow: 0 8px 22px rgba(38, 75, 59, .08);
        }

        .summary-card,
        .dashboard-panel {
            background: white;
            border: 1px solid #e9e7df;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(38, 59, 50, .04);
        }

        .summary-card {
            display: flex;
            align-items: center;
            gap: 14px;
            min-height: 100px;
            padding: 18px;
            transition: .2s;
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 12px;
            background: var(--hijau-muda);
            color: var(--hijau);
            font-size: 19px;
        }

        .summary-label {
            color: var(--abu);
            font-size: 13px;
            margin-bottom: 4px;
        }

        .summary-value {
            color: var(--teks);
            font-size: 21px;
            font-weight: bold;
            line-height: 1.2;
        }

        .summary-caption {
            color: var(--abu);
            font-size: 11px;
            margin-top: 3px;
        }

        .dashboard-panel {
            height: 100%;
            padding: 22px;
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .panel-heading h2 {
            margin: 0;
            font-size: 17px;
            font-weight: bold;
        }

        .panel-note {
            color: var(--abu);
            font-size: 12px;
        }

        .chart-empty {
            min-height: 190px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 20px;
            border: 1px dashed #d9e3da;
            border-radius: 11px;
            background: #fbfcfa;
            color: var(--abu);
            text-align: center;
            font-size: 13px;
        }

        .chart-empty i {
            color: #7aa68b;
            font-size: 24px;
        }

        .quick-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 0;
            border-bottom: 1px solid #eef0eb;
            color: var(--teks);
            text-decoration: none;
        }

        .quick-link:last-child {
            border-bottom: 0;
        }

        .quick-link:hover {
            color: var(--hijau);
        }

        .quick-link-icon {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border-radius: 10px;
            background: var(--hijau-muda);
            color: var(--hijau);
        }

        .quick-link span {
            flex-grow: 1;
            font-size: 13px;
            font-weight: bold;
        }

        .quick-link > i {
            color: var(--abu);
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 24px 18px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-header h1 {
                font-size: 24px;
            }

            .dashboard-panel {
                padding: 18px;
            }

            .logout-btn {
                margin-top: 20px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <i class="fa-solid fa-leaf me-2"></i>Ruang Karya
        </div>

        <div class="brand-desc">
            Sistem Produksi UMKM Mahasiswa
        </div>

        <hr class="sidebar-divider">

        <div class="menu-label">MENU UTAMA</div>

        <a href="{{ route('admin.dashboard') }}"
            class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house"></i>
            Dashboard
        </a>

        <div class="menu-label">PENGELOLAAN UMKM</div>

        <a href="{{ route('admin.produk.index') }}"
            class="menu-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
            <i class="fa-solid fa-box"></i>
            Kelola Produk
        </a>

        <a href="{{ route('admin.pesanan.index') }}"
            class="menu-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
            <i class="fa-solid fa-cart-shopping"></i>
            Proses Pesanan
        </a>

        <a href="{{ route('admin.produksi.index') }}"
            class="menu-link {{ request()->routeIs('admin.produksi.*') ? 'active' : '' }}">
            <i class="fa-solid fa-hammer"></i>
            Produksi & Penjualan
        </a>

        <!-- PERBAIKAN: Mengubah div menjadi tag <a> agar bisa diklik -->
        <a href="{{ route('admin.stok.index') }}"
            class="menu-link {{ request()->routeIs('admin.stok.*') ? 'active' : '' }}">
            <i class="fa-solid fa-boxes-stacked"></i>
            Stok Otomatis
        </a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket me-2"></i>
                Logout
            </button>
        </form>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- HEADER -->
        <div class="page-header">

            <div>
                <h1>Dashboard Admin</h1>
                <div class="page-subtitle">
                    Selamat datang di sistem pengelolaan UMKM kerajinan mahasiswa.
                </div>
            </div>

            <div class="admin-badge">
                <i class="fa-solid fa-user-shield me-2"></i>
                {{ auth()->user()->name }}
            </div>

        </div>

        <section class="mb-4" aria-label="Ringkasan usaha">
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="{{ route('admin.produk.index') }}" class="feature-link">
                        <div class="summary-card">
                            <div class="summary-icon"><i class="fa-solid fa-box"></i></div>
                            <div>
                                <div class="summary-label">Total Produk</div>
                                <div class="summary-value">-</div>
                                <div class="summary-caption">Buka daftar produk</div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.pesanan.index') }}" class="feature-link">
                        <div class="summary-card">
                            <div class="summary-icon"><i class="fa-solid fa-cart-shopping"></i></div>
                            <div>
                                <div class="summary-label">Total Pesanan</div>
                                <div class="summary-value">-</div>
                                <div class="summary-caption">Buka daftar pesanan</div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('admin.produksi.index') }}" class="feature-link">
                        <div class="summary-card">
                            <div class="summary-icon"><i class="fa-solid fa-sack-dollar"></i></div>
                            <div>
                                <div class="summary-label">Produksi & Penjualan</div>
                                <div class="summary-value">-</div>
                                <div class="summary-caption">Buka ringkasan produksi</div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <section class="row g-3">
            <div class="col-lg-8">
                <div class="dashboard-panel">
                    <div class="panel-heading">
                        <div>
                            <h2>Grafik Penjualan</h2>
                            <div class="panel-note mt-1">Ringkasan aktivitas usaha</div>
                        </div>
                        <span class="badge rounded-pill text-bg-light">Ringkasan</span>
                    </div>
                    <div class="chart-empty">
                        <i class="fa-solid fa-chart-line"></i>
                        <span>Belum ada data penjualan untuk ditampilkan.</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="dashboard-panel">
                    <div class="panel-heading">
                        <h2>Akses Cepat</h2>
                    </div>
                    <a class="quick-link" href="{{ route('admin.produk.index') }}">
                        <span class="quick-link-icon"><i class="fa-solid fa-box"></i></span>
                        <span>Kelola Produk</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a class="quick-link" href="{{ route('admin.pesanan.index') }}">
                        <span class="quick-link-icon"><i class="fa-solid fa-cart-shopping"></i></span>
                        <span>Proses Pesanan</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <a class="quick-link" href="{{ route('admin.produksi.index') }}">
                        <span class="quick-link-icon"><i class="fa-solid fa-clipboard-list"></i></span>
                        <span>Produksi & Penjualan</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>

        <div class="text-center mt-4">
            <small class="text-secondary">
                &copy; {{ date('Y') }} Ruang Karya. Sistem Produksi UMKM Mahasiswa.
            </small>
        </div>

    </main>

</body>

</html>
