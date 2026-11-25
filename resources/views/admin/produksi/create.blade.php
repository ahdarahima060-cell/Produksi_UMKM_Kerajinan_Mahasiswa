<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Produksi Baru - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f7f5ef; font-family: Arial, sans-serif; }
        .navbar-admin { background-color: #315b46; padding: 15px 5%; color: white; display: flex; justify-content: space-between; align-items: center; }
        .container { margin-top: 40px; max-width: 700px; }
        .card { border-radius: 12px; border: 1px solid #e5e9e1; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .form-label { font-weight: bold; color: #315b46; }
        .btn-green { background-color: #315b46; color: white; }
        .btn-green:hover { background-color: #244535; color: white; }
    </style>
</head>
<body>

    <div class="navbar-admin">
        <h4 class="mb-0"><i class="fa-solid fa-leaf me-2"></i>Ruang Karya - Admin</h4>
        <a href="{{ route('admin.produksi.index') }}" class="btn btn-light btn-sm fw-bold text-success">&larr; Kembali ke Laporan</a>
    </div>

    <div class="container">
        <h3 class="mb-4" style="color: #315b46; font-weight: bold;">Form Catat Produksi Baru</h3>

        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('admin.produksi.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Pilih Produk yang Dibuat</label>
                        <select name="produk_id" class="form-select" required>
                            <option value="">-- Pilih Produk --</option>
                            @foreach($produks as $produk)
                                <option value="{{ $produk->id }}">{{ $produk->nama_produk }} (Stok saat ini: {{ $produk->stok }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah Produksi (Unit)</label>
                        <input type="number" name="jumlah_produksi" class="form-control" placeholder="Contoh: 10" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tanggal Produksi</label>
                        <input type="date" name="tanggal_produksi" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Keterangan (Opsional)</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Contoh: Produksi batch pertama bulan ini"></textarea>
                    </div>

                    <button type="submit" class="btn btn-green w-100 py-2"><i class="fa-solid fa-save me-1"></i> Simpan Pencatatan</button>
                </form>
            </div>
        </div>
    </div>

</body>
</html>
