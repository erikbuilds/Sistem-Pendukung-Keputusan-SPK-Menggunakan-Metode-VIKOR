<x-app-layout>
    <div x-data="{ tab: 'normalisasi' }" class="max-w-6xl mx-auto p-6 mt-10 bg-white shadow-md rounded-lg">

        {{-- Tab Navigation --}}
        <div class="flex border-b mb-4 space-x-4">
            <button @click="tab = 'normalisasi'"
                :class="tab === 'normalisasi' ? 'font-bold text-blue-600 border-b-2 border-blue-600' : ''"
                class="px-4 py-2">Normalisasi</button>
            <button @click="tab = 'sir'"
                :class="tab === 'sir' ? 'font-bold text-blue-600 border-b-2 border-blue-600' : ''"
                class="px-4 py-2">Nilai Si & Ri</button>
            <button @click="tab = 'qi'"
                :class="tab === 'qi' ? 'font-bold text-blue-600 border-b-2 border-blue-600' : ''"
                class="px-4 py-2">Ranking Qi</button>
        </div>

        {{-- Tabel Normalisasi --}}
        <div x-show="tab === 'normalisasi'">
            <h2 class="text-xl font-bold mb-4">Tabel Normalisasi</h2>
            <div class="overflow-x-auto mb-10">
                <table class="min-w-full bg-white border border-gray-300 shadow-md rounded-lg text-sm">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="border px-4 py-2">Alternatif</th>
                            @foreach ($kriterias as $kriteria)
                                <th class="border px-4 py-2">{{ $kriteria->nama }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($alternatifs as $alternatif)
                            <tr class="hover:bg-gray-100">
                                <td class="border px-4 py-2">{{ $alternatif->nama }}</td>
                                @foreach ($kriterias as $kriteria)
                                    @php
                                        $nilai = $alternatif->nilaiAlternatif
                                            ->where('kriteria_id', $kriteria->id)
                                            ->first();
                                        $f_max = $maxValues[$kriteria->id];
                                        $f_min = $minValues[$kriteria->id];
                                        $val = $nilai ? $nilai->nilai : 0;

                                        // Normalisasi nilai berdasarkan jenis kriteria
                                        $normalized =
                                            $f_max == $f_min
                                                ? 0
                                                : ($kriteria->jenis == 'benefit'
                                                    ? ($val - $f_min) / ($f_max - $f_min)
                                                    : ($f_max - $val) / ($f_max - $f_min));
                                    @endphp
                                    <td class="border px-4 py-2 text-center">{{ number_format($normalized, 4) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tabel Si & Ri --}}
        <div x-show="tab === 'sir'">
            <h2 class="text-xl font-bold mb-4">Tabel Nilai Si dan Ri</h2>
            <div class="overflow-x-auto mb-10">
                <table class="min-w-full bg-white border border-gray-300 shadow-md rounded-lg text-sm">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="border px-4 py-2">Alternatif</th>
                            <th class="border px-4 py-2">Si</th>
                            <th class="border px-4 py-2">Ri</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($alternatifs as $alternatif)
                            <tr class="hover:bg-gray-100">
                                <td class="border px-4 py-2">{{ $alternatif->nama }}</td>
                                <td class="border px-4 py-2 text-center">{{ number_format($S[$alternatif->id], 4) }}
                                </td>
                                <td class="border px-4 py-2 text-center">{{ number_format($R[$alternatif->id], 4) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tabel Qi --}}
        <div x-show="tab === 'qi'">
            <h2 class="text-2xl font-bold mb-4">Hasil Perhitungan VIKOR (Qi)</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-300 shadow-md rounded-lg text-sm">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="border px-4 py-2">Ranking</th>
                            <th class="border px-4 py-2">Nama Alternatif</th>
                            <th class="border px-4 py-2">Nilai Qi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $rank = 1; @endphp
                        @foreach ($Q as $id => $qi)
                            <tr class="hover:bg-gray-100">
                                <td class="border px-4 py-2">{{ $rank }}</td>
                                <td class="border px-4 py-2">{{ $alternatifs->find($id)->nama }}</td>
                                <td class="border px-4 py-2">{{ number_format($qi, 4) }}</td>
                            </tr>
                            @php $rank++; @endphp
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
