<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pesanan - Admin Ruang Karya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f7f5ef; font-family: Arial, sans-serif; }
        .navbar-admin { background-color: #315b46; padding: 15px 5%; color: white; display: flex; justify-content: space-between; align-items: center; }
        .container { margin-top: 40px; }
        .card { border-radius: 12px; border: 1px solid #e5e9e1; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .table th { background-color: #eaf0e6; color: #315b46; font-weight: bold; }
        .btn-detail { background-color: #315b46; color: white; border: none; }
        .btn-detail:hover { background-color: #244535; color: white; }
    </style>
</head>
<body>

    <div class="navbar-admin">
        <h4 class="mb-0"><i class="fa-solid fa-leaf me-2"></i>Ruang Karya - Admin</h4>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm fw-bold text-success">Kembali ke Dashboard</a>
    </div>

    <div class="container">
        <h3 class="mb-4" style="color: #315b46; font-weight: bold;">Daftar Pesanan Masuk</h3>

        <div class="card">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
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
                                <a href="{{ route('admin.pesanan.show', $item->id) }}" class="btn btn-sm btn-detail">Periksa & Proses</a>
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
    </div>
</body>
</html>