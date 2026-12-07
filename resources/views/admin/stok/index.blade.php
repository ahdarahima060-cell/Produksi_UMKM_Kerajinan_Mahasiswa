<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Otomatis | Admin Ruang Karya</title>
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
        
        /* Sidebar CSS */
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
        .card { border-radius: 12px; border: 1px solid #e9e7df; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
        .stat-card { background: white; padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; border: 1px solid #e9e7df; }
        .stat-icon { width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .table th { background-color: #eaf0e6; color: var(--hijau); font-weight: bold; text-align: center; }
        .table td { vertical-align: middle; }
        .math-box { font-size: 13px; background: #f8f9fa; padding: 4px 8px; border-radius: 5px; border: 1px dashed #ccc; display: inline-block; color: #6c757d; }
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
                <h2 class="fw-bold" style="color: var(--hijau); margin: 0;">Stok Otomatis</h2>
                <p class="text-muted small mb-0">Sistem menghitung sisa stok berdasarkan (Total Produksi - Total Terjual).</p>
            </div>
            <a href="{{ route('admin.produksi.index') }}" class="btn btn-green">
                <i class="fa-solid fa-plus me-1"></i> Catat Produksi
            </a>
        </div>

        <!-- KOTAK RINGKASAN -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #e3f2fd; color: #0d6efd;"><i class="fa-solid fa-boxes-stacked"></i></div>
                    <div>
                        <div class="text-muted small">Total Jenis Produk</div>
                        <h4 class="mb-0 fw-bold">{{ $total_jenis_produk }} <span class="fs-6 fw-normal">Produk</span></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #fff3cd; color: #ffc107;"><i class="fa-solid fa-triangle-exclamation"></i></div>
                    <div>
                        <div class="text-muted small">Stok Menipis (< 5)</div>
                        <h4 class="mb-0 fw-bold">{{ $stok_menipis }} <span class="fs-6 fw-normal">Produk</span></h4>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #f8d7da; color: #dc3545;"><i class="fa-solid fa-circle-xmark"></i></div>
                    <div>
                        <div class="text-muted small">Stok Habis (0)</div>
                        <h4 class="mb-0 fw-bold">{{ $stok_habis }} <span class="fs-6 fw-normal">Produk</span></h4>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABEL STOK OTOMATIS -->
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="30%" class="text-start">Nama Produk</th>
                                <th width="15%">Total Produksi</th>
                                <th width="15%">Total Terjual</th>
                                <th width="20%">Sisa Stok</th>
                                <th width="15%">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rincian_stok as $index => $item)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-start fw-bold text-dark">{{ $item->nama_produk }}</td>
                                <td class="text-center"><span class="badge bg-primary fs-6">+{{ $item->total_produksi }}</span></td>
                                <td class="text-center"><span class="badge bg-danger fs-6">-{{ $item->total_terjual }}</span></td>
                                <td class="text-center">
                                    <div class="math-box mb-1">
                                        {{ $item->total_produksi }} - {{ $item->total_terjual }} =
                                    </div>
                                    <br>
                                    <span class="fs-5 fw-bold" style="color: {{ $item->sisa_stok == 0 ? '#dc3545' : ($item->sisa_stok <= 5 ? '#ffc107' : '#315b46') }};">
                                        {{ $item->sisa_stok }} unit
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($item->sisa_stok == 0)
                                        <span class="badge bg-danger px-3 py-2"><i class="fa-solid fa-circle-xmark me-1"></i> Habis</span>
                                    @elseif($item->sisa_stok <= 5)
                                        <span class="badge bg-warning text-dark px-3 py-2"><i class="fa-solid fa-triangle-exclamation me-1"></i> Menipis</span>
                                    @else
                                        <span class="badge bg-success px-3 py-2"><i class="fa-solid fa-circle-check me-1"></i> Aman</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-box-open fs-1 mb-3 d-block" style="color: #ccc;"></i>
                                    Belum ada produk yang terdaftar.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

</body>
</html>