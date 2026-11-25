<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pencatatan Produksi & Penjualan | Ruang Karya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f7f5ef; color: #26352d; font-family: Arial, sans-serif; }
        .sidebar { background: #315c49; color: white; min-height: 100vh; padding: 25px 18px; }
        .sidebar a { color: white; text-decoration: none; display: block; padding: 12px; margin-bottom: 8px; border-radius: 8px; }
        .sidebar a:hover, .sidebar a.active { background: #47745d; }
        .content { padding: 32px; }
        .panel { background: white; border: 1px solid #e9e9e1; border-radius: 12px; padding: 24px; }
        .btn-green { background: #315c49; color: white; border: none; }
        .btn-green:hover { background: #254635; color: white; }
        
        /* CSS Tambahan untuk Kotak Ringkasan */
        .stat-card { background: white; padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; border: 1px solid #e9e9e1; box-shadow: 0 4px 15px rgba(0,0,0,0.02); }
        .stat-icon { width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        
        /* CSS untuk Tabs */
        .nav-tabs .nav-link { color: #315c49; font-weight: bold; border: none; }
        .nav-tabs .nav-link.active { color: #315c49; border-bottom: 3px solid #315c49; background: transparent; }
        .table th { background-color: #eaf0e6; color: #315c49; font-weight: bold; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- SIDEBAR -->
        <aside class="col-md-2 sidebar">
            <h4 class="fw-bold"><i class="fa-solid fa-leaf me-2"></i>Ruang Karya</h4>
            <p class="small" style="color: #d6e2d9;">Sistem Produksi UMKM Mahasiswa</p>
            <hr>
            <a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house me-2"></i> Dashboard</a>
            <a href="{{ route('admin.produk.index') }}"><i class="fa-solid fa-box me-2"></i> Kelola Produk</a>
            <a href="{{ route('admin.produksi.index') }}" class="active"><i class="fa-solid fa-clipboard-list me-2"></i> Produksi & Penjualan</a>

            <form action="{{ route('logout') }}" method="POST" class="mt-4">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</button>
            </form>
        </aside>

        <!-- KONTEN UTAMA -->
        <main class="col-md-10 content">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <h2 class="fw-bold" style="color: #315c49;">Pencatatan Produksi & Penjualan</h2>
                    <p class="text-secondary mb-0">Pantau jumlah produk yang dibuat dan terjual.</p>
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

            @if ($errors->any())
                <div class="alert alert-danger">Ada data yang perlu diperbaiki.</div>
            @endif

            <!-- KOTAK RINGKASAN -->
            <div class="row mb-4">
                <div class="col-md-6 mb-3 mb-md-0">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #e3f2fd; color: #0d6efd;"><i class="fa-solid fa-hammer"></i></div>
                        <div>
                            <div class="text-muted small">Total Produk Dibuat (Produksi)</div>
                            <h3 class="mb-0 fw-bold">{{ number_format($total_produksi, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">Unit</span></h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="stat-card">
                        <div class="stat-icon" style="background: #d4edda; color: #155724;"><i class="fa-solid fa-cart-shopping"></i></div>
                        <div>
                            <div class="text-muted small">Total Produk Terjual (Penjualan)</div>
                            <h3 class="mb-0 fw-bold">{{ number_format($total_penjualan, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">Unit</span></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABEL RIWAYAT DENGAN TAB -->
            <div class="panel">
                <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="produksi-tab" data-bs-toggle="tab" data-bs-target="#produksi" type="button" role="tab"><i class="fa-solid fa-industry me-1"></i> Riwayat Produksi</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="penjualan-tab" data-bs-toggle="tab" data-bs-target="#penjualan" type="button" role="tab"><i class="fa-solid fa-money-bill-trend-up me-1"></i> Riwayat Penjualan</button>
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
                                        <th>Nama Produk</th>
                                        <th>Jumlah Dibuat</th>
                                        <th>Keterangan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($riwayat_produksi as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->tanggal_produksi)->format('d-m-Y') }}</td>
                                            <td>{{ $item->produk->nama_produk ?? 'Produk tidak tersedia' }}</td>
                                            <td><span class="badge bg-primary fs-6">+{{ $item->jumlah_produksi }} Unit</span></td>
                                            <td>{{ $item->keterangan ?? '-' }}</td>
                                            <td class="text-nowrap">
                                                <a href="{{ route('admin.produksi.edit', $item) }}" class="btn btn-warning btn-sm"><i class="fa-solid fa-pen"></i></a>
                                                <form action="{{ route('admin.produksi.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus catatan produksi ini? Stok akan dikurangi kembali.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger btn-sm" type="submit"><i class="fa-solid fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center py-4">Belum ada catatan produksi. Klik Tambah Produksi untuk memulai.</td>
                                        </tr>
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
                                        <th>Nama Produk</th>
                                        <th>Jumlah Terjual</th>
                                        <th>Total Pendapatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($riwayat_penjualan as $index => $jual)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $jual->created_at->format('d-m-Y H:i') }}</td>
                                            <td>{{ $jual->produk->nama_produk ?? 'Produk tidak tersedia' }}</td>
                                            <td><span class="badge bg-success fs-6">-{{ $jual->jumlah_beli }} Unit</span></td>
                                            <td class="fw-bold text-success">Rp {{ number_format($jual->harga_satuan * $jual->jumlah_beli, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">Belum ada produk yang terjual.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>

            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary mt-4">
                &larr; Kembali ke Dashboard
            </a>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
