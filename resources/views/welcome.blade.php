@extends('layouts.utama')

@section('content')

{{-- HERO SECTION --}}
<section class="bg-gradient-to-r from-[#AEE8BB] to-[#c6f5d3] py-28 fade-in-up">
    <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-10 px-6">

        <div class="flex flex-col justify-center">
            <h2 class="text-5xl font-extrabold text-[#2E7D4F] mb-4 leading-tight">
                Hidup Idealmu Dimulai<br>Disini
            </h2>
            <p class="text-lg text-gray-700 mb-6">
                AFSAN Ideal membantu perjalanan sehatmu dengan fitur analisa berat badan,
                rekomendasi nutrisi, dan pelacakan kesehatan harian.
            </p>
            <a href="/register"
                class="bg-[#2E7D4F] text-white px-8 py-4 rounded-full text-lg font-bold w-48 text-center hover:bg-[#256C42] shadow-lg hover:shadow-xl transition">
                Mulai Sekarang
            </a>
        </div>

        <div class="fade-in-up">
            <img src="/images/hero.png" class="w-full drop-shadow-xl" alt="Hero Image">
        </div>
    </div>
</section>

{{-- FITUR SECTION --}}
<section id="features" class="py-28 bg-white text-center fade-in-up">
    <h2 class="text-4xl font-extrabold text-[#2E7D4F] mb-14">Fitur AFSAN Ideal</h2>

    <div class="max-w-7xl mx-auto grid md:grid-cols-3 gap-10 px-6">

        <div class="p-8 bg-[#AEE8BB] rounded-2xl shadow-md hover:shadow-xl hover:scale-105 transition">
            <h3 class="text-2xl font-bold text-[#2E7D4F] mb-2">Analisa BMI</h3>
            <p class="text-gray-700">Ketahui kondisi tubuhmu berdasarkan berat dan tinggi.</p>
        </div>

        <div class="p-8 bg-[#AEE8BB] rounded-2xl shadow-md hover:shadow-xl hover:scale-105 transition">
            <h3 class="text-2xl font-bold text-[#2E7D4F] mb-2">Rekomendasi Nutrisi</h3>
            <p class="text-gray-700">Sistem memberikan saran makanan sehat sesuai kebutuhanmu.</p>
        </div>

        <div class="p-8 bg-[#AEE8BB] rounded-2xl shadow-md hover:shadow-xl hover:scale-105 transition">
            <h3 class="text-2xl font-bold text-[#2E7D4F] mb-2">Pelacakan Aktivitas</h3>
            <p class="text-gray-700">Catat olahraga harianmu dengan mudah.</p>
        </div>
    </div>
</section>

{{-- KONTAK SECTION --}}
<section id="kontak" class="py-28 bg-[#F4FFF8] fade-in-up">
    <div class="max-w-6xl mx-auto px-6">

        <h2 class="text-4xl font-extrabold text-center text-[#2E7D4F] mb-14">Kontak Kami</h2>

        <div class="grid md:grid-cols-2 gap-10">

            <div class="p-8 bg-white rounded-2xl shadow-md space-y-6">
                {{-- EMAIL --}}
                <div class="flex items-start gap-4">
                    <div class="bg-[#E3F9ED] p-3 rounded-full shadow-sm">
                        {{-- ICON EMAIL --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-[#2E7D4F]" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 5h18M3 5l9 6 9-6M3 5v14h18V5" />
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-[#2E7D4F] mb-1">Email</h3>
                        <p class="text-gray-700">support@afsanideal.com</p>
                    </div>
                </div>


                {{-- CALL --}}
                <div class="flex items-start gap-4">
                    <div class="bg-[#E3F9ED] p-3 rounded-full shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-[#2E7D4F]" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 5a2 2 0 012-2h1.28a2 2 0 011.94 1.47l.52 1.95a2 2 0 01-.45 1.86l-.7.7c1.14 2.43 3.07 4.36 5.5 5.5l.7-.7a2 2 0 011.86-.45l1.95.52A2 2 0 0119 17.72V19a2 2 0 01-2 2h-1C9.27 21 3 14.73 3 7V5z" />
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-[#2E7D4F] mb-1">Telepon</h3>
                        <p class="text-gray-700">(+62) 881011515321</p>
                    </div>
                </div>

            </div>


            <div class="p-8 bg-gradient-to-br from-[#ffffff] via-[#F0FFF5] to-[#DFFFEA] rounded-2xl shadow-xl">
                        <h3 class="text-xl font-extrabold text-[#2E7D4F] mb-6">Hubungi Kami</h3>

                <form class="space-y-5">

                    {{-- Input Nama --}}
                    <div class="relative">
                        <input id="nama" type="text"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-[#2E7D4F] focus:border-transparent transition peer"
                            placeholder=" " />
                        <label for="nama"
                            class="absolute left-4 top-3 text-gray-500 transition-all duration-200 peer-placeholder-shown:top-3 peer-placeholder-shown:text-base peer-placeholder-shown:opacity-70 peer-focus:-top-3 peer-focus:text-xs peer-focus:text-[#2E7D4F] bg-white px-1">
                            Nama
                        </label>
                    </div>

                    {{-- Input Email --}}
                    <div class="relative">
                        <input id="email" type="email"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-[#2E7D4F] focus:border-transparent transition peer"
                            placeholder=" " />
                        <label for="email"
                            class="absolute left-4 top-3 text-gray-500 transition-all duration-200 peer-placeholder-shown:top-3 peer-placeholder-shown:text-base peer-placeholder-shown:opacity-70 peer-focus:-top-3 peer-focus:text-xs peer-focus:text-[#2E7D4F] bg-white px-1">
                            Email
                        </label>
                    </div>

                    {{-- Input Pesan --}}
                    <div class="relative">
                        <textarea id="pesan" rows="4"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-[#2E7D4F] focus:border-transparent transition peer"
                            placeholder=" "></textarea>
                        <label for="pesan"
                            class="absolute left-4 top-3 text-gray-500 transition-all duration-200 peer-placeholder-shown:top-3 peer-placeholder-shown:text-base peer-placeholder-shown:opacity-70 peer-focus:-top-3 peer-focus:text-xs peer-focus:text-[#2E7D4F] bg-white px-1">
                            Pesan
                        </label>
                    </div>

                    {{-- Tombol --}}
                    <button
                        class="w-full py-3 bg-gradient-to-r from-[#2E7D4F] to-[#1C5A37] text-white font-bold rounded-lg shadow-lg hover:shadow-xl hover:scale-[1.02] transition">
                        Kirim Pesan
                    </button>

                </form>
            </div>


        </div>
    </div>
</section>

@endsection
