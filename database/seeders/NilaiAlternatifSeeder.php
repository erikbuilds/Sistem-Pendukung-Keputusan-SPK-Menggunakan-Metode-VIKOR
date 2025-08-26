<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NilaiAlternatif;
use App\Models\Alternatif;
use App\Models\Kriteria;

class NilaiAlternatifSeeder extends Seeder
{
  public function run()
  {
    // Ambil semua alternatif dan kriteria
    $alternatifs = Alternatif::all()->keyBy('nama');
    $kriterias = Kriteria::all();


    $alternatifs = [
      ['nama' => 'Warga 5', 'nilai' => [1, 1, 2, 1, 2]],
      ['nama' => 'Warga 4', 'nilai' => [1, 1, 1, 2, 1]],
      ['nama' => 'Warga 8', 'nilai' => [1, 1, 1, 2, 3]],
      ['nama' => 'Warga 7', 'nilai' => [1, 1, 3, 2, 1]],
      ['nama' => 'Warga 3', 'nilai' => [1, 2, 1, 2, 3]],
      ['nama' => 'Warga 9', 'nilai' => [2, 2, 2, 2, 1]],
      ['nama' => 'Warga 2', 'nilai' => [3, 1, 2, 1, 2]],
      ['nama' => 'Warga 6', 'nilai' => [2, 2, 3, 2, 3]],
      ['nama' => 'Warga 10', 'nilai' => [3, 1, 2, 2, 1]],
      ['nama' => 'Warga 1', 'nilai' => [3, 1, 3, 2, 1]],
    ];


    $kriterias = Kriteria::all()->sortBy('id')->values();

    // Loop untuk menyimpan data ke tabel Alternatif dan NilaiAlternatif
    foreach ($alternatifs as $alternatifData) {
      // Simpan alternatif jika belum ada
      $alternatif = Alternatif::firstOrCreate(['nama' => $alternatifData['nama']]);

      // Loop untuk menyimpan nilai-nilai kriteria
      foreach ($kriterias as $index => $kriteria) {
        NilaiAlternatif::updateOrCreate(
          [
            'alternatif_id' => $alternatif->id,
            'kriteria_id' => $kriteria->id,
          ],
          [
            'nilai' => $alternatifData['nilai'][$index],
          ]
        );
      }
    }
  }
}
