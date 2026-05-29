@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[#8D5B3E] text-start text-base font-medium text-[#8D5B3E] bg-[#FDF8F3] focus:outline-none focus:text-[#8D5B3E] focus:bg-[#EADBC8] focus:border-[#8D5B3E] transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-[#A08E7D] hover:text-[#433422] hover:bg-[#EADBC8] hover:border-[#EADBC8] focus:outline-none focus:text-[#433422] focus:bg-[#EADBC8] focus:border-[#EADBC8] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
