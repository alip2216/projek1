<div class="space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold">Artikel & Edukasi</h2>
            <p class="text-sm text-gray-500">Baca tips kesehatan, nutrisi, dan aktivitas.</p>
        </div>

        <a href="{{ route('articles.index') }}" class="text-sm text-blue-600 hover:underline">
            Lihat semua
        </a>
    </div>

    @if(($banners ?? collect())->isEmpty())
        <p class="text-gray-500">Belum ada artikel.</p>
    @else
        <div class="rounded-2xl border bg-white shadow-sm overflow-hidden">
            <div class="swiper myDashboardFeaturedSwiper">
                <div class="swiper-wrapper">
                    @foreach($banners as $banner)
                        <div class="swiper-slide">
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 p-6 lg:p-8">
                                {{-- Text --}}
                                <div class="lg:col-span-2">
                                    <div class="text-xs font-semibold tracking-wide text-emerald-700 uppercase">
                                        Featured
                                    </div>

                                    <h3 class="text-2xl lg:text-3xl font-bold text-slate-900 mt-2 line-clamp-2">
                                        {{ $banner->title }}
                                    </h3>

                                    <p class="text-slate-600 mt-3 line-clamp-3">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($banner->content), 160) }}
                                    </p>

                                    <a href="{{ route('articles.show', $banner->slug) }}"
                                       class="inline-flex items-center mt-5 px-5 py-2.5 rounded-xl bg-emerald-600 text-white font-medium hover:bg-emerald-500">
                                        Baca sekarang
                                    </a>
                                </div>

                                {{-- Image --}}
                                <div class="rounded-2xl border bg-white shadow-sm overflow-hidden">
                                    @if($banner->thumbnail)
                                        <img src="{{ asset('storage/'.$banner->thumbnail) }}"
                                             alt="{{ $banner->title }}"
                                             class="w-full h-[220px] lg:h-full object-cover">
                                    @else
                                        <div class="w-full h-[220px] lg:h-full bg-slate-100 flex items-center justify-center text-slate-400">
                                            Tidak ada gambar
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Dots --}}
                <div class="swiper-pagination px-6 pb-6"></div>
            </div>
        </div>

        @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                // hindari init dobel
                if (window.__dashFeaturedSwiper) return;

                window.__dashFeaturedSwiper = new Swiper('.myDashboardFeaturedSwiper', {
                    loop: true,
                    spaceBetween: 16,
                    speed: 700,
                    autoplay: {
                        delay: 3200,
                        disableOnInteraction: false,
                        pauseOnMouseEnter: true,
                    },
                    pagination: {
                        el: '.myDashboardFeaturedSwiper .swiper-pagination',
                        clickable: true
                    }
                });
            });
        </script>
        @endpush
    @endif
</div>
