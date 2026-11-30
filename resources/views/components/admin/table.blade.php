{{-- resources/views/components/admin/table.blade.php --}}

<div class="overflow-hidden rounded-xl bg-surface-container-lowest shadow-sm">

    @if (isset($header))
        <div class="flex items-center justify-between bg-surface-container-low p-unit-lg">
            {{ $header }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left">

            @if (isset($head))
                <thead class="bg-surface-container-low text-xs font-medium uppercase text-on-surface-variant">
                    {{ $head }}
                </thead>
            @endif

            <tbody class="text-sm text-on-surface">
                {{ $slot }}
            </tbody>

        </table>
    </div>

</div>