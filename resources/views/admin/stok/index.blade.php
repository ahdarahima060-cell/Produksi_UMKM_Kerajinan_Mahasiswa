<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Otomatis | Admin Ruang Karya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f7f5ef; font-family: Arial, sans-serif; }
        .navbar-admin { background-color: #315b46; padding: 15px 5%; color: white; display: flex; justify-content: space-between; align-items: center; }
        .container { margin-top: 40px; }
        .card { border-radius: 12px; border: 1px solid #e5e9e1; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .stat-card { background: white; padding: 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; border: 1px solid #e5e9e1; }
        .stat-icon { width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; }
        .table th { background-color: #eaf0e6; color: #315b46; font-weight: bold; text-align: center; }
        .table td { vertical-align: middle; }
        
        /* Kotak Perhitungan */
        .math-box { font-size: 13px; background: #f8f9fa; padding: 4px 8px; border-radius: 5px; border: 1px dashed #ccc; display: inline-block; color: #6c757d; }
    </style>
</head>
<body>

    <div class="navbar-admin">
        <h4 class="mb-0"><i class="fa-solid fa-leaf me-2"></i>Ruang Karya - Admin</h4>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm fw-bold text-success">Kembali ke Dashboard</a>
    </div>

    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 style="color: #315b46; font-weight: bold; margin: 0;">Stok Otomatis</h3>
                <p class="text-muted small mb-0">Sistem menghitung sisa stok berdasarkan (Total Produksi - Total Terjual).</p>
            </div>
            <a href="{{ route('admin.produksi.index') }}" class="btn btn-success" style="background-color: #315b46;"><i class="fa-solid fa-plus"></i> Catat Produksi</a>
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
    </div>
</body>
</html>