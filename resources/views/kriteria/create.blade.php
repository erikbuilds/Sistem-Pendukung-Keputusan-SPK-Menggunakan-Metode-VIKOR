<x-app-layout>
    <div class="max-w-7xl mx-auto p-6">
        <h2 class="text-2xl font-bold mb-4">Tambah Kriteria</h2>

        <form action="{{ route('kriteria.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700">Nama Kriteria</label>
                <input type="text" name="nama" class="w-full p-2 border rounded" required value="{{ old('nama') }}">
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Jenis Kriteria</label>
                <select name="jenis" class="w-full p-2 border rounded" required>
                    <option value="">Pilih Jenis</option>
                    <option value="benefit" {{ old('jenis') == 'benefit' ? 'selected' : '' }}>Benefit</option>
                    <option value="cost" {{ old('jenis') == 'cost' ? 'selected' : '' }}>Cost</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700">Bobot</label>
                <input type="number" step="0.01" name="bobot" class="w-full p-2 border rounded" required
                    min="0" max="1" value="{{ old('bobot') }}">
            </div>

            {{-- Opsi Skor --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold">Opsi Nilai dan Skor</label>
                <div id="opsi-container">
                    <div class="flex gap-2 mb-2">
                        <input type="text" name="opsi_label[]" placeholder="Contoh: > Rp 1.000.000"
                            class="w-full p-2 border rounded" required>
                        <input type="number" name="opsi_skor[]" placeholder="Skor (misal: 3)"
                            class="w-24 p-2 border rounded" required>
                    </div>
                </div>
                <button type="button" onclick="tambahOpsi()" class="bg-blue-500 text-white px-2 py-1 rounded">+ Tambah
                    Opsi</button>
            </div>

            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Simpan</button>
            <a href="{{ route('kriteria.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
        </form>
    </div>

    <script>
        function tambahOpsi() {
            const container = document.getElementById('opsi-container');
            const div = document.createElement('div');
            div.className = 'flex gap-2 mb-2 items-center';

            div.innerHTML = `
                <input type="text" name="opsi_label[]" placeholder="Label" class="w-full p-2 border rounded" required>
                <input type="number" name="opsi_skor[]" placeholder="Skor" class="w-24 p-2 border rounded" required>
            `;

            const hapusBtn = document.createElement('button');
            hapusBtn.type = 'button';
            hapusBtn.innerText = '×';
            hapusBtn.className = 'text-red-500 font-bold px-2';
            hapusBtn.onclick = () => div.remove();

            div.appendChild(hapusBtn);
            container.appendChild(div);
        }
    </script>
</x-app-layout>
