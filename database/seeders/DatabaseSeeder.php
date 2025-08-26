<?php

namespace Database\Seeders;

use Database\seeder\NilaiAlternatifSeeder;
use Database\Seeders\AlternatifSeeder as SeedersAlternatifSeeder;
use Database\Seeders\KriteriaSeeder as SeedersKriteriaSeeder;
use Database\Seeders\NilaiAlternatifSeeder as SeedersNilaiAlternatifSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UserSeeder::class,
            SeedersKriteriaSeeder::class,
            SeedersAlternatifSeeder::class,
            SeedersNilaiAlternatifSeeder::class
        ]);
    }
}
