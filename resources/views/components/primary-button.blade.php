<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-[#433422] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-[#8D5B3E] focus:bg-[#8D5B3E] active:bg-[#433422] focus:outline-none focus:ring-2 focus:ring-[#8D5B3E] focus:ring-offset-2 transition duration-150 ease-in-out']) }}>
    {{ $slot }}
</button>
