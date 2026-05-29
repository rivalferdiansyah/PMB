@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'border-gray-300 focus:border-[#8D5B3E] focus:ring-[#8D5B3E] rounded-md shadow-sm']) !!}>
