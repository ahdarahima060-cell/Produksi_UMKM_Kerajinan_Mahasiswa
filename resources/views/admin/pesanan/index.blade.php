<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan | Admin Ruang Karya</title>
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
        .brand { font-size: 25px; font-weight: bold; margin-bottom: 8px; }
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
        .panel { background: white; border: 1px solid #e9e7df; border-radius: 14px; box-shadow: 0 4px 14px rgba(38, 59, 50, .04); padding: 20px; }
        .table th { background-color: #eaf0e6; color: var(--hijau); font-weight: bold; }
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
                <h2 class="fw-bold" style="color: var(--hijau);">Daftar Pesanan Masuk</h2>
                <p class="text-muted small mb-0">Periksa dan proses pesanan dari pembeli.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
        </div>

        <div class="panel">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>ID Pesanan</th>
                            <th>Tanggal</th>
                            <th>Pembeli</th>
                            <th>Total</th>
                            <th>Status Pembayaran</th>
                            <th>Status Pesanan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pesanan as $item)
                        <tr>
                            <td>#{{ $item->id }}</td>
                            <td>{{ $item->created_at->format('d M Y, H:i') }}</td>
                            <td>{{ $item->nama_penerima }}</td>
                            <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td>
                                @if($item->status_pembayaran == 'paid')
                                    <span class="badge bg-success">Lunas</span>
                                @elseif($item->status_pembayaran == 'cod')
                                    <span class="badge bg-info text-dark">COD</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status_pesanan == 'diproses')
                                    <span class="badge bg-primary">Diproses</span>
                                @elseif($item->status_pesanan == 'dikirim')
                                    <span class="badge bg-info text-dark">Dikirim</span>
                                @elseif($item->status_pesanan == 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-secondary">Pending</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.pesanan.show', $item->id) }}" class="btn btn-sm btn-green">Periksa & Proses</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada pesanan masuk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>