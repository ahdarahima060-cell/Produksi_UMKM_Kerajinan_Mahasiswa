<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - Admin Ruang Karya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f7f5ef; font-family: Arial, sans-serif; }
        .navbar-admin { background-color: #315b46; padding: 15px 5%; color: white; display: flex; justify-content: space-between; align-items: center; }
        .container { margin-top: 40px; }
        .card { border-radius: 12px; border: 1px solid #e5e9e1; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        h5 { color: #315b46; font-weight: bold; border-bottom: 2px solid #eaf0e6; padding-bottom: 10px; }
    </style>
</head>
<body>

    <div class="navbar-admin">
        <h4 class="mb-0"><i class="fa-solid fa-leaf me-2"></i>Ruang Karya - Admin</h4>
        <a href="{{ route('admin.pesanan.index') }}" class="btn btn-light btn-sm fw-bold text-success">&larr; Kembali ke Daftar</a>
    </div>

    <div class="container">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <h3 class="mb-4" style="color: #315b46; font-weight: bold;">Detail Pesanan #{{ $pesanan->id }}</h3>

        <div class="card shadow-sm mb-4" style="border-left: 5px solid #315b46; background: #fff;">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="mb-1 fw-bold" style="border: none; padding: 0;">Tindakan Admin</h5>
                    <p class="text-muted mb-0 small">Ubah status pesanan ini setelah Anda memeriksa dan memprosesnya.</p>
                </div>
                <form action="{{ route('admin.pesanan.updateStatus', $pesanan->id) }}" method="POST" class="d-flex gap-2">
                    @csrf
                    <select name="status_pesanan" class="form-select fw-bold" style="width: 200px; color: #315b46;">
                        <option value="pending" {{ ($pesanan->status_pesanan ?? 'pending') == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                        <option value="diproses" {{ ($pesanan->status_pesanan ?? '') == 'diproses' ? 'selected' : '' }}>⚙️ Diproses</option>
                        <option value="dikirim" {{ ($pesanan->status_pesanan ?? '') == 'dikirim' ? 'selected' : '' }}>🚚 Dikirim</option>
                        <option value="selesai" {{ ($pesanan->status_pesanan ?? '') == 'selesai' ? 'selected' : '' }}>✅ Selesai</option>
                    </select>
                    <button type="submit" class="btn btn-success" style="background-color: #315b46; border-color: #315b46;">Simpan Status</button>
                </form>
            </div>
        </div>

        <div class="row">
            <div class="col-md-5 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="mb-3">Informasi Pengiriman</h5>
                        <p><strong>Nama Penerima:</strong> <br>{{ $pesanan->nama_penerima }}</p>
                        <p><strong>No. Telepon:</strong> <br>{{ $pesanan->no_telepon }}</p>
                        <p><strong>Alamat Lengkap:</strong> <br>{{ $pesanan->alamat_pengiriman }}</p>
                        <hr>
                        <p><strong>Metode Pembayaran:</strong> <br>{{ $pesanan->metode_pembayaran }}</p>
                        <p><strong>Status Pembayaran:</strong> <br>
                            @if($pesanan->status_pembayaran == 'paid')
                                <span class="badge bg-success">Lunas</span>
                            @elseif($pesanan->status_pembayaran == 'cod')
                                <span class="badge bg-info text-dark">COD (Bayar di Tempat)</span>
                            @else
                                <span class="badge bg-warning text-dark">{{ ucfirst($pesanan->status_pembayaran) }}</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-7 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="mb-3">Rincian Barang</h5>
                        <ul class="list-group list-group-flush mb-3">
                            @foreach($pesanan->items as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <!-- PERBAIKAN: Memanggil relasi produk, bukan produksi->produk -->
                                    <h6 class="mb-0 fw-bold">{{ $item->produk->nama_produk ?? 'Produk' }}</h6>
                                    <small class="text-muted">{{ $item->jumlah_beli }} x Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</small>
                                </div>
                                <span class="fw-bold text-success">Rp {{ number_format($item->jumlah_beli * $item->harga_satuan, 0, ',', '.') }}</span>
                            </li>
                            @endforeach
                        </ul>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <h5 class="mb-0">Total Belanja</h5>
                            <h3 class="mb-0 text-success fw-bold">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>