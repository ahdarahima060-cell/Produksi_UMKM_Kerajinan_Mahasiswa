<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Hitung Total Produk
        $total_produk = Produk::count();

        // 2. Hitung Total Pesanan
        $total_pesanan = Order::count();

        // 3. Hitung Total Pendapatan (Hanya dari pesanan yang Lunas)
        $total_pendapatan = Order::where('status_pembayaran', 'paid')->sum('total_harga');

        // 4. Ambil data Grafik Penjualan (7 transaksi terakhir yang lunas)
        $grafik_penjualan = Order::select(
                DB::raw('DATE(created_at) as tanggal'),
                DB::raw('SUM(total_harga) as total_harian')
            )
            ->where('status_pembayaran', 'paid') // Hanya hitung yang lunas
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'asc')
            ->limit(7)
            ->get();

        // Pisahkan data untuk Chart.js
        $label_tanggal = $grafik_penjualan->pluck('tanggal');
        $data_penjualan = $grafik_penjualan->pluck('total_harian');

        return view('admin.dashboard', compact(
            'total_produk', 
            'total_pesanan', 
            'total_pendapatan', 
            'label_tanggal', 
            'data_penjualan'
        ));
    }
}