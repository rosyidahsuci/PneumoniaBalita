<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RumahSakitSeeder extends Seeder
{
    public function run()
    {
        DB::table('rumahsakit')->truncate();

        $data = [
            // [id_kecamatan, nama_rs, alamat, no_tlp]
            // Kecamatan Bojonegoro (id=17)
            [17, 'RSUD Dr. R. Sosodoro Djatikoesoemo', 'Jl. Veteran No. 36, Bojonegoro', '(0353) 881365'],
            [17, 'RS Muhammadiyah Bojonegoro', 'Jl. Pattimura No. 38, Bojonegoro', '(0353) 881313'],
            [17, 'RS Aisyiyah Bojonegoro', 'Jl. A. Yani No. 2, Bojonegoro', '(0353) 881748'],
            [17, 'RS Baptis Bojonegoro', 'Jl. Dr. Wahidin No. 24, Bojonegoro', '(0353) 881817'],
            [17, 'RS Santa Maria Bojonegoro', 'Jl. Untung Suropati No. 2, Bojonegoro', '(0353) 881351'],

            // Kecamatan Padangan (id=25)
            [25, 'RSUD Padangan', 'Jl. Raya Padangan No. 1, Padangan', '(0353) 551118'],

            // Kecamatan Sumberejo (id=14)
            [14, 'RSUD Sumberrejo', 'Jl. Raya Sumberrejo No. 5, Sumberrejo', '(0353) 331118'],

            // Kecamatan Baureno (id=12)
            [12, 'RS PKU Muhammadiyah Baureno', 'Jl. Raya Baureno No. 10, Baureno', '(0353) 711118'],

            // Kecamatan Kedungadem (id=10)
            [10, 'RS Kartini Kedungadem', 'Jl. Raya Kedungadem No. 3, Kedungadem', '(0353) 441118'],
        ];

        foreach ($data as $row) {
            DB::table('rumahsakit')->insert([
                'id_kecamatan' => $row[0],
                'nama_rs'      => $row[1],
                'alamat'       => $row[2],
                'no_tlp'       => $row[3],
            ]);
        }
    }
}