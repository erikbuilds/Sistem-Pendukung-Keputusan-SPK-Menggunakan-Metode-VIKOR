<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-4">Edit Alternatif</h2>

            @if ($errors->any())
                <div
                    class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-4 dark:bg-red-900 dark:border-red-600 dark:text-red-300">
                    <p class="font-bold">Perhatian!</p>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('alternatif.update', $alternatif) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="nama" class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Nama
                        Alternatif:</label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $alternatif->nama) }}"
                        class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none dark:bg-gray-700 dark:text-gray-200 transition duration-200"
                        required>
                </div>

                <div class="flex items-center space-x-4">
                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg shadow-md transition duration-200">
                        💾 Simpan
                    </button>
                    <a href="{{ route('alternatif.index') }}"
                        class="text-gray-600 hover:text-gray-800 dark:text-gray-300 dark:hover:text-white transition duration-200">
                        ❌ Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
