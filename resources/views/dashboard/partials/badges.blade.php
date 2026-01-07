<div class="bg-white rounded-2xl shadow p-6 w-full h-full">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold">Badges Kamu</h2>
        <a href="{{ route('badges.index') }}" class="text-sm text-teal-600 hover:underline">
            Lihat semua
        </a>
    </div>

    @if(isset($badges) && $badges->count())
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @foreach($badges as $badge)
                <div class="border rounded-xl p-3 flex gap-3 items-center w-full">
                    <img
                        src="{{ asset('storage/' . $badge->icon) }}"
                        alt="{{ $badge->title }}"
                        class="w-12 h-12 rounded-lg object-cover shrink-0"
                    >
                    <div class="min-w-0 flex-1">
                        <div class="font-semibold truncate">{{ $badge->title }}</div>
                        <div class="text-xs text-gray-500 line-clamp-2">{{ $badge->description }}</div>
                        @if($badge->pivot?->earned_at)
                            <div class="text-[11px] text-gray-400 mt-1">
                                {{ \Carbon\Carbon::parse($badge->pivot->earned_at)->format('d M Y') }}
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-sm text-gray-500">
            Kamu belum punya badge. Tetap semangat ya! 💪
        </div>
    @endif
</div>
