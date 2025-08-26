<x-guest-layout>
    <div
        class="w-full max-w-sm sm:max-w-md md:max-w-lg lg:max-w-xl xl:max-w-2xl bg-white/30 dark:bg-gray-900/30 backdrop-blur-md rounded-2xl shadow-2xl p-6 sm:p-8 md:p-10 space-y-6 sm:space-y-8 border border-white/20 mx-auto">

        <!-- Logo -->
        <div class="flex justify-center mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" fill="none"
                class="animate-spin-slow w-16 h-16 sm:w-20 sm:h-20 md:w-24 md:h-24">
                <circle cx="32" cy="32" r="30" stroke="#4F46E5" stroke-width="4" />
                <path d="M20 44 L28 20 L36 44 Z" fill="#6366F1" />
                <rect x="30" y="20" width="4" height="24" fill="#4F46E5" />
                <circle cx="32" cy="48" r="4" fill="#4F46E5" />
            </svg>
        </div>

        <!-- Judul -->
        <h2 class="text-center text-2xl sm:text-3xl md:text-4xl font-extrabold text-white drop-shadow-lg leading-snug">
            Daftar ke Sistem <span class="text-indigo-300">VIKOR</span>
        </h2>

        <!-- Form -->
        <form method="POST" action="{{ route('register') }}" class="space-y-4 sm:space-y-6">
            @csrf

            <!-- Name -->
            <div>
                <x-input-label for="name" :value="__('Name')" class="text-white" />
                <x-text-input id="name"
                    class="mt-1 block w-full bg-white/80 dark:bg-gray-800/80 rounded-md shadow-inner border-none focus:ring-2 focus:ring-indigo-400 text-sm sm:text-base"
                    type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2 text-red-300 text-sm" />
            </div>

            <!-- Email -->
            <div>
                <x-input-label for="email" :value="__('Email')" class="text-white" />
                <x-text-input id="email"
                    class="mt-1 block w-full bg-white/80 dark:bg-gray-800/80 rounded-md shadow-inner border-none focus:ring-2 focus:ring-indigo-400 text-sm sm:text-base"
                    type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-300 text-sm" />
            </div>

            <!-- Password -->
            <div>
                <x-input-label for="password" :value="__('Password')" class="text-white" />
                <x-text-input id="password"
                    class="mt-1 block w-full bg-white/80 dark:bg-gray-800/80 rounded-md shadow-inner border-none focus:ring-2 focus:ring-indigo-400 text-sm sm:text-base"
                    type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-300 text-sm" />
            </div>

            <!-- Confirm Password -->
            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-white" />
                <x-text-input id="password_confirmation"
                    class="mt-1 block w-full bg-white/80 dark:bg-gray-800/80 rounded-md shadow-inner border-none focus:ring-2 focus:ring-indigo-400 text-sm sm:text-base"
                    type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-300 text-sm" />
            </div>

            <!-- Links & Button -->
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                <a href="{{ route('login') }}"
                    class="font-semibold text-indigo-300 hover:text-indigo-100 transition text-sm text-center sm:text-left">
                    Sudah punya akun? Masuk
                </a>

                <x-primary-button
                    class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 transition text-sm sm:text-base">
                    {{ __('Register') }}
                </x-primary-button>
            </div>
        </form>
    </div>

    <style>
        @keyframes spin-slow {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .animate-spin-slow {
            animation: spin-slow 10s linear infinite;
        }
    </style>
</x-guest-layout>
