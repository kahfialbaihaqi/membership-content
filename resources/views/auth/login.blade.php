<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Card -->
    <div class="bg-white rounded-2xl p-8">

        <!-- Header -->
        <div class="mb-8 text-center">
            <h1 class="text-2xl font-semibold text-gray-900">
                Welcome Back
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Login to continue to your dashboard
            </p>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email -->
            <div>
                <x-input-label for="email" :value="__('Email')" />

                <x-text-input
                    id="email"
                    class="block mt-1 w-full rounded-lg"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required autofocus />

                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" />

                <x-text-input
                    id="password"
                    class="block mt-1 w-full rounded-lg"
                    type="password"
                    name="password"
                    required />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Submit -->
            <div class="pt-2">
                <x-primary-button class="w-full justify-center py-3 text-sm font-medium">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>

            <!-- Divider -->
            <div class="relative py-2">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t"></div>
                </div>
                <div class="relative flex justify-center text-xs uppercase">
                    <span class="bg-white px-2 text-gray-400">
                        Or continue with
                    </span>
                </div>
            </div>

            <!-- Social -->
            <div class="grid grid-cols-2 gap-3">

                <a href="{{ route('auth.google.redirect') }}"
                    class="flex items-center justify-center gap-2 border rounded-lg py-2.5 hover:bg-gray-50 transition">
                    <img src="https://www.svgrepo.com/show/475656/google-color.svg" width="20">
                    <span class="text-sm font-medium">Google</span>
                </a>

                <a href="{{ route('auth.facebook.redirect') }}"
                    class="flex items-center justify-center gap-2 border rounded-lg py-2.5 hover:bg-gray-50 transition">
                    <img src="https://www.svgrepo.com/show/475647/facebook-color.svg" width="20">
                    <span class="text-sm font-medium">Facebook</span>
                </a>

            </div>

            <!-- Register -->
            @if (Route::has('register'))
            <p class="text-center text-sm text-gray-500 pt-4">
                Don’t have an account?
                <a href="{{ route('register') }}"
                    class="font-medium text-gray-900 hover:underline">
                    Register
                </a>
            </p>
            @endif

        </form>
    </div>
</x-guest-layout>