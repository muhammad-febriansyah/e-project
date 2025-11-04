@php
    $formatCurrency = static fn ($value): string => 'Rp ' . number_format((float) $value, 0, ',', '.');
@endphp

<div class="fi-flex fi-gap-3 fi-flex-col sm:fi-flex-row">
    <div class="fi-flex-1 fi-rounded-xl fi-border fi-border-gray-200 fi-bg-white fi-p-3 dark:fi-border-gray-700 dark:fi-bg-gray-900">
        <p class="fi-text-sm text-gray-500 dark:text-gray-400">Total Progress</p>
        <p class="fi-text-lg fi-font-semibold text-gray-900 dark:text-gray-100">{{ $formatCurrency($totals['progress'] ?? 0) }}</p>
    </div>
    <div class="fi-flex-1 fi-rounded-xl fi-border fi-border-gray-200 fi-bg-white fi-p-3 dark:fi-border-gray-700 dark:fi-bg-gray-900">
        <p class="fi-text-sm text-gray-500 dark:text-gray-400">Total Pencairan Project</p>
        <p class="fi-text-lg fi-font-semibold text-gray-900 dark:text-gray-100">{{ $formatCurrency($totals['pencairan'] ?? 0) }}</p>
    </div>
    <div class="fi-flex-1 fi-rounded-xl fi-border fi-border-primary-200 fi-bg-primary-50 fi-p-3 dark:fi-border-primary-500/40 dark:fi-bg-primary-500/10">
        <p class="fi-text-sm text-primary-600 dark:text-primary-300">Total Keseluruhan</p>
        <p class="fi-text-lg fi-font-semibold text-primary-700 dark:text-primary-200">{{ $formatCurrency($totals['total'] ?? 0) }}</p>
    </div>
</div>
