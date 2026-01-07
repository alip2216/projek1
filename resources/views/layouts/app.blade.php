<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Afsan Ideal') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/images/favicon.png"/>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- App Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- jQuery (optional) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
</head>

<body class="font-sans antialiased bg-gray-100 text-gray-800">
<div class="min-h-screen">
    @include('layouts.navigation')

    <!-- Page Content -->
    <main class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>
</div>

<!-- Feather Icons -->
<script src="https://unpkg.com/feather-icons"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        feather.replace();
    });
</script>

<!-- SweetAlert (include sekali saja) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: @json(session('success')),
        confirmButtonColor: '#14b8a6'
    });
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: @json(session('error')),
        confirmButtonColor: '#ef4444'
    });
</script>
@endif

<script>
/* =============================
   UTILITIES
============================= */
function rupiah(n) {
    return 'Rp ' + n.toLocaleString('id-ID');
}

function togglePassword(inputId, el) {
    const input = document.getElementById(inputId);
    const icon = el.querySelector('svg');
    if (!input || !icon) return;

    input.type = input.type === 'password' ? 'text' : 'password';
    icon.setAttribute('data-feather', input.type === 'password' ? 'eye' : 'eye-off');
    feather.replace();
}

/* =============================
   CART (SweetAlert Version)
============================= */
function addToCart(e, productId) {
    e.preventDefault();

    const qtyEl = document.getElementById('qty-' + productId);
    const qty = qtyEl ? qtyEl.value : 1;

    const token = document.querySelector('meta[name="csrf-token"]').content;

    fetch(`/cart/add/${productId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ qty })
    })
    .then(res => res.json())
    .then(data => {
        Swal.fire({
            icon: 'success',
            title: 'Ditambahkan',
            text: 'Produk berhasil ditambahkan ke keranjang',
            confirmButtonColor: '#14b8a6'
        });

        const badge = document.getElementById('cart-badge');
        if (badge && data.total_items !== undefined) {
            badge.innerText = data.total_items;
        }
    });
}
</script>

<!-- Swiper JS (benar) -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

@stack('scripts')
</body>
</html>
