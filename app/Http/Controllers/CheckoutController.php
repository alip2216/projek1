<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CheckoutController extends Controller
{
    private function getCart(): array
    {
        return session('cart', []);
    }

    private function cartSubtotal(array $cart): int
    {
        return (int) collect($cart)->sum(fn ($item) => ((int) $item['price']) * ((int) $item['qty']));
    }

    /**
     * Ambil draft terbaru user (lebih aman daripada firstOrCreate yang bisa nyangkut di draft lama)
     */
    private function getDraftOrder(): ?Order
    {
        return Order::where('user_id', auth()->id())
            ->where('status', 'draft')
            ->latest()
            ->first();
    }

    /**
     * Ambil draft terbaru, jika belum ada maka buat draft baru.
     */
    private function getOrCreateDraft(int $subtotal): Order
    {
        $draft = $this->getDraftOrder();

        if ($draft) {
            return $draft;
        }

        return Order::create([
            'user_id'     => auth()->id(),
            'status'      => 'draft',
            'total_price' => $subtotal,
        ]);
    }

    /**
     * STEP 1: ALAMAT
     */
    public function create()
    {
        $cart = $this->getCart();

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong');
        }

        $draft = $this->getDraftOrder();

        return view('checkout.index', compact('draft'));
    }

    /**
     * SIMPAN ALAMAT -> UPDATE/CREATE ORDER DRAFT + SYNC ITEMS
     */
    public function store(Request $request)
    {
        $request->validate([
            'receiver_name'  => 'required|string|max:100',
            'phone'          => 'required|string|max:20',
            'address_detail' => 'required|string|min:10',
            'lat'            => 'required|numeric',
            'lng'            => 'required|numeric',
        ]);

        $cart = $this->getCart();

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong');
        }

        DB::transaction(function () use ($request, $cart) {
            $subtotal = $this->cartSubtotal($cart);

            // 1) Ambil draft terbaru atau buat baru (fix bug draft nyangkut)
            $order = $this->getOrCreateDraft($subtotal);

            // 2) Update data alamat + total
            $order->update([
                'total_price'   => $subtotal,
                'receiver_name' => $request->receiver_name,
                'phone'         => $request->phone,
                'address'       => $request->address_detail,
                'lat'           => $request->lat,
                'lng'           => $request->lng,
            ]);

            // 3) Sync items: hapus item lama draft lalu buat ulang dari cart
            OrderItem::where('order_id', $order->id)->delete();

            foreach ($cart as $productId => $item) {
                $qty = (int) ($item['qty'] ?? 0);
                $price = (int) ($item['price'] ?? 0);

                if ($qty <= 0) {
                    continue;
                }

                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $productId,
                    'qty'        => $qty,
                    'price'      => $price,               // harga satuan (snapshot)
                    'subtotal'   => $price * $qty,
                ]);
            }
        });

        return redirect()->route('cart.index')->with('success', 'Alamat disimpan. Silakan review pesanan.');
    }

    /**
     * STEP 3: PEMBAYARAN
     */
    public function payment()
    {
        $order = $this->getDraftOrder();

        if (!$order) {
            return redirect()->route('checkout.create')->with('error', 'Silakan isi alamat terlebih dahulu.');
        }

        return view('checkout.payment', compact('order'));
    }

    /**
     * PROSES BAYAR: draft -> pending + VA
     */
    public function pay(Request $request)
    {
        // Fix bug payment method: dukung BRI & Mandiri kalau di UI ada opsinya
        $request->validate([
            'payment_method' => 'required|in:va_bca,va_bri,va_mandiri,va_bni,ewallet,retail',
        ]);

        $order = $this->getDraftOrder();

        if (!$order) {
            return redirect()->route('checkout.create')->with('error', 'Draft order tidak ditemukan.');
        }

        $cart = $this->getCart();

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong.');
        }

        // Recalculate total supaya aman
        $subtotal = $this->cartSubtotal($cart);

        DB::transaction(function () use ($order, $request, $subtotal, $cart) {
            // Update total + set pending + VA
            $order->update([
                'total_price'    => $subtotal,
                'payment_method' => $request->payment_method,
                'status'         => 'pending',
                'va_number'      => 'VA' . random_int(10000000, 99999999),
                'expired_at'     => Carbon::now()->addHours(24),
            ]);

            // Opsional tapi aman: pastikan order_items sesuai cart saat pembayaran
            // (kalau user ubah qty di tab lain, dll)
            OrderItem::where('order_id', $order->id)->delete();

            foreach ($cart as $productId => $item) {
                $qty = (int) ($item['qty'] ?? 0);
                $price = (int) ($item['price'] ?? 0);

                if ($qty <= 0) {
                    continue;
                }

                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $productId,
                    'qty'        => $qty,
                    'price'      => $price,
                    'subtotal'   => $price * $qty,
                ]);
            }
        });

        session()->forget('cart');

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran.');
    }
}
