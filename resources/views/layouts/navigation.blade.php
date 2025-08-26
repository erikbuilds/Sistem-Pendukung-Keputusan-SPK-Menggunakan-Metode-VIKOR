<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-1">
                    <svg class="h-8 w-8 text-gray-800 dark:text-gray-200" viewBox="0 0 100 100" fill="currentColor">
                        <polygon points="50,10 90,80 10,80" class="fill-current" />
                    </svg>
                    <span class="text-lg font-bold text-gray-800 dark:text-gray-200">VIKOR</span>
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden sm:flex space-x-6 items-center ml-auto">
                <a href="{{ route('alternatif.index') }}" class="nav-link">Alternatif</a>
                <a href="{{ route('kriteria.index') }}" class="nav-link">Kriteria</a>
                <a href="{{ route('nilai-alternatif.index') }}" class="nav-link">Nilai Alternatif</a>
                <a href="{{ route('vikor.index') }}" class="nav-link">Hasil VIKOR</a>

                <!-- User Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="user-btn">
                            <div>{{ Auth::user()->name }}</div>
                            <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.3 7.3a1 1 0 011.4 0L10 10.6l3.3-3.3a1 1 0 111.4 1.4l-4 4a1 1 0 01-1.4 0l-4-4a1 1 0 010-1.4z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">Log
                                Out</x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Hamburger -->
            <div class="flex sm:hidden items-center">
                <button @click="open = !open"
                    class="p-2 rounded-md text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg x-show="!open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="open" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" class="sm:hidden bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
        <div class="space-y-2 p-4">
            <a href="{{ route('alternatif.index') }}" class="block nav-link">Alternatif</a>
            <a href="{{ route('kriteria.index') }}" class="block nav-link">Kriteria</a>
            <a href="{{ route('nilai-alternatif.index') }}" class="block nav-link">Nilai Alternatif</a>
            <a href="{{ route('vikor.index') }}" class="block nav-link">Hasil VIKOR</a>

            <div class="border-t border-gray-200 dark:border-gray-700 pt-3">
                <div class="font-semibold text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                <div class="flex space-x-4 mt-2">
                    <a href="{{ route('profile.edit') }}" class="text-sm text-gray-600 dark:text-gray-300">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-500">Log Out</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <style>
        .nav-link {
            @apply text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 font-medium transition duration-200;
        }

        .user-btn {
            @apply inline-flex items-center px-3 py-2 text-sm font-medium rounded-md text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 transition;
        }
    </style>
</nav>
