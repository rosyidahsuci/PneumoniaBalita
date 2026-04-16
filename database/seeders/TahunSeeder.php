<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TahunSeeder extends Seeder
{
    public function run()
    {
        DB::table('tahun')->truncate();

        DB::table('tahun')->insert([
            ['tahun' => 2016],
            ['tahun' => 2017],
            ['tahun' => 2018],
            ['tahun' => 2019],
        ]);
    }
}