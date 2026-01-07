@php
    $cartCount = session('cart') ? count(session('cart')) : 0;
    $orderCount = auth()->user()->orders()->count();
@endphp

<nav x-data="{ mobileOpen: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center h-16">

            {{-- LEFT --}}
            <div class="flex items-center">
                {{-- LOGO --}}
                <a href="{{ auth()->user()->role === 'admin'
                        ? route('admin.dashboard')
                        : route('dashboard') }}"
                   class="flex items-center">
                    <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                </a>

                {{-- DESKTOP MENU --}}
                <div class="hidden sm:flex sm:items-center sm:ms-10 space-x-6">

                    {{-- DASHBOARD --}}
                    <x-nav-link
                        :href="auth()->user()->role === 'admin'
                                ? route('admin.dashboard')
                                : route('dashboard')"
                        :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    @if(auth()->user()->role !== 'admin')

                        <x-nav-link :href="route('bmi.form')" :active="request()->routeIs('bmi.*')">
                            Kalkulator BMI
                        </x-nav-link>

                        <x-nav-link :href="route('activity.create')" :active="request()->routeIs('activity.*')">
                            Activity
                        </x-nav-link>

                        <x-nav-link :href="route('food.form')" :active="request()->routeIs('food.*')">
                            Plan Your Meals
                        </x-nav-link>

                        {{-- ✅ ARTIKEL (MENU BARU) --}}
                        <x-nav-link :href="route('articles.index')" :active="request()->routeIs('articles.*')">
                            Artikel
                        </x-nav-link>

                        {{-- PRODUK KESEHATAN (DROPDOWN) --}}
                        <div x-data="{ open: false }" class="relative">
                            <button
                                @click="open = !open"
                                @click.outside="open = false"
                                class="inline-flex items-center text-sm font-medium focus:outline-none
                                {{ request()->routeIs('products.*') || request()->routeIs('cart.*') || request()->routeIs('orders.*')
                                    ? 'text-emerald-600'
                                    : 'text-gray-500 hover:text-gray-700' }}">

                                Produk Kesehatan
                                <i data-feather="chevron-down" class="ml-1 w-4 h-4"></i>
                            </button>

                            <div
                                x-show="open"
                                x-transition
                                class="absolute z-50 mt-2 w-72 rounded-xl shadow-lg bg-white border border-gray-100">

                                <div class="py-2">

                                    {{-- SEMUA PRODUK --}}
                                    <a href="{{ route('products.index') }}"
                                       class="flex items-center gap-3 px-4 py-2 text-sm
                                       {{ request()->routeIs('products.index') && !request('category')
                                            ? 'bg-emerald-50 text-emerald-600 font-semibold'
                                            : 'text-gray-700 hover:bg-gray-100' }}">

                                        <i data-feather="grid" class="w-4 h-4"></i>
                                        Semua Produk
                                    </a>

                                    <div class="border-t my-2"></div>

                                    {{-- KERANJANG --}}
                                    <a href="{{ route('cart.index') }}"
                                       class="flex items-center justify-between px-4 py-2 text-sm hover:bg-gray-100">
                                        <div class="flex items-center gap-3">
                                            <i data-feather="shopping-cart" class="w-4 h-4"></i>
                                            Keranjang
                                        </div>

                                        @if($cartCount > 0)
                                            <span class="bg-yellow-400 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                                                {{ $cartCount }}
                                            </span>
                                        @endif
                                    </a>

                                    {{-- RIWAYAT PESANAN --}}
                                    <a href="{{ route('orders.index') }}"
                                       class="flex items-center justify-between px-4 py-2 text-sm hover:bg-gray-100
                                       {{ request()->routeIs('orders.*') ? 'bg-emerald-50 text-emerald-600 font-semibold' : '' }}">
                                        <div class="flex items-center gap-3">
                                            <i data-feather="clock" class="w-4 h-4"></i>
                                            Riwayat Pesanan
                                        </div>

                                        @if($orderCount > 0)
                                            <span class="bg-yellow-400 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                                                {{ $orderCount }}
                                            </span>
                                        @endif
                                    </a>

                                </div>
                            </div>
                        </div>

                    @endif
                </div>
            </div>

            {{-- RIGHT PROFILE --}}
            <div class="hidden sm:flex sm:items-center ml-auto">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 text-sm rounded-md text-gray-500 hover:text-gray-700">
                            {{ Auth::user()->name }}
                            <i data-feather="chevron-down" class="ml-2 w-4 h-4"></i>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Logout
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            {{-- HAMBURGER --}}
            <div class="flex items-center sm:hidden ml-auto">
                <button @click="mobileOpen = !mobileOpen">
                    <i data-feather="menu" class="w-6 h-6"></i>
                </button>
            </div>
        </div>
    </div>
</nav>
