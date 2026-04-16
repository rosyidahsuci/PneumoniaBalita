<?php

namespace Database\Seeders; 
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Urutan pemanggilan seeder WAJIB diikuti karena ada foreign key dependency:
     *   1. KecamatanSeeder  — tidak ada FK
     *   2. TahunSeeder      — tidak ada FK
     *   3. LingkunganSeeder — FK ke kecamatan & tahun
     *   4. GiziSeeder       — FK ke kecamatan & tahun
     *   5. PneumoniaSeeder  — FK ke kecamatan, tahun, lingkungan & gizi
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            KecamatanSeeder::class,
            TahunSeeder::class,
            LingkunganSeeder::class,
            GiziSeeder::class,
            PneumoniaSeeder::class,
        ]);
    }
}