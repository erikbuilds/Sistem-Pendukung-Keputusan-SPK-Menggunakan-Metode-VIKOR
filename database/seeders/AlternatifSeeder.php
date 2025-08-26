<?php

namespace Database\Seeders; // HARUS Database\Seeders, bukan Database\seeder

use Illuminate\Database\Seeder;
use App\Models\Alternatif;
use Faker\Factory as Faker;


class AlternatifSeeder extends Seeder
{
  public function run()
  {
    $names = [
      'Warga 5',
      'Warga 4',
      'Warga 8',
      'Warga 7',
      'Warga 3',
      'Warga 9',
      'Warga 2',
      'Warga 6',
      'Warga 10',
      'Warga 1'
    ];

    foreach ($names as $name) {
      Alternatif::create(['nama' => $name]);
    }
  }
}
