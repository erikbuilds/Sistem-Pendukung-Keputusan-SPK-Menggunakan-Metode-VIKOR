<x-app-layout>
    <div class="max-w-7xl mx-auto py-10 px-6 ">

        {{-- Hero & CTA --}}
        <div
            class="bg-gradient-to-br from-indigo-600 via-blue-600 to-purple-600 text-white p-10 rounded-3xl shadow-xl backdrop-blur-sm mb-10">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-4xl font-bold mb-2 drop-shadow">Sistem Pendukung Keputusan - Metode VIKOR</h1>
                    <p class="text-lg opacity-90">Solusi modern untuk pengambilan keputusan multi-kriteria berbasis
                        kompromi.</p>
                </div>
                <a href="{{ route('alternatif.index') }}"
                    class="bg-white text-indigo-700 font-semibold px-5 py-3 rounded-xl shadow hover:bg-indigo-100 transition duration-300 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Kelola Alternatif
                </a>
            </div>
        </div>


        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-10">
            <div class="bg-white rounded-xl shadow-md p-6 text-center border-t-4 border-blue-600">
                <h2 class="text-2xl font-bold text-blue-600">{{ $alternatifCount }}</h2>
                <p class="text-gray-700">Alternatif Terdaftar</p>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6 text-center border-t-4 border-green-600">
                <h2 class="text-2xl font-bold text-green-600">{{ $kriteriaCount }}</h2>
                <p class="text-gray-700">Kriteria Penilaian</p>
            </div>
            <div class="bg-white rounded-xl shadow-md p-6 text-center border-t-4 border-purple-500">
                {{-- <h2 class="text-2xl font-bold text-purple-600">{{ ucfirst($dominantType->jenis) }}</h2> --}}
                <p class="text-gray-700">Tipe Kriteria Dominan</p>

            </div>
            <div class="bg-white rounded-xl shadow-md p-6 text-center border-t-4 border-red-500">
                <h2 class="text-2xl font-bold text-red-500">Otomatis</h2>
                <p class="text-gray-700">Perhitungan VIKOR Langsung</p>

            </div>
        </div>

        <section class="mt-16 bg-white/70 p-8 rounded-2xl shadow-lg leading-relaxed backdrop-blur-sm">
            <h2 class="text-2xl font-bold mb-4 text-gray-800">Apa Itu Metode VIKOR?</h2>
            <p class="mb-3">
                VIKOR adalah metode pengambilan keputusan multi-kriteria (MCDM) yang dirancang untuk memilih alternatif
                terbaik melalui pendekatan kompromi. Nama VIKOR berasal dari bahasa Serbia yaitu “VIsekriterijumsko
                KOmpromisno Rangiranje”.
            </p>
            <ul class="list-disc pl-6 text-gray-700 space-y-2">
                <li>Menentukan solusi kompromi antara solusi ideal dan kondisi riil.</li>
                <li>Menangani masalah kompleks dengan banyak kriteria bertentangan.</li>
                <li>Sangat efektif untuk pengambilan keputusan berbasis data dan perbandingan.</li>
            </ul>
        </section>
        <section class="mt-20">
            <h2 class="text-2xl font-bold text-center mb-8 text-gray-800">Fitur Unggulan Sistem</h2>
            <div class="grid md:grid-cols-3 gap-6">
                @php
                    $features = [
                        [
                            'title' => 'Kompromi Seimbang',
                            'desc' => 'Menggabungkan kondisi ideal dan realita dalam satu perhitungan adil.',
                            'color' => 'blue',
                        ],
                        [
                            'title' => 'Skalabilitas Kriteria',
                            'desc' => 'Mendukung penambahan kriteria dengan bobot yang fleksibel dan dinamis.',
                            'color' => 'green',
                        ],
                        [
                            'title' => 'Responsif & Realtime',
                            'desc' => 'Proses normalisasi dan perankingan berlangsung otomatis saat data diperbarui.',
                            'color' => 'yellow',
                        ],
                    ];
                @endphp

                @foreach ($features as $fitur)
                    <div
                        class="bg-{{ $fitur['color'] }}-50 border border-{{ $fitur['color'] }}-200 p-6 rounded-2xl shadow text-center hover:shadow-md transition">
                        <h3 class="text-lg font-bold text-{{ $fitur['color'] }}-700 mb-2">{{ $fitur['title'] }}</h3>
                        <p class="text-gray-600 text-sm">{{ $fitur['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </section>
        <footer class="mt-20 text-center text-gray-500 text-sm py-6">
            &copy; {{ date('Y') }} Sistem Pendukung Keputusan VIKOR — Dibuat dengan <span
                class="text-red-500">❤️</span> Hamada Gengs.
        </footer>
    </div>
</x-app-layout>
