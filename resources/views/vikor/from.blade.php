<x-app-layout>
    <div class="max-w-6xl mx-auto">
        <h2 class="text-2xl font-bold">Perhitungan VIKOR</h2>

        <form action="{{ route('vikor.process') }}" method="POST">
            @csrf
            <button type="submit" class="mt-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Proses VIKOR
            </button>
        </form>
    </div>
</x-app-layout>
