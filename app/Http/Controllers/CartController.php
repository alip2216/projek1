<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\Order;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        // Kalau cart kosong, tampilkan kosong (boleh)
        if (empty($cart)) {
            $total = 0;
            return view('cart.index', compact('cart', 'total'));
        }

        // Guard: kalau cart ada, user wajib sudah punya draft (alamat)
        $hasDraft = Order::where('user_id', auth()->id())
            ->where('status', 'draft')
            ->exists();

        if (!$hasDraft) {
            return redirect()->route('checkout.create')
                ->with('error', 'Silakan isi alamat pengiriman terlebih dahulu.');
        }

        $total = (int) collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']);

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, Products $product)
    {
        $qty = max(1, (int) $request->qty);
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty'] += $qty;
        } else {
            $cart[$product->id] = [
                'name'  => $product->name,
                'price' => $product->price,
                'qty'   => $qty,
                'image' => $product->image,
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'total_items' => (int) collect($cart)->sum('qty'),
        ]);
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Produk berhasil dihapus dari keranjang');
    }
}
