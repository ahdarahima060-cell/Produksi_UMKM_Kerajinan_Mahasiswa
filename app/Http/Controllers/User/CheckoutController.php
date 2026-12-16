<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class CheckoutController extends Controller
{
    /**
     * Konfigurasi Midtrans.
     */
    private function configureMidtrans(): void
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production', false);
        Config::$isSanitized = config('midtrans.is_sanitized', true);
        Config::$is3ds = config('midtrans.is_3ds', true);
    }

    // 1. Menampilkan halaman checkout
    public function index(Request $request)
    {
        $selectedIds = $request->query('items');

        if (empty($selectedIds)) {
            return redirect()
                ->route('user.keranjang.index')
                ->with('error', 'Pilih minimal satu produk untuk di-checkout.');
        }

        $ids = array_filter(
            array_unique(explode(',', $selectedIds)),
            fn ($id) => ctype_digit($id)
        );

        if (empty($ids)) {
            return redirect()
                ->route('user.keranjang.index')
                ->with('error', 'Produk yang dipilih tidak valid.');
        }

        $keranjang = DB::table('cart_items')
            ->join('produks', 'cart_items.produk_id', '=', 'produks.id')
            ->where('cart_items.user_id', Auth::id())
            ->whereIn('produks.id', $ids)
            ->select(
                'produks.id as produk_id',
                'produks.nama_produk',
                'produks.harga',
                'produks.gambar',
                'cart_items.jumlah'
            )
            ->get();

        if ($keranjang->isEmpty()) {
            return redirect()
                ->route('user.keranjang.index')
                ->with('error', 'Produk yang dipilih tidak ditemukan di keranjang.');
        }

        $total_bayar = 0;

        foreach ($keranjang as $item) {
            $total_bayar += $item->harga * $item->jumlah;
        }

        return view('user.checkout.index', compact(
            'keranjang',
            'total_bayar',
            'selectedIds'
        ));
    }

    // 2. Menyimpan pesanan dan memproses pembayaran
    public function simpan_pesanan(Request $request)
    {
        $request->validate([
            'nama_penerima' => 'required',
            'no_telepon' => 'required',
            'alamat_pengiriman' => 'required',
            'selected_items' => 'required',
            'metode_pembayaran' => 'required|in:Cashless,COD',
        ]);

        $ids = array_filter(
            array_unique(explode(',', $request->selected_items)),
            fn ($id) => ctype_digit($id)
        );

        if (empty($ids)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk yang dipilih tidak valid.',
            ], 422);
        }

        $keranjang = DB::table('cart_items')
            ->join('produks', 'cart_items.produk_id', '=', 'produks.id')
            ->where('cart_items.user_id', Auth::id())
            ->whereIn('produks.id', $ids)
            ->select(
                'produks.id as produk_id',
                'produks.nama_produk',
                'produks.harga',
                'cart_items.jumlah'
            )
            ->get();

        if ($keranjang->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Keranjang kosong atau produk tidak ditemukan.',
            ], 422);
        }

        $total_bayar = 0;

        foreach ($keranjang as $item) {
            $total_bayar += $item->harga * $item->jumlah;
        }

        // Membuat pesanan dan detail pesanan.
        $pesanan_baru = DB::transaction(function () use (
            $request,
            $keranjang,
            $total_bayar
        ) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'nama_penerima' => $request->nama_penerima,
                'no_telepon' => $request->no_telepon,
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'total_harga' => $total_bayar,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status_pembayaran' => $request->metode_pembayaran === 'COD'
                    ? 'cod'
                    : 'pending',
                'status_pesanan' => 'pending',
            ]);

            foreach ($keranjang as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'produksi_id' => $item->produk_id,
                    'jumlah_beli' => $item->jumlah,
                    'harga_satuan' => $item->harga,
                ]);
            }

            return $order;
        });

        // Pembayaran COD.
        if ($request->metode_pembayaran === 'COD') {
            DB::table('cart_items')
                ->where('user_id', Auth::id())
                ->whereIn('produk_id', $ids)
                ->delete();

            return response()->json([
                'status' => 'success',
                'redirect' => route(
                    'user.checkout.sukses',
                    $pesanan_baru->id
                ),
            ]);
        }

        // Pembayaran Cashless menggunakan Midtrans.
        try {
            $this->configureMidtrans();

            $item_details = [];

            foreach ($keranjang as $item) {
                $item_details[] = [
                    'id' => (string) $item->produk_id,
                    'price' => (int) $item->harga,
                    'quantity' => (int) $item->jumlah,
                    'name' => substr($item->nama_produk, 0, 50),
                ];
            }

            $params = [
                'transaction_details' => [
                    'order_id' => $pesanan_baru->id . '-' . time(),
                    'gross_amount' => (int) $total_bayar,
                ],
                'item_details' => $item_details,
                'customer_details' => [
                    'first_name' => $request->nama_penerima,
                    'phone' => $request->no_telepon,
                ],
            ];

            $snapToken = Snap::getSnapToken($params);

            $pesanan_baru->update([
                'snap_token' => $snapToken,
            ]);

            // Keranjang dihapus setelah token berhasil dibuat.
            DB::table('cart_items')
                ->where('user_id', Auth::id())
                ->whereIn('produk_id', $ids)
                ->delete();

            return response()->json([
                'status' => 'success',
                'snap_token' => $snapToken,
                'order_id' => $pesanan_baru->id,
            ]);

        } catch (\Throwable $e) {
            // Hapus pesanan yang gagal dibuatkan token.
            DB::transaction(function () use ($pesanan_baru) {
                $pesanan_baru->items()->delete();
                $pesanan_baru->delete();
            });

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal terhubung ke Midtrans: ' . $e->getMessage(),
            ], 500);
        }
    }

    // 3. Halaman pesanan berhasil
    public function sukses($id)
    {
        $order = Order::findOrFail($id);

        // Jangan mengubah status pembayaran di sini.
        // Status paid hanya boleh diberikan setelah webhook Midtrans
        // mengonfirmasi pembayaran.

        return view('user.checkout.sukses', compact('order'));
    }

    // 4. Menangani webhook / notifikasi pembayaran Midtrans
    public function handleWebhook(Request $request)
    {
        try {
            $this->configureMidtrans();

            // SDK Midtrans memvalidasi signature notifikasi.
            $notif = new Notification();

            $transaction = $notif->transaction_status;
            $order_id_midtrans = $notif->order_id;
            $fraud = $notif->fraud_status ?? null;

            // Order ID Midtrans menggunakan format: ID-WAKTU.
            $order_id = explode('-', $order_id_midtrans)[0];

            $order = Order::find($order_id);

            if (!$order) {
                return response()->json([
                    'message' => 'Order not found',
                ], 404);
            }

            // Perbarui status sesuai hasil notifikasi Midtrans.
            if ($transaction === 'capture') {
                if ($fraud === 'challenge') {
                    $order->update([
                        'status_pembayaran' => 'challenge',
                    ]);
                } elseif ($fraud === 'accept') {
                    $order->update([
                        'status_pembayaran' => 'paid',
                    ]);
                }
            } elseif ($transaction === 'settlement') {
                $order->update([
                    'status_pembayaran' => 'paid',
                ]);
            } elseif ($transaction === 'pending') {
                $order->update([
                    'status_pembayaran' => 'pending',
                ]);
            } elseif (in_array($transaction, ['deny', 'cancel'])) {
                $order->update([
                    'status_pembayaran' => 'failed',
                ]);
            } elseif ($transaction === 'expire') {
                $order->update([
                    'status_pembayaran' => 'expired',
                ]);
            }

            return response()->json([
                'message' => 'Webhook received',
            ]);

        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Webhook processing failed',
            ], 500);
        }
    }
}
