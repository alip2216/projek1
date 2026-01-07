<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        // auto update expired
        Order::where('status', 'pending')
            ->whereNotNull('expired_at')
            ->where('expired_at', '<', now())
            ->update(['status' => 'expired']);

        $status = $request->get('status', 'all');
        $q = $request->get('q');

        // query utama (untuk tabel)
        $query = Order::query()
            ->with(['user', 'items.product'])
            ->latest();

        if ($q) {
            $query->where(function ($qq) use ($q) {
                $qq->where('id', $q)
                    ->orWhere('va_number', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($u) use ($q) {
                        $u->where('name', 'like', "%{$q}%")
                          ->orWhere('email', 'like', "%{$q}%");
                    });
            });
        }

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $orders = $query->paginate(10)->withQueryString();

        // ✅ counts untuk badge (ikut filter q biar konsisten)
        $countBase = Order::query();

        if ($q) {
            $countBase->where(function ($qq) use ($q) {
                $qq->where('id', $q)
                    ->orWhere('va_number', 'like', "%{$q}%")
                    ->orWhere('phone', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($u) use ($q) {
                        $u->where('name', 'like', "%{$q}%")
                          ->orWhere('email', 'like', "%{$q}%");
                    });
            });
        }

        $counts = [
            'all'     => (clone $countBase)->count(),
            'pending' => (clone $countBase)->where('status', 'pending')->count(),
            'paid'    => (clone $countBase)->where('status', 'paid')->count(),
            'expired' => (clone $countBase)->where('status', 'expired')->count(),
        ];

        return view('admin.orders.index', compact('orders', 'q', 'status', 'counts'));
    }

    public function show(Order $order)
    {
        if ($order->status === 'pending' && $order->expired_at && now()->greaterThan($order->expired_at)) {
            $order->update(['status' => 'expired']);
        }

        $order->load(['items.product', 'user']);

        return view('admin.orders.show', compact('order'));
    }
    public function markPaid(Order $order)
    {
        if ($order->status === 'expired') {
            return back()->with('error', 'Order sudah expired, tidak bisa ditandai paid.');
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Order bukan status pending.');
        }

        try {
            DB::transaction(function () use ($order) {

                // Load item + product
                $order->load(['items.product']);

                // Kunci baris order biar aman dari double proses (opsional tapi bagus)
                $order->lockForUpdate();

                // Cegah double-decrement jika ada request dobel
                if ($order->status !== 'pending') {
                    return;
                }

                // Validasi stok dulu (biar kalau ada 1 produk kurang stok, semuanya batal)
                foreach ($order->items as $item) {
                    $qty = (int) $item->qty;

                    if (!$item->product) {
                        throw new \Exception('Produk pada salah satu item tidak ditemukan.');
                    }

                    // kunci row product agar aman dari race condition
                    $product = \App\Models\Products::where('id', $item->product_id)->lockForUpdate()->first();

                    if (!$product) {
                        throw new \Exception('Produk tidak ditemukan.');
                    }

                    if ($product->stock < $qty) {
                        throw new \Exception("Stok tidak cukup untuk produk: {$product->name}. Sisa stok: {$product->stock}");
                    }
                }

                // Kalau semua aman, baru kurangi stok
                foreach ($order->items as $item) {
                    $qty = (int) $item->qty;

                    \App\Models\Products::where('id', $item->product_id)->decrement('stock', $qty);
                }

                // Update status order jadi paid
                $order->update([
                    'status' => 'paid',
                    // kalau kamu punya kolom paid_at, bisa tambahin:
                    // 'paid_at' => now(),
                ]);
            });

            return back()->with('success', 'Order berhasil ditandai paid dan stok produk otomatis berkurang.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroyExpired(Order $order)
    {
        abort_unless($order->status === 'expired', 403);

        $order->items()->delete();
        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order expired berhasil dihapus.');
    }
}
