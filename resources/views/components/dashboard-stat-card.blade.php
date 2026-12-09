@props([
    'title',
    'value',
    'icon',
    'color' => 'blue',
    'href' => null,
    'formatValue' => null,
])

<?php
$colorClasses = match ($color) {
    'blue' => 'bg-blue-50 dark:bg-blue-900/30 border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-300',
    'green' => 'bg-green-50 dark:bg-green-900/30 border-green-200 dark:border-green-800 text-green-700 dark:text-green-300',
    'purple' => 'bg-purple-50 dark:bg-purple-900/30 border-purple-200 dark:border-purple-800 text-purple-700 dark:text-purple-300',
    'orange' => 'bg-orange-50 dark:bg-orange-900/30 border-orange-200 dark:border-orange-800 text-orange-700 dark:text-orange-300',
    'red' => 'bg-red-50 dark:bg-red-900/30 border-red-200 dark:border-red-800 text-red-700 dark:text-red-300',
    default => 'bg-blue-50 dark:bg-blue-900/30 border-blue-200 dark:border-blue-800 text-blue-700 dark:text-blue-300',
};

$iconColorClasses = match ($color) {
    'blue' => 'text-blue-600 dark:text-blue-400 bg-blue-100 dark:bg-blue-800',
    'green' => 'text-green-600 dark:text-green-400 bg-green-100 dark:bg-green-800',
    'purple' => 'text-purple-600 dark:text-purple-400 bg-purple-100 dark:bg-purple-800',
    'orange' => 'text-orange-600 dark:text-orange-400 bg-orange-100 dark:bg-orange-800',
    'red' => 'text-red-600 dark:text-red-400 bg-red-100 dark:bg-red-800',
    default => 'text-blue-600 dark:text-blue-400 bg-blue-100 dark:bg-blue-800',
};

$displayValue = $formatValue ? $formatValue($value) : $value;
?>

<div class="rounded-xl border {{ $colorClasses }} p-5 transition-all hover:shadow-lg">
    <div class="flex items-start justify-between">
        <div class="flex-1">
            <p class="text-sm font-medium {{ $colorClasses }}">{{ $title }}</p>
            <p class="mt-2 text-3xl font-bold text-blue-900 dark:text-blue-100">{{ $displayValue }}</p>
        </div>
        <div class="flex-shrink-0 ml-4">
            <div class="rounded-lg p-3 {{ $iconColorClasses }}">
                <flux:icon name="{{ $icon }}" class="h-6 w-6" />
            </div>
        </div>
    </div>

    @if ($href)
        <a href="{{ $href }}" class="mt-4 inline-flex items-center text-sm font-medium {{ $colorClasses }} hover:underline focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-blue-950">
            {{ __('View details') }}
            <flux:icon name="arrow-right" class="ml-1 h-4 w-4" />
        </a>
    @endif
</div>