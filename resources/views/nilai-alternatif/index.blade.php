<x-app-layout>
    <div class="max-w-7xl mx-auto p-6">
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">

            <!-- Form Hapus Massal -->
            <form method="POST" action="{{ route('nilai-alternatif.massDelete') }}">
                @csrf
                @method('DELETE')

                <!-- Tombol dan Search -->
                <div class="flex justify-between items-center mb-4">
                    <input type="text" id="search" placeholder="Cari alternatif..."
                        class="px-4 py-2 border rounded-md w-1/3 dark:bg-gray-900 dark:border-gray-700">
                </div>

                <!-- Tabel dengan scroll horizontal -->
                <div class="overflow-x-auto">
                    <table class="min-w-[900px] w-full border-collapse rounded-lg overflow-hidden shadow-md text-base">
                        <thead>
                            <tr class="bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 uppercase text-sm">
                                <th class="px-6 py-3 whitespace-nowrap">Alternatif</th>
                                @foreach ($kriterias as $kriteria)
                                    <th class="px-6 py-3 whitespace-nowrap">{{ $kriteria->nama }}</th>
                                @endforeach
                                <th class="px-6 py-3 sticky right-0 bg-gray-200 dark:bg-gray-700 whitespace-nowrap">Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="text-center text-gray-700 dark:text-gray-300">
                            @foreach ($alternatifs as $alternatif)
                                <tr
                                    class="border-t dark:border-gray-600 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                                    <td class="px-6 py-5 font-semibold whitespace-nowrap">{{ $alternatif->nama }}</td>
                                    @foreach ($kriterias as $kriteria)
                                        @php
                                            $nilai =
                                                $alternatif->nilaiAlternatif
                                                    ->where('kriteria_id', $kriteria->id)
                                                    ->first()->nilai ?? null;
                                            $opsi =
                                                $nilai !== null ? $kriteria->opsi->firstWhere('skor', $nilai) : null;
                                        @endphp
                                        <td class="px-6 py-5 text-sm whitespace-nowrap">
                                            @if ($opsi)
                                                @if ($opsi->skor > 1000000)
                                                    <strong>{{ $opsi->label }}</strong> (skor: {{ $opsi->skor }})
                                                @else
                                                    {{ $opsi->label }} (skor: {{ $opsi->skor }})
                                                @endif
                                            @elseif($nilai !== null)
                                                {{ $nilai }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    @endforeach
                                    <td
                                        class="px-6 py-4 space-x-2 flex items-center justify-center sticky right-0 bg-white dark:bg-gray-800 shadow-lg whitespace-nowrap">
                                        <a href="{{ route('nilai-alternatif.edit', $alternatif->id) }}"
                                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg shadow-md transition duration-200 flex flex-col items-center">
                                            <span>✏️</span>
                                            <span>Edit</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Fitur Pencarian (filter baris)
        document.getElementById('search').addEventListener('input', function() {
            const keyword = this.value.toLowerCase();
            document.querySelectorAll('tbody tr').forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(keyword) ? '' : 'none';
            });
        });
    </script>
</x-app-layout>
