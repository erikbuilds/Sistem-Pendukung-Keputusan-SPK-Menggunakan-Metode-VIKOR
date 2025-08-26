<?php

namespace Database\Seeders; // Perbaiki namespace

use Illuminate\Database\Seeder;
use App\Models\Kriteria;

class KriteriaSeeder extends Seeder
{
  public function run()
  {
    $kriterias = [
      ['nama' => 'Pendapatan per kapita', 'jenis' => 'cost', 'bobot' => 0.30],
      ['nama' => 'Jumlah Tanggungan', 'jenis' => 'cost', 'bobot' => 0.20],
      ['nama' => 'Usia', 'jenis' => 'cost', 'bobot' => 0.20],
      ['nama' => 'Status Pekerjaan', 'jenis' => 'cost', 'bobot' => 0.15],
      ['nama' => 'Penerima Bantuan Lainnya', 'jenis' => 'cost', 'bobot' => 0.15]
    ];

    foreach ($kriterias as $kriteria) {
      Kriteria::create($kriteria);
    }
  }
}
