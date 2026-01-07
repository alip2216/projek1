@props([
    'name',
    'message'
])

<div class="flex items-start gap-3 p-3 rounded-lg bg-slate-100 dark:bg-slate-700 mb-2">
    <div class="w-8 h-8 rounded-full bg-red-100 text-red-600 flex items-center justify-center">
        !
    </div>
    <div>
        <p class="text-sm font-medium text-slate-900 dark:text-white">
            {{ $name }}
        </p>
        <p class="text-xs text-slate-600 dark:text-slate-300">
            {{ $message }}
        </p>
    </div>
</div>
