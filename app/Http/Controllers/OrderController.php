<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Carbon\Carbon;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::where('user_id', auth()->id())
            ->latest()
            ->with('items.product')
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        abort_if($order->user_id !== auth()->id(), 403);

        if ($order->status === 'pending' && $order->expired_at && now()->greaterThan($order->expired_at)) {
            $order->update(['status' => 'expired']);
        }

        $order->load('items.product');

        return view('orders.show', compact('order'));
    }

    public function pay(Order $order): RedirectResponse
    {
        abort_if($order->user_id !== auth()->id(), 403);

        // Tidak boleh bayar jika expired
        if ($order->status === 'expired') {
            return back()->with('error', 'Virtual Account sudah kadaluarsa.');
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Order tidak dalam status pending.');
        }

        $order->update(['status' => 'paid']);

        return back()->with('success', 'Pembayaran Virtual Account berhasil.');
    }
}
