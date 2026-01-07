@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-10">

    <h1 class="text-3xl font-bold mb-6">Produk Kesehatan</h1>

    @if($products->isEmpty())
        <div class="bg-white p-6 rounded-lg shadow text-center text-gray-600">
            Belum ada produk tersedia.
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($products as $product)
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    {{-- IMAGE --}}
                    <div class="bg-gray-50 h-48 flex items-center justify-center overflow-hidden rounded-t-lg">
                        <img
                            src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/400x250' }}"
                            alt="{{ $product->name }}"
                            class="max-h-40 w-auto object-contain transition-transform duration-300 hover:scale-105"
                        >
                    </div>

                    <div class="p-4">
                        {{-- NAME --}}
                        <h2 class="font-semibold text-lg">
                            {{ $product->name }}
                        </h2>

                        {{-- DESCRIPTION --}}
                        <p class="text-sm text-gray-600 mb-2">
                            {{ \Illuminate\Support\Str::limit($product->description ?? '', 80) }}
                        </p>

                        {{-- PRICE --}}
                        <p class="font-bold text-teal-600">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>

                        {{-- STOCK CHECK --}}
                        @if(!$product->isInStock())
                            <button
                                class="mt-4 bg-gray-400 text-white px-4 py-2 rounded w-full cursor-not-allowed"
                                disabled
                            >
                                Stok Habis
                            </button>
                        @else
                            {{-- ADD TO CART FORM --}}
                            <form
                                class="add-to-cart-form mt-4"
                                action="{{ route('cart.add', $product->id) }}"
                                method="POST"
                                data-price="{{ $product->price }}"
                                data-stock="{{ $product->stock }}"
                            >
                                @csrf

                                {{-- QTY CONTROLLER --}}
                                <div class="flex items-center gap-3">
                                    <button
                                        type="button"
                                        class="qty-minus w-8 h-8 rounded border flex items-center justify-center text-gray-600"
                                    >
                                        −
                                    </button>

                                    <input
                                        type="number"
                                        name="qty"
                                        value="1"
                                        min="1"
                                        max="{{ $product->stock }}"
                                        class="qty-input w-14 text-center border rounded py-1"
                                        readonly
                                    >

                                    <button
                                        type="button"
                                        class="qty-plus w-8 h-8 rounded border flex items-center justify-center text-gray-600"
                                    >
                                        +
                                    </button>
                                </div>

                                {{-- TOTAL --}}
                                <p class="mt-2 text-sm font-semibold text-gray-700">
                                    Total:
                                    <span class="text-teal-600 total-price">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                </p>

                                {{-- SUBMIT --}}
                                <button
                                    type="submit"
                                    class="mt-3 w-full bg-teal-600 hover:bg-teal-700 text-white py-2 rounded font-semibold"
                                >
                                    Tambah ke Keranjang
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</div>
@endsection

{{-- ================= SCRIPT ================= --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('.add-to-cart-form').forEach(form => {

        const price = parseInt(form.dataset.price);
        const stock = parseInt(form.dataset.stock);

        const minusBtn = form.querySelector('.qty-minus');
        const plusBtn  = form.querySelector('.qty-plus');
        const qtyInput = form.querySelector('.qty-input');
        const totalEl  = form.querySelector('.total-price');

        function updateTotal() {
            const qty = parseInt(qtyInput.value);
            totalEl.innerText = 'Rp ' + (price * qty).toLocaleString('id-ID');

            // Disable minus
            minusBtn.disabled = qty <= 1;
            minusBtn.classList.toggle('opacity-50', qty <= 1);

            // Disable plus jika stok habis
            plusBtn.disabled = qty >= stock;
            plusBtn.classList.toggle('opacity-50', qty >= stock);
        }

        minusBtn.addEventListener('click', () => {
            let qty = parseInt(qtyInput.value);
            if (qty > 1) {
                qtyInput.value = qty - 1;
                updateTotal();
            }
        });

        plusBtn.addEventListener('click', () => {
            let qty = parseInt(qtyInput.value);
            if (qty < stock) {
                qtyInput.value = qty + 1;
                updateTotal();
            }
        });

        // Init pertama kali
        updateTotal();
    });

});
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('.add-to-cart-form').forEach(form => {

        form.addEventListener('submit', async (e) => {
            e.preventDefault(); // ⛔ STOP reload halaman

            const url = form.getAttribute('action');
            const formData = new FormData(form);

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: 'Produk berhasil ditambahkan ke keranjang',
                        timer: 1500,
                        showConfirmButton: false
                    });

                    // OPTIONAL: update badge keranjang jika ada
                    const cartBadge = document.querySelector('.cart-badge');
                    if (cartBadge) {
                        cartBadge.innerText = data.total_items;
                        cartBadge.classList.remove('hidden');
                    }
                }

            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Terjadi kesalahan saat menambahkan produk'
                });
            }
        });

    });

});
</script>
@endpush
