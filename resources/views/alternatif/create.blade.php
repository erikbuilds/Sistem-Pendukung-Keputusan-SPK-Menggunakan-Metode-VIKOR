<x-app-layout>
    <div class="max-w-3xl mx-auto p-6">
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-4">Tambah Alternatif</h2>

            <form action="{{ route('alternatif.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">Nama Alternatif</label>
                    <input type="text" name="nama"
                        class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none dark:bg-gray-700 dark:text-gray-200 transition duration-200">
                </div>

                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-lg shadow-md transition duration-200">
                    ✅ Simpan
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
