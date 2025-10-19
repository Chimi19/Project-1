<x-guest-layout>
    <div class="w-full max-w-sm mx-auto mt-20 space-y-6">
        <div class="text-center">
            <h1 class="text-2xl font-semibold text-gray-900">Welcome Back</h1>
            <p class="text-sm text-gray-500">Please sign in to continue</p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 text-sm text-green-600" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" class="text-sm text-gray-700" />
                <x-text-input id="email" class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm focus:ring-1 focus:ring-black focus:border-black" 
                              type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-red-500" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" class="text-sm text-gray-700" />
                <x-text-input id="password" class="block w-full mt-1 text-sm border-gray-300 rounded-md shadow-sm focus:ring-1 focus:ring-black focus:border-black" 
                              type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-red-500" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between">
                <label for="remember_me" class="flex items-center text-sm text-gray-600">
                    <input id="remember_me" type="checkbox" class="mr-2 rounded border-gray-300 shadow-sm" name="remember">
                    {{ __('Remember me') }}
                </label>

                @if (Route::has('password.request'))
                    <a class="text-sm text-gray-500 hover:text-gray-900 underline" href="{{ route('password.request') }}">
                        {{ __('Forgot?') }}
                    </a>
                @endif
            </div>

            <!-- Submit -->
            <div>
                <x-primary-button class="w-full justify-center bg-black hover:bg-gray-900 text-white">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>

        <p class="text-center text-sm text-gray-500">
            Don't have an account?
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="underline hover:text-black">Register</a>
            @endif
        </p>
    </div>
</x-guest-layout>
