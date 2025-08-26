<x-app-layout>
    <div class="container mx-auto p-6">
        <h2 class="text-2xl font-bold mb-4">Edit Nilai Alternatif - {{ $alternatif->nama }}</h2>

        <form action="{{ route('nilai-alternatif.update', $alternatif->id) }}" method="POST">
            @csrf
            @method('PUT')
            @foreach ($kriterias as $kriteria)
                @php
                    $nilai = $nilai_alternatifs->where('kriteria_id', $kriteria->id)->first();
                    $opsi = $kriteria->opsi; // relasi ke OpsiKriteria
                @endphp

                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold">{{ $kriteria->nama }}</label>

                    @if ($opsi->count())
                        {{-- Dropdown jika kriteria punya opsi --}}
                        <select name="nilai[{{ $kriteria->id }}]" class="w-full p-2 border rounded" required>
                            <option value="">Pilih Skor</option>
                            @foreach ($opsi as $o)
                                <option value="{{ $o->skor }}"
                                    {{ $nilai && $nilai->nilai == $o->skor ? 'selected' : '' }}>
                                    {{ $o->label }} (Skor: {{ $o->skor }})
                                </option>
                            @endforeach
                        </select>
                    @else
                        {{-- Input angka jika tidak ada opsi --}}
                        <input type="number" name="nilai[{{ $kriteria->id }}]" value="{{ $nilai->nilai ?? '' }}"
                            step="0.01" class="w-full p-2 border rounded" required>
                    @endif
                </div>
            @endforeach


            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
            <a href="{{ route('nilai-alternatif.index') }}"
                class="bg-gray-500 text-white px-4 py-2 rounded">Kembali</a>
        </form>
    </div>
</x-app-layout>
