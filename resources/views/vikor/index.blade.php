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
            <h2 class="text-xl font-bold mb-4">Tabel Normalisasi (D_ij)</h2>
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
                        @if ($alternatifs->isEmpty())
                            <tr>
                                <td colspan="{{ count($kriterias) + 1 }}"
                                    class="border px-4 py-2 text-center text-gray-500">
                                    Tidak ada data alternatif.
                                </td>
                            </tr>
                        @else
                            @foreach ($alternatifs as $alternatif)
                                <tr class="hover:bg-gray-100">
                                    <td class="border px-4 py-2">{{ $alternatif->nama }}</td>
                                    @foreach ($kriterias as $kriteria)
                                        @php
                                            $val = $matrixNilai[$alternatif->id][$kriteria->id] ?? 0.0;

                                            $f_star_k = $f_star[$kriteria->id] ?? 0.0;
                                            $f_minus_k = $f_minus[$kriteria->id] ?? 0.0;

                                            $normalized = 0.0;
                                            $denominator = 0.0; // Inisialisasi

                                            if ($kriteria->jenis == 'benefit') {
                                                $denominator = $f_star_k - $f_minus_k;
                                                if ($denominator != 0) {
                                                    $normalized = ($f_star_k - $val) / $denominator;
                                                }
                                            } else {
                                                // cost
                                                $denominator = $f_minus_k - $f_star_k; // Penyebut untuk cost: f- MINUS f*
                                                if ($denominator != 0) {
                                                    $normalized = ($val - $f_star_k) / $denominator; // Pembilang untuk cost: nilai MINUS f*
                                                }
                                            }
                                        @endphp
                                        <td class="border px-4 py-2 text-center">{{ number_format($normalized, 4) }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        @endif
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
                        @if (!empty($S) && !empty($R))
                            @foreach ($alternatifs as $alternatif)
                                <tr class="hover:bg-gray-100">
                                    <td class="border px-4 py-2">{{ $alternatif->nama }}</td>
                                    <td class="border px-4 py-2 text-center">
                                        {{ number_format($S[$alternatif->id] ?? 0.0, 4) }}
                                    </td>
                                    <td class="border px-4 py-2 text-center">
                                        {{ number_format($R[$alternatif->id] ?? 0.0, 4) }}
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="3" class="border px-4 py-2 text-center text-gray-500">
                                    Data S dan R tidak tersedia atau tidak lengkap.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tabel Qi --}}
        <div x-show="tab === 'qi'">
            <div class="flex justify-between mb-2">
                <h2 class="text-2xl font-bold mb-4">Hasil Perhitungan VIKOR (Qi)</h2>
                <a href="{{ route('vikor.export-pdf') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg shadow-md transition w-full sm:w-auto"
                    target="_blank">
                    📄 Export PDF
                </a>
            </div>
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
                        @if (!empty($ranking))
                            @foreach ($ranking as $alternatif_id => $data_ranking)
                                <tr class="hover:bg-gray-100">
                                    <td class="border px-4 py-2">{{ $data_ranking['rank'] }}</td>
                                    <td class="border px-4 py-2">{{ $data_ranking['alternatif'] }}</td>
                                    <td class="border px-4 py-2">{{ number_format($data_ranking['Q_value'], 4) }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="3" class="border px-4 py-2 text-center text-gray-500">
                                    Data ranking tidak tersedia.
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
