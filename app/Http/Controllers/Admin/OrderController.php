<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Pesanan::with(['pengguna', 'item_pesanan.produk'])->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.dashboard.orders', compact('orders'));
    }

    public function updateResi(Request $request, $order_id)
    {
        $request->validate([
            'nomor_resi' => 'required|string|max:100',
        ]);

        $order = Pesanan::findOrFail($order_id);
        $order->update([
            'nomor_resi' => $request->nomor_resi,
            'status_pesanan' => 'dikirim',
        ]);

        return back()->with('success', 'Nomor resi berhasil diperbarui dan status diubah menjadi dikirim.');
    }
    public function updateStatus(Request $request, $order_id)
    {
        $request->validate([
            'status_pesanan' => 'required|in:menunggu_pembayaran,diproses,dikirim,selesai,dibatalkan'
        ]);

        $statusBaru = $request->status_pesanan;
        $statusLama = null;

        try {
            DB::transaction(function () use ($order_id, $statusBaru, &$statusLama) {
                $pesanan = Pesanan::lockForUpdate()->findOrFail($order_id);
                $statusLama = $pesanan->status_pesanan;

                if ($statusLama === $statusBaru) {
                    return;
                }

                $statusTerpotong = ['diproses', 'dikirim', 'selesai'];
                $wasDeducted = in_array($statusLama, $statusTerpotong);
                $willBeDeducted = in_array($statusBaru, $statusTerpotong);

                $orderItems = ItemPesanan::where('order_id', $pesanan->getKey())->get();

                // 1. Pesanan dibatalkan / dikembalikan ke belum dibayar dari status aktif -> Increment stok
                if ($wasDeducted && !$willBeDeducted) {
                    foreach ($orderItems as $item) {
                        $produk = Produk::where('product_id', $item->product_id)
                            ->lockForUpdate()
                            ->first();

                        if ($produk) {
                            $produk->increment('stok', (int) $item->jumlah);
                        }
                    }
                }

                // 2. Pesanan diaktifkan kembali (dibatalkan/menunggu_pembayaran -> diproses/dikirim/selesai) -> Decrement stok
                if (!$wasDeducted && $willBeDeducted) {
                    foreach ($orderItems as $item) {
                        $produk = Produk::where('product_id', $item->product_id)
                            ->lockForUpdate()
                            ->first();

                        if (!$produk || $produk->stok < $item->jumlah) {
                            $namaProduk = $produk->nama_produk ?? 'Produk';
                            $sisaStok = $produk->stok ?? 0;
                            throw new \RuntimeException("Gagal mengubah status: stok {$namaProduk} tidak mencukupi (tersedia: {$sisaStok}, dibutuhkan: {$item->jumlah}).");
                        }

                        $produk->decrement('stok', (int) $item->jumlah);
                    }
                }

                $pesanan->update([
                    'status_pesanan' => $statusBaru
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        // Berikan pesan sukses yang spesifik jika pesanan dibatalkan (revoke otomatis)
        if ($statusBaru === 'dibatalkan' && $statusLama !== 'dibatalkan') {
            return back()->with('success', 'Pesanan berhasil dibatalkan (Revoke otomatis). Stok produk dan kalkulasi pendapatan pada Blockchain telah disesuaikan.');
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}