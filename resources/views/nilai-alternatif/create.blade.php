<x-app-layout>
    <div class="container mx-auto p-6">
        <h2 class="text-2xl font-bold mb-4">Tambah Nilai Alternatif</h2>

        <form action="{{ route('nilai-alternatif.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700">Alternatif</label>
                <select name="alternatif_id" class="w-full p-2 border rounded" required>
                    <option value="">Pilih Alternatif</option>
                    @foreach ($alternatifs as $alternatif)
                        <option value="{{ $alternatif->id }}">{{ $alternatif->nama }}</option>
                    @endforeach
                </select>
            </div>

            <h3 class="text-xl font-semibold mb-2">Masukkan Nilai untuk Setiap Kriteria</h3>

            @foreach ($kriterias as $kriteria)
                <div class="mb-4">
                    <label class="block text-gray-700">{{ $kriteria->nama }}</label>
                    <input type="number" name="nilai[{{ $kriteria->id }}]" step="0.01"
                        class="w-full p-2 border rounded" required>
                </div>
            @endforeach

            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Simpan</button>
            <a href="{{ route('nilai-alternatif.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
        </form>
    </div>
</x-app-layout>
