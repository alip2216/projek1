@props([
    'title',
    'value',
    'icon' => null,
    'badge' => null,
    'trend' => null,
])

<div class="bg-slate-800 rounded-xl p-5 flex items-center justify-between">
    <div>
        <p class="text-sm text-slate-400">{{ $title }}</p>
        <h3 class="text-2xl font-semibold text-white">{{ $value }}</h3>

        @if($badge)
            <span class="inline-block mt-1 text-xs px-2 py-0.5 rounded-full bg-emerald-600/20 text-emerald-400">
                {{ $badge }}
            </span>
        @endif

        @if($trend)
            <p class="text-xs text-emerald-400 mt-1">▲ {{ $trend }}</p>
        @endif
    </div>

    @if($icon)
        <div class="w-10 h-10 flex items-center justify-center rounded-full bg-emerald-600/20 text-emerald-400">
            <i class="bi bi-{{ $icon }} text-xl"></i>
        </div>
    @endif
</div>
