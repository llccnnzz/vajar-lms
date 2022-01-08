<?php

namespace Database\Seeders;

use App\Models\Major;
use Illuminate\Database\Seeder;

class MajorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Major::insert([
            [
                'name' => 'Rekayasa Perangkat Lunak',
                'short_name' => 'RPL',
                'status' => true
            ],
            [
                'name' => 'Teknik Komputer Jaringan',
                'short_name' => 'TKJ',
                'status' => true
            ],
            [
                'name' => 'Teknik Elektronika Industri',
                'short_name' => 'TEI',
                'status' => true
            ],
            [
                'name' => 'Teknik Elektronika',
                'short_name' => 'TE',
                'status' => true
            ],
            [
                'name' => 'Teknik Kendaraan Ringan',
                'short_name' => 'TKR',
                'status' => true
            ],
            [
                'name' => 'Administrasi Perkantoran',
                'short_name' => 'AP',
                'status' => true
            ],
        ]);
    }
}
