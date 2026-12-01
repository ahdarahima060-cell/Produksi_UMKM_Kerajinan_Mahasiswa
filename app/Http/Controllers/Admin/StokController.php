<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Produksi;
use App\Models\OrderItem;

class StokController extends Controller
{
    public function index()
    {
        // Ambil semua produk
        $produks = Produk::orderBy('stok', 'asc')->get();
        
        // Siapkan array untuk menyimpan data rincian per produk
        $rincian_stok = [];

        foreach ($produks as $produk) {
            // 1. Hitung Total Produksi (dari tabel produksi)
            $total_produksi = Produksi::where('produk_id', $produk->id)->sum('jumlah_produksi');
            
            // 2. Hitung Total Terjual (dari tabel order_items)
            $total_terjual = OrderItem::where('produksi_id', $produk->id)->sum('jumlah_beli');

            // 3. Masukkan ke array
            $rincian_stok[] = (object) [
                'id' => $produk->id,
                'nama_produk' => $produk->nama_produk,
                'harga' => $produk->harga,
                'total_produksi' => $total_produksi,
                'total_terjual' => $total_terjual,
                'sisa_stok' => $produk->stok, // Mengambil dari kolom stok yang sudah otomatis terupdate
            ];
        }

        // Hitung ringkasan
        $total_jenis_produk = $produks->count();
        $stok_menipis = $produks->where('stok', '<', 5)->where('stok', '>', 0)->count();
        $stok_habis = $produks->where('stok', 0)->count();

        return view('admin.stok.index', compact(
            'rincian_stok', 
            'total_jenis_produk', 
            'stok_menipis', 
            'stok_habis'
        ));
    }
}