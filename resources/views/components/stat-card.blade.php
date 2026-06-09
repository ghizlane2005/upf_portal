@props(['label', 'value', 'icon' => 'activity', 'color' => 'indigo'])

<div {{ $attributes->merge(['class' => 'glass-card p-5']) }}>
    <div class="flex items-start justify-between">
        <div>
            <p class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ $label }}</p>
            <p class="mt-2 text-3xl font-bold text-slate-900 dark:text-white">{{ $value }}</p>
            @if(isset($hint))
                <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
            @endif
        </div>
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-500/10 text-indigo-600 dark:text-indigo-400">
            <i data-lucide="{{ $icon }}" class="h-5 w-5"></i>
        </div>
    </div>
    {{ $slot }}
</div>
