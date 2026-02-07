<x-guest-layout>

            <!-- Card -->
            <div class="bg-white rounded-2xl p-8">

                <!-- Header -->
                <div class="mb-8 text-center">
                    <h1 class="text-2xl font-semibold text-gray-900">
                        Create Your Account
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">
                        Start using the platform in seconds
                    </p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <!-- Name -->
                    <div>
                        <x-input-label for="name" :value="__('Full Name')" />

                        <x-text-input
                            id="name"
                            class="block mt-1 w-full rounded-lg"
                            type="text"
                            name="name"
                            :value="old('name')"
                            required autofocus
                        />

                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <!-- Email -->
                    <div>
                        <x-input-label for="email" :value="__('Email Address')" />

                        <x-text-input
                            id="email"
                            class="block mt-1 w-full rounded-lg"
                            type="email"
                            name="email"
                            :value="old('email')"
                            required
                        />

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
                            required
                        />

                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

                        <x-text-input
                            id="password_confirmation"
                            class="block mt-1 w-full rounded-lg"
                            type="password"
                            name="password_confirmation"
                            required
                        />

                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                    </div>

                    <!-- Submit -->
                    <div class="pt-2">
                        <x-primary-button class="w-full justify-center py-3 text-sm font-medium">
                            {{ __('Create Account') }}
                        </x-primary-button>
                    </div>

                    <!-- Login Link -->
                    <p class="text-center text-sm text-gray-500 pt-4">
                        Already have an account?
                        <a href="{{ route('login') }}"
                           class="font-medium text-gray-900 hover:underline">
                            Log in
                        </a>
                    </p>

                </form>
            </div>

</x-guest-layout>
