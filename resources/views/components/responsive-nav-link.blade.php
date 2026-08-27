@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center gap-3 w-full px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all bg-amber-400/15 text-amber-500 dark:text-amber-400'
            : 'flex items-center gap-3 w-full px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/[0.04] hover:text-gray-900 dark:hover:text-white';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
