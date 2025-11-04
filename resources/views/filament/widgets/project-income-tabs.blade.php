@props([
    'active' => null,
    'counts' => [],
    'tabs' => [],
    'setAction' => 'setTypeTab',
    'totals' => [],
])

@php
    $formatCurrency = static fn ($value): string => 'Rp ' . number_format((float) $value, 0, ',', '.');
@endphp

<div class="fi-page-sub-navigation flex flex-wrap items-center justify-between gap-3">
    <x-filament::tabs class="fi-page-sub-navigation-tabs">
        @foreach ($tabs as $key => $label)
            <x-filament::tabs.item
                :active="$active === $key"
                wire:click="{{ $setAction }}('{{ $key }}')"
                :badge="$counts[$key] ?? null"
            >
                {{ $label }}
            </x-filament::tabs.item>
        @endforeach
    </x-filament::tabs>

    <div class="fi-flex fi-gap-3 fi-flex-col sm:fi-flex-row">
        <div class="fi-flex-1 fi-rounded-xl fi-border fi-border-primary-200 fi-bg-primary-50 fi-p-3 dark:fi-border-primary-500/40 dark:fi-bg-primary-500/10">
            <p class="fi-text-sm text-primary-600 dark:text-primary-300">Total Keseluruhan</p>
            <p class="fi-text-lg fi-font-semibold text-primary-700 dark:text-primary-200">
                {{ $formatCurrency($totals['total'] ?? 0) }}
            </p>
        </div>
    </div>
</div>
