<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk | Ruang Karya</title>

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

        body {
            margin: 0;
            background: var(--krem);
            color: var(--teks);
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            padding: 28px 18px;
            background: var(--hijau);
            color: white;
        }

        .brand {
            margin-bottom: 8px;
            font-size: 25px;
            font-weight: bold;
        }

        .brand-desc {
            margin-bottom: 20px;
            color: #d6e2d9;
            font-size: 14px;
            line-height: 1.6;
        }

        .sidebar-divider {
            margin-bottom: 15px;
            border-color: rgba(255, 255, 255, .2);
        }

        .menu-label {
            margin: 18px 12px 10px;
            color: #c6d6cc;
            font-size: 11px;
            letter-spacing: 1px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 7px;
            padding: 13px 12px;
            border-radius: 10px;
            color: #f2f6f3;
            font-size: 14px;
            text-decoration: none;
            transition: .2s;
        }

        .menu-link i {
            width: 19px;
            flex-shrink: 0;
            text-align: center;
        }

        .menu-link:hover,
        .menu-link.active {
            background: var(--hijau-aktif);
            color: white;
        }

        .menu-link.active {
            font-weight: bold;
        }

        .logout-form {
            margin-top: auto;
        }

        .logout-btn {
            width: 100%;
            padding: 12px;
            border: 1px solid #91aa9b;
            border-radius: 9px;
            background: transparent;
            color: white;
            transition: .2s;
        }

        .logout-btn:hover {
            background: var(--hijau-aktif);
            color: white;
        }

        .page-content {
            min-height: 100vh;
            margin-left: 250px;
            padding: 32px 38px;
        }

        .main-content {
            max-width: 1100px;
            margin: 0 auto;
        }

        .breadcrumb {
            font-size: 13px;
        }

        .breadcrumb a {
            color: var(--hijau);
            text-decoration: none;
        }

        .page-title h2 {
            font-size: 26px;
            font-weight: 600;
        }

        .page-title p {
            color: #777;
            font-size: 14px;
        }

        .form-card {
            background: white;
            border: 1px solid #e9e9e1;
            border-radius: 14px;
            padding: 28px;
        }

        .section-title {
            font-size: 17px;
            font-weight: 600;
            margin-bottom: 22px;
        }

        .form-label {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .form-control {
            min-height: 42px;
            border-color: #dfe4dd;
            border-radius: 7px;
            font-size: 14px;
        }

        textarea.form-control {
            min-height: 110px;
        }

        .form-control:focus {
            border-color: var(--hijau);
            box-shadow: 0 0 0 2px rgba(49, 91, 70, .12);
        }

        .upload-area {
            border: 2px dashed #cbd5cb;
            border-radius: 9px;
            background: #fafbf8;
            padding: 28px 18px;
            text-align: center;
        }

        .upload-icon {
            font-size: 35px;
            color: var(--hijau);
            margin-bottom: 12px;
        }

        .upload-area p {
            font-size: 14px;
            margin-bottom: 6px;
        }

        .upload-area small {
            color: #777;
            font-size: 12px;
        }

        .upload-area .form-control {
            margin-top: 18px;
            background: white;
            text-align: left;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 20px;
            margin-top: 25px;
            border-top: 1px solid #eeeeea;
        }

        .form-actions .btn {
            padding: 9px 18px;
            border-radius: 7px;
            font-size: 14px;
        }

        .btn-green {
            background: var(--hijau);
            color: white;
            border: 1px solid var(--hijau);
        }

        .btn-green:hover {
            background: #254635;
            color: white;
        }

        .admin-badge {
            padding: 10px 15px;
            border: 1px solid #e9e7df;
            border-radius: 10px;
            background: white;
            white-space: nowrap;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .logout-form {
                margin-top: 16px;
            }

            .page-content {
                margin-left: 0;
                padding: 24px 18px;
            }
        }

        @media (max-width: 576px) {
            .form-card {
                padding: 18px;
            }

            .form-actions {
                flex-direction: column-reverse;
            }

            .form-actions .btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="brand">
            <i class="fa-solid fa-leaf me-2"></i>Ruang Karya
        </div>
        <div class="brand-desc">Sistem Produksi UMKM Mahasiswa</div>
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
        <div class="menu-link">
            <i class="fa-solid fa-boxes-stacked"></i>
            Stok Otomatis
        </div>

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fa-solid fa-right-from-bracket me-2"></i>Logout
            </button>
        </form>
    </aside>

    <main class="page-content">
        <div class="main-content">

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.produk.index') }}">Produk</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        Tambah Produk
                    </li>
                </ol>
            </nav>

            <div class="page-title mb-4 d-flex align-items-center justify-content-between gap-3 flex-wrap">
                <div>
                    <h2>Tambah Produk</h2>
                    <p>Masukkan informasi produk kerajinan UMKM.</p>
                </div>
                <div class="admin-badge">
                    <i class="fa-solid fa-user-shield me-2"></i>{{ auth()->user()->name }}
                </div>
            </div>

            <div class="form-card">

                <form action="{{ route('admin.produk.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">

                        <!-- Kolom kiri: Informasi produk -->
                        <div class="col-lg-7">
                            <h5 class="section-title">Informasi Produk</h5>

                            <div class="mb-3">
                                <label for="nama_produk" class="form-label">
                                    Nama Produk
                                </label>
                                <input
                                    type="text"
                                    name="nama_produk"
                                    id="nama_produk"
                                    class="form-control"
                                    value="{{ old('nama_produk') }}"
                                    placeholder="Contoh: Gelang Manik"
                                    required>

                                @error('nama_produk')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="kategori" class="form-label">
                                    Kategori
                                </label>
                                <input
                                    type="text"
                                    name="kategori"
                                    id="kategori"
                                    class="form-control"
                                    value="{{ old('kategori') }}"
                                    placeholder="Contoh: Aksesoris">

                                @error('kategori')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="harga" class="form-label">
                                        Harga (Rp)
                                    </label>
                                    <input
                                        type="number"
                                        name="harga"
                                        id="harga"
                                        class="form-control"
                                        min="0"
                                        step="0.01"
                                        value="{{ old('harga') }}"
                                        placeholder="15000"
                                        required>

                                    @error('harga')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="stok" class="form-label">
                                        Stok
                                    </label>
                                    <input
                                        type="number"
                                        name="stok"
                                        id="stok"
                                        class="form-control"
                                        min="0"
                                        value="{{ old('stok', 0) }}"
                                        placeholder="Jumlah stok"
                                        required>

                                    @error('stok')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">
                                    Deskripsi
                                </label>
                                <textarea
                                    name="deskripsi"
                                    id="deskripsi"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Jelaskan bahan atau keunikan produk...">{{ old('deskripsi') }}</textarea>

                                @error('deskripsi')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Kolom kanan: Gambar produk -->
                        <div class="col-lg-5">
                            <h5 class="section-title">Gambar Produk</h5>

                            <div class="upload-area">
                                <div class="upload-icon">↑</div>

                                <p class="fw-semibold">
                                    Pilih gambar produk
                                </p>

                                <small>
                                    Format JPG, JPEG, PNG, atau WEBP.
                                </small>

                                <input
                                    type="file"
                                    name="gambar"
                                    id="gambar"
                                    class="form-control"
                                    accept="image/jpeg,image/png,image/webp">

                                @error('gambar')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                    </div>

                    <!-- Tombol aksi -->
                    <div class="form-actions">
                        <a href="{{ route('admin.produk.index') }}"
                           class="btn btn-outline-secondary">
                            Batal
                        </a>

                        <button type="submit" class="btn btn-green">
                            Simpan Produk
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </main>

</body>
</html>