<div class="group relative overflow-hidden rounded-xl bg-surface-container-low p-unit-lg shadow-sm transition-shadow hover:shadow-md">

    <div class="absolute -right-4 -top-4 h-24 w-24 rounded-full bg-{{ $color }}/5 transition-transform group-hover:scale-150"></div>

    <div class="relative z-10 flex items-center justify-between">
        <span class="text-xs font-medium uppercase tracking-widest text-on-surface-variant">
            {{ $title }}
        </span>

        <span class="material-symbols-outlined text-{{ $color }}">
            {{ $icon }}
        </span>
    </div>

    <div class="relative z-10 mt-2 text-5xl font-bold text-on-surface">
        {{ $value }}
    </div>

</div>