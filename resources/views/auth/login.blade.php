<x-guest-layout>
    <div class="mb-8 text-center">
        <div class="text-4xl mb-2"><i class="fas fa-stethoscope text-[#8D5B3E] hover:scale-110 transition-transform duration-300"></i></div>
        
        <h1 class="text-2xl font-extrabold text-[#5C3D2E] tracking-tight uppercase">
            Sistem Rekam Medis
        </h1>
        <p class="text-md font-medium text-[#8D5B3E] opacity-80 uppercase">
            PMB Bidan Iis Hanipah
        </p>
        
        <div class="mt-4 h-1 w-16 bg-[#8D5B3E] mx-auto rounded-full"></div>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <x-input-label for="email" value="Email Administrator" />
            <x-text-input id="email" class="block mt-1 w-full border-gray-300 focus:border-[#8D5B3E] focus:ring-[#8D5B3E] rounded-md shadow-sm" 
                type="email" name="email" :value="old('email')" 
                required autofocus autocomplete="username" 
                placeholder="Masukkan email..." />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                type="password"
                name="password"
                required autocomplete="current-password" 
                placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#8D5B3E] shadow-sm focus:ring-[#8D5B3E]" name="remember">
                <span class="ms-2 text-sm text-gray-600">Ingat Saya</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-6">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-[#5C3D2E] rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#8D5B3E]" href="{{ route('password.request') }}">
                    Lupa Kata Sandi?
                </a>
            @endif

            <x-primary-button class="ms-3 bg-[#8D5B3E] hover:bg-[#5C3D2E] active:scale-95 transition-all duration-200 ease-in-out py-2 px-6 shadow-md hover:shadow-lg">
                Masuk
            </x-primary-button>
        </div>
    </form>

</x-guest-layout>