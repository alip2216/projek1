<div>
    <h2 class="text-xl font-bold mb-4">Solusi Kesehatan Anda</h2>

    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">

        {{-- Kalkulator BMI --}}
        <a href="{{ route('bmi.form') }}"
           class="group block bg-white border border-gray-200 rounded-xl p-4
                  transition-all duration-300 ease-in-out
                  hover:bg-emerald-50 hover:border-emerald-400 hover:shadow-md
                  focus:bg-emerald-50 focus:border-emerald-400">
            <p class="font-semibold text-gray-800 group-hover:text-emerald-700 transition-colors duration-300">
                Kalkulator BMI
            </p>
            <p class="text-sm text-gray-600 group-hover:text-emerald-600 transition-colors duration-300">
                Hitung BMI & kategori
            </p>
        </a>

        {{-- Add Activity --}}
        <a href="{{ route('activity.create') }}"
           class="group block bg-white border border-gray-200 rounded-xl p-4
                  transition-all duration-300 ease-in-out
                  hover:bg-emerald-50 hover:border-emerald-400 hover:shadow-md
                  focus:bg-emerald-50 focus:border-emerald-400">
            <p class="font-semibold text-gray-800 group-hover:text-emerald-700 transition-colors duration-300">
                Add Activity
            </p>
            <p class="text-sm text-gray-600 group-hover:text-emerald-600 transition-colors duration-300">
                Catat aktivitas fisik
            </p>
        </a>

        {{-- Plan Your Meals --}}
        <a href="{{ route('food.form') }}"
           class="group block bg-white border border-gray-200 rounded-xl p-4
                  transition-all duration-300 ease-in-out
                  hover:bg-emerald-50 hover:border-emerald-400 hover:shadow-md
                  focus:bg-emerald-50 focus:border-emerald-400">
            <p class="font-semibold text-gray-800 group-hover:text-emerald-700 transition-colors duration-300">
                Plan Your Meals
            </p>
            <p class="text-sm text-gray-600 group-hover:text-emerald-600 transition-colors duration-300">
                Atur pola makan
            </p>
        </a>

        {{-- Produk Kesehatan --}}
        <a href="{{ route('products.index') }}"
           class="group block bg-white border border-gray-200 rounded-xl p-4
                  transition-all duration-300 ease-in-out
                  hover:bg-emerald-50 hover:border-emerald-400 hover:shadow-md
                  focus:bg-emerald-50 focus:border-emerald-400">
            <p class="font-semibold text-gray-800 group-hover:text-emerald-700 transition-colors duration-300">
                Produk Kesehatan
            </p>
            <p class="text-sm text-gray-600 group-hover:text-emerald-600 transition-colors duration-300">
                Lihat produk
            </p>
        </a>

        {{-- Artikel & Edukasi --}}
        <a href="{{ route('articles.index') }}"
           class="group block bg-white border border-gray-200 rounded-xl p-4
                  transition-all duration-300 ease-in-out
                  hover:bg-emerald-50 hover:border-emerald-400 hover:shadow-md
                  focus:bg-emerald-50 focus:border-emerald-400">
            <p class="font-semibold text-gray-800 group-hover:text-emerald-700 transition-colors duration-300">
                Artikel & Edukasi
            </p>
            <p class="text-sm text-gray-600 group-hover:text-emerald-600 transition-colors duration-300">
                Baca tips kesehatan
            </p>
        </a>

    </div>
</div>
