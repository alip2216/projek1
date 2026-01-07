@props([
    'name',
    'email'
])

<div class="flex items-center gap-3 py-2">
    <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center font-semibold">
        {{ strtoupper(substr($name,0,1)) }}
    </div>

    <div class="flex-1">
        <p class="text-sm font-medium text-slate-900 dark:text-white">
            {{ $name }}
        </p>
        <p class="text-xs text-slate-500">
            {{ $email }}
        </p>
    </div>
</div>
