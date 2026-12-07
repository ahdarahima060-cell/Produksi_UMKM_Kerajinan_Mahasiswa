<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk | Ruang Karya</title>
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
        
        /* Sidebar CSS (Sama dengan Dashboard) */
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
        .table th { background-color: #eaf0e6; color: var(--hijau); }
        .table td { vertical-align: middle; }
        .btn-green { background-color: var(--hijau); color: white; }
        .btn-green:hover { background-color: var(--hijau-aktif); color: white; }
        
        @media (max-width: 768px) {
            .sidebar { width: 100%; min-height: auto; position: relative; }
            .main-content { margin-left: 0; padding: 24px 18px; }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR ADMIN LENGKAP -->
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
                <h2 class="fw-bold" style="color: var(--hijau);">Kelola Produk</h2>
                <p class="text-muted small mb-0">Tambah, lihat, ubah, dan hapus produk kerajinan.</p>
            </div>
            <a href="{{ route('admin.produk.create') }}" class="btn btn-green">
                <i class="fa-solid fa-plus me-1"></i> Tambah Produk
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="panel">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead>
                        <tr>
                            <th width="5%">No.</th>
                            <th width="15%">Gambar</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produks as $index => $produk)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="text-center">
                                <!-- PERBAIKAN PATH GAMBAR: Menggunakan images/products -->
                                @if($produk->gambar)
                                    <img src="{{ asset('images/products/' . $produk->gambar) }}" alt="{{ $produk->nama_produk }}" class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                @else
                                    <span class="badge bg-secondary">No Image</span>
                                @endif
                            </td>
                            <td>{{ $produk->nama_produk }}</td>
                            <td>{{ $produk->kategori }}</td>
                            <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                            <td>{{ $produk->stok }} unit</td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('admin.produk.edit', $produk->id) }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen"></i></a>
                                <form action="{{ route('admin.produk.destroy', $produk->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada data produk.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                &larr; Kembali ke Dashboard
            </a>
        </div>
    </main>

</body>
</html>