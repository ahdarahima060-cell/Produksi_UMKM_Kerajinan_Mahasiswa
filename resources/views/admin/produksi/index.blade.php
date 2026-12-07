<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencatatan Produksi & Penjualan | Admin Ruang Karya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --hijau: #315b46;
            --hijau-aktif: #47745d;
            --krem: #f7f5ef;
            --teks: #263b32;
            --abu: #78847c;
        }
        body { margin: 0; background: var(--krem); color: var(--teks); font-family: Arial, sans-serif; }
        
        /* Sidebar CSS (Sama persis dengan halaman lain) */
        .sidebar { width: 250px; min-height: 100vh; position: fixed; top: 0; left: 0; background: var(--hijau); color: white; padding: 28px 18px; display: flex; flex-direction: column; z-index: 1000; }
        .brand { font-size: 25px; font-weight: bold; margin-bottom: 8px; white-space: nowrap; }
        .brand i { font-size: 24px; }
        .brand-desc { color: #d6e2d9; font-size: 14px; line-height: 1.6; margin-bottom: 20px; }
        .sidebar-divider { border-color: rgba(255,255,255,.2); margin-bottom: 15px; }
        .menu-label { font-size: 11px; color: #c6d6cc; letter-spacing: 1px; margin: 18px 12px 10px; }
        .menu-link { display: flex; align-items: center; gap: 12px; padding: 13px 12px; margin-bottom: 7px; border-radius: 10px; text-decoration: none; color: #f2f6f3; font-size: 14px; transition: .2s; }
        .menu-link i { width: 19px; text-align: center; flex-shrink: 0; }
        .menu-link:hover, .menu-link.active { background: var(--hijau-aktif); color: white; }
        .menu-link.active { font-weight: bold; }
        .logout-btn { width: 100%; margin-top: auto; padding: 12px; border: 1px solid #91aa9b; border-radius: 9px; background: transparent; color: white; transition: .2s; }
        .logout-btn:hover { background: var(--hijau-aktif); }

        /* Konten CSS */
        .main-content { margin-left: 250px; padding: 35px 38px; min-height: 100vh; }
        .panel { background: white; border: 1px solid #e9e7df; border-radius: 14px; box-shadow: 0 4px 14px rgba(38, 59, 50, .04); padding: 24px; }
        .stat-card { background: white; padding: 20px; border-radius: 14px; display: flex; align-items: center; gap: 15px; border: 1px solid #e9e7df; box-shadow: 0 4px 14px rgba(38, 59, 50, .04); }
        .stat-icon { width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .nav-tabs .nav-link { color: var(--hijau); font-weight: bold; border: none; font-size: 16px; }
        .nav-tabs .nav-link.active { color: var(--hijau); border-bottom: 3px solid var(--hijau); background: transparent; }
        .table th { background-color: #eaf0e6; color: var(--hijau); font-weight: bold; text-align: center; }
        .table td { vertical-align: middle; }
        .btn-green { background-color: var(--hijau); color: white; border: none; }
        .btn-green:hover { background-color: var(--hijau-aktif); color: white; }
        
        @media (max-width: 768px) {
            .sidebar { width: 100%; min-height: auto; position: relative; }
            .main-content { margin-left: 0; padding: 24px 18px; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="brand"><i class="fa-solid fa-leaf me-2"></i>Ruang Karya</div>
        <div class="brand-desc">Sistem Produksi UMKM Mahasiswa</div>
        <hr class="sidebar-divider">

        <div class="menu-label">MENU UTAMA</div>
        <a href="{{ route('admin.dashboard') }}" class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-house"></i> Dashboard
        </a>

        <div class="menu-label">PENGELOLAAN UMKM</div>
        <a href="{{ route('admin.produk.index') }}" class="menu-link {{ request()->routeIs('admin.produk.*') ? 'active' : '' }}">
            <i class="fa-solid fa-box"></i> Kelola Produk
        </a>
        <a href="{{ route('admin.pesanan.index') }}" class="menu-link {{ request()->routeIs('admin.pesanan.*') ? 'active' : '' }}">
            <i class="fa-solid fa-cart-shopping"></i> Proses Pesanan
        </a>
        <a href="{{ route('admin.produksi.index') }}" class="menu-link {{ request()->routeIs('admin.produksi.*') ? 'active' : '' }}">
            <i class="fa-solid fa-hammer"></i> Produksi & Penjualan
        </a>
        <a href="{{ route('admin.stok.index') }}" class="menu-link {{ request()->routeIs('admin.stok.*') ? 'active' : '' }}">
            <i class="fa-solid fa-boxes-stacked"></i> Stok Otomatis
        </a>

        <form action="{{ route('logout') }}" method="POST" class="mt-auto">
            @csrf
            <button type="submit" class="logout-btn"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</button>
        </form>
    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold" style="color: var(--hijau); margin: 0;">Pencatatan Produksi & Penjualan</h2>
                <p class="text-muted small mb-0">Pantau jumlah produk yang dibuat dan terjual.</p>
            </div>
            <a href="{{ route('admin.produksi.create') }}" class="btn btn-green">
                <i class="fa-solid fa-plus me-1"></i> Catat Produksi Baru
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- KOTAK RINGKASAN -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #e3f2fd; color: #0d6efd;"><i class="fa-solid fa-hammer"></i></div>
                    <div>
                        <div class="text-muted small">Total Produk Dibuat (Produksi)</div>
                        <h3 class="mb-0 fw-bold">{{ number_format($total_produksi ?? 0, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">Unit</span></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #d4edda; color: #155724;"><i class="fa-solid fa-cart-shopping"></i></div>
                    <div>
                        <div class="text-muted small">Total Produk Terjual (Penjualan)</div>
                        <h3 class="mb-0 fw-bold">{{ number_format($total_penjualan ?? 0, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">Unit</span></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABEL RIWAYAT DENGAN TAB -->
        <div class="panel">
            <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="produksi-tab" data-bs-toggle="tab" data-bs-target="#produksi" type="button" role="tab"><i class="fa-solid fa-industry me-2"></i> Riwayat Produksi</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="penjualan-tab" data-bs-toggle="tab" data-bs-target="#penjualan" type="button" role="tab"><i class="fa-solid fa-money-bill-trend-up me-2"></i> Riwayat Penjualan</button>
                </li>
            </ul>

            <div class="tab-content" id="myTabContent">
                <!-- TAB PRODUKSI -->
                <div class="tab-pane fade show active" id="produksi" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Tanggal Produksi</th>
                                    <th class="text-start">Nama Produk</th>
                                    <th>Jumlah Dibuat</th>
                                    <th>Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($riwayat_produksi as $index => $item)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_produksi)->format('d-m-Y') }}</td>
                                        <td>{{ $item->produk->nama_produk ?? 'Produk tidak tersedia' }}</td>
                                        <td class="text-center"><span class="badge bg-primary fs-6">+{{ $item->jumlah_produksi }} Unit</span></td>
                                        <td>{{ $item->keterangan ?? '-' }}</td>
                                        <td class="text-center text-nowrap">
                                            <a href="{{ route('admin.produksi.edit', $item->id) }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen"></i></a>
                                            <form action="{{ route('admin.produksi.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus catatan produksi ini? Stok akan dikurangi kembali.')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm" type="submit"><i class="fa-solid fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada catatan produksi. Klik Tambah Produksi untuk memulai.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TAB PENJUALAN -->
                <div class="tab-pane fade" id="penjualan" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Tanggal Terjual</th>
                                    <th class="text-start">Nama Produk</th>
                                    <th>Jumlah Terjual</th>
                                    <th>Total Pendapatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($riwayat_penjualan as $index => $jual)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td class="text-center">{{ $jual->created_at->format('d-m-Y H:i') }}</td>
                                        <td>{{ $jual->produk->nama_produk ?? 'Produk tidak tersedia' }}</td>
                                        <td class="text-center"><span class="badge bg-success fs-6">-{{ $jual->jumlah_beli }} Unit</span></td>
                                        <td class="text-center fw-bold text-success">Rp {{ number_format($jual->harga_satuan * $jual->jumlah_beli, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada produk yang terjual.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>