<x-app-layout>
    <div class="max-w-2xl mx-auto mt-10 bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-5">Edit Kriteria</h2>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('kriteria.update', $kriteria->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="nama" class="block text-gray-700">Nama Kriteria</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $kriteria->nama) }}"
                    class="w-full p-2 border border-gray-300 rounded-lg">
            </div>

            <div class="mb-4">
                <label for="jenis" class="block text-gray-700">Jenis Kriteria</label>
                <select name="jenis" id="jenis" class="w-full p-2 border border-gray-300 rounded-lg">
                    <option value="benefit" {{ old('jenis', $kriteria->jenis) == 'benefit' ? 'selected' : '' }}>Benefit
                    </option>
                    <option value="cost" {{ old('jenis', $kriteria->jenis) == 'cost' ? 'selected' : '' }}>Cost
                    </option>
                </select>
            </div>

            <div class="mb-4">
                <label for="bobot" class="block text-gray-700">Bobot (0 - 1)</label>
                <input type="number" step="0.01" name="bobot" id="bobot"
                    value="{{ old('bobot', $kriteria->bobot) }}" min="0" max="1"
                    class="w-full p-2 border border-gray-300 rounded-lg" required>

            </div>
            {{-- Opsi Skor --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold">Opsi Nilai dan Skor</label>
                <div id="opsi-container">
                    @foreach ($kriteria->opsi as $opsi)
                        <div class="flex gap-2 mb-2 items-center">
                            <input type="hidden" name="opsi_id[]" value="{{ $opsi->id }}">
                            <input type="text" name="opsi_label[]" value="{{ $opsi->label }}"
                                class="w-full p-2 border rounded" required>
                            <input type="number" name="opsi_skor[]" value="{{ $opsi->skor }}"
                                class="w-24 p-2 border rounded" required>
                            <button type="button" class="text-red-500 font-bold px-2"
                                onclick="this.parentElement.remove()">×</button>
                        </div>
                    @endforeach
                </div>
                <button type="button" onclick="tambahOpsi()" class="bg-blue-500 text-white px-2 py-1 rounded">+ Tambah
                    Opsi</button>
            </div>


            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Update
            </button>
            <a href="{{ route('kriteria.index') }}" class="ml-2 text-gray-600 hover:underline">Batal</a>
        </form>
    </div>
    <script>
        function tambahOpsi() {
            const container = document.getElementById('opsi-container');
            const div = document.createElement('div');
            div.className = 'flex gap-2 mb-2 items-center';

            div.innerHTML = `
                <input type="hidden" name="opsi_id[]" value="">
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
