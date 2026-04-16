<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KecamatanSeeder extends Seeder
{
    public function run()
    {
        DB::table('kecamatan')->truncate();

        $kecamatan = [
            ['nama_kecamatan' => 'Margomulyo',  'latitude' => '-7.0317', 'longitude' => '111.7458'],
            ['nama_kecamatan' => 'Ngraho',       'latitude' => '-7.0594', 'longitude' => '111.7292'],
            ['nama_kecamatan' => 'Tambakrejo',   'latitude' => '-7.0722', 'longitude' => '111.8014'],
            ['nama_kecamatan' => 'Ngambon',      'latitude' => '-7.0514', 'longitude' => '111.8458'],
            ['nama_kecamatan' => 'Sekar',        'latitude' => '-7.0236', 'longitude' => '111.8736'],
            ['nama_kecamatan' => 'Bubulan',      'latitude' => '-7.0097', 'longitude' => '111.9153'],
            ['nama_kecamatan' => 'Gondang',      'latitude' => '-6.9958', 'longitude' => '111.9542'],
            ['nama_kecamatan' => 'Temayang',     'latitude' => '-7.1042', 'longitude' => '111.9097'],
            ['nama_kecamatan' => 'Sugihwaras',   'latitude' => '-7.1375', 'longitude' => '111.9347'],
            ['nama_kecamatan' => 'Kedungadem',   'latitude' => '-7.2167', 'longitude' => '111.8917'],
            ['nama_kecamatan' => 'Kepohbaru',    'latitude' => '-7.2542', 'longitude' => '111.9514'],
            ['nama_kecamatan' => 'Baureno',      'latitude' => '-7.2333', 'longitude' => '112.0181'],
            ['nama_kecamatan' => 'Kanor',        'latitude' => '-7.1819', 'longitude' => '112.0542'],
            ['nama_kecamatan' => 'Sumberejo',    'latitude' => '-7.1500', 'longitude' => '111.9986'],
            ['nama_kecamatan' => 'Balen',        'latitude' => '-7.1653', 'longitude' => '111.9736'],
            ['nama_kecamatan' => 'Kapas',        'latitude' => '-7.1819', 'longitude' => '111.9542'],
            ['nama_kecamatan' => 'Bojonegoro',   'latitude' => '-7.1500', 'longitude' => '111.8819'],
            ['nama_kecamatan' => 'Trucuk',       'latitude' => '-7.1319', 'longitude' => '111.9014'],
            ['nama_kecamatan' => 'Dander',       'latitude' => '-7.1153', 'longitude' => '111.9208'],
            ['nama_kecamatan' => 'Ngasem',       'latitude' => '-7.0819', 'longitude' => '111.9347'],
            ['nama_kecamatan' => 'Gayam',        'latitude' => '-7.1347', 'longitude' => '111.8319'],
            ['nama_kecamatan' => 'Kalitidu',     'latitude' => '-7.1014', 'longitude' => '111.8653'],
            ['nama_kecamatan' => 'Malo',         'latitude' => '-7.1597', 'longitude' => '111.7486'],
            ['nama_kecamatan' => 'Purwoharo',    'latitude' => '-7.1486', 'longitude' => '111.8153'],
            ['nama_kecamatan' => 'Padangan',     'latitude' => '-7.1153', 'longitude' => '111.7819'],
            ['nama_kecamatan' => 'Kasiman',      'latitude' => '-7.1847', 'longitude' => '111.7653'],
            ['nama_kecamatan' => 'Kedewan',      'latitude' => '-7.2014', 'longitude' => '111.7486'],
            ['nama_kecamatan' => 'Ngasem',       'latitude' => '-7.0667', 'longitude' => '111.9014'],
        ];

        DB::table('kecamatan')->insert($kecamatan);
    }
}