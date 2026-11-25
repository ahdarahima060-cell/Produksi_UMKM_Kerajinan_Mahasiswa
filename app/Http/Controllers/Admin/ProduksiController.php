<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Produksi;
use App\Models\OrderItem; // Tambahan untuk laporan penjualan
use Illuminate\Http\Request;

class ProduksiController extends Controller
{
    // 1. Menampilkan halaman Laporan Produksi & Penjualan
    public function index()
    {
        // Hitung Total Produksi
        $total_produksi = Produksi::sum('jumlah_produksi');
        
        // Hitung Total Penjualan
        $total_penjualan = OrderItem::sum('jumlah_beli');

        // Ambil riwayat produksi
        $riwayat_produksi = Produksi::with('produk')
            ->orderBy('tanggal_produksi', 'desc')
            ->get();

        // Ambil riwayat penjualan
        $riwayat_penjualan = OrderItem::with(['produksi.produk'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.produksi.index', compact(
            'total_produksi', 
            'total_penjualan', 
            'riwayat_produksi', 
            'riwayat_penjualan'
        ));
    }

    // 2. Menampilkan form tambah produksi
    public function create()
    {
        $produks = Produk::orderBy('nama_produk')->get();

        return view('admin.produksi.create', compact('produks'));
    }

    // 3. Menyimpan data produksi (dan menambah stok otomatis)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah_produksi' => 'required|integer|min:1',
            'tanggal_produksi' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        // Simpan ke tabel produksi
        Produksi::create($validated);

        // LOGIKA STOK OTOMATIS: Tambah stok produk
        Produk::where('id', $request->produk_id)->increment('stok', $request->jumlah_produksi);

        return redirect()
            ->route('admin.produksi.index')
            ->with('success', 'Data produksi berhasil ditambahkan dan stok telah diperbarui.');
    }

    // 4. Melihat detail produksi
    public function show(Produksi $produksi)
    {
        $produksi->load('produk');

        return view('admin.produksi.show', compact('produksi'));
    }

    // 5. Menampilkan form edit
    public function edit(Produksi $produksi)
    {
        $produks = Produk::orderBy('nama_produk')->get();

        return view('admin.produksi.edit', compact('produksi', 'produks'));
    }

    // 6. Memperbarui data produksi (dan menyesuaikan stok otomatis)
    public function update(Request $request, Produksi $produksi)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah_produksi' => 'required|integer|min:1',
            'tanggal_produksi' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        // Hitung selisih jumlah lama dan jumlah baru
        $selisih = $request->jumlah_produksi - $produksi->jumlah_produksi;

        // Update data produksi
        $produksi->update($validated);

        // LOGIKA STOK OTOMATIS: Sesuaikan stok berdasarkan selisih
        Produk::where('id', $request->produk_id)->increment('stok', $selisih);

        return redirect()
            ->route('admin.produksi.index')
            ->with('success', 'Data produksi berhasil diperbarui dan stok telah disesuaikan.');
    }

    // 7. Menghapus data produksi (dan mengurangi stok otomatis)
    public function destroy(Produksi $produksi)
    {
        // LOGIKA STOK OTOMATIS: Kurangi stok sebelum data dihapus
        Produk::where('id', $produksi->produk_id)->decrement('stok', $produksi->jumlah_produksi);
        
        // Hapus data
        $produksi->delete();

        return redirect()
            ->route('admin.produksi.index')
            ->with('success', 'Data produksi berhasil dihapus dan stok telah dikembalikan.');
    }
}
