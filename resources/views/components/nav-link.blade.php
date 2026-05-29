@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#8D5B3E] text-sm font-medium leading-5 text-[#433422] focus:outline-none focus:border-[#8D5B3E] transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text[#A08E7D] hover:text-[#433422] hover:border-[#EADBC8] focus:outline-none focus:text-[#433422] focus:border-[#EADBC8] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
