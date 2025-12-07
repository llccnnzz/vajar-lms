<?php

namespace Database\Seeders;

use App\Models\Major;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class MajorSeeder extends Seeder
{
    /**
     * Get majors data based on school level
     *
     * @param string $schoolLevel
     * @return array
     */
    private function getMajorsData(string $schoolLevel): array
    {
        $now = Carbon::now();

        return match ($schoolLevel) {
            'SD', 'SMP' => [
                [
                    'name' => 'Umum',
                    'short_name' => 'Umum',
                    'status' => true,
                    'created_at' => $now,
                ],
            ],
            'SMA' => [
                [
                    'name' => 'Ilmu Pengetahuan Alam',
                    'short_name' => 'IPA',
                    'status' => true,
                    'created_at' => $now,
                ],
                [
                    'name' => 'Ilmu Pengetahuan Sosial',
                    'short_name' => 'IPS',
                    'status' => true,
                    'created_at' => $now,
                ],
                [
                    'name' => 'Bahasa',
                    'short_name' => 'Bahasa',
                    'status' => true,
                    'created_at' => $now,
                ],
            ],
            default => [ // SMK or any other level - vocational majors
                [
                    'name' => 'Rekayasa Perangkat Lunak',
                    'short_name' => 'RPL',
                    'status' => true,
                    'created_at' => $now,
                ],
                [
                    'name' => 'Teknik Komputer Jaringan',
                    'short_name' => 'TKJ',
                    'status' => true,
                    'created_at' => $now,
                ],
                [
                    'name' => 'Teknik Elektronika Industri',
                    'short_name' => 'TEI',
                    'status' => true,
                    'created_at' => $now,
                ],
                [
                    'name' => 'Teknik Elektronika',
                    'short_name' => 'TE',
                    'status' => true,
                    'created_at' => $now,
                ],
                [
                    'name' => 'Teknik Kendaraan Ringan',
                    'short_name' => 'TKR',
                    'status' => true,
                    'created_at' => $now,
                ],
                [
                    'name' => 'Administrasi Perkantoran',
                    'short_name' => 'AP',
                    'status' => true,
                    'created_at' => $now,
                ],
            ],
        };
    }

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $schoolLevel = env('SCHOOL_LEVEL', 'SMK');

        Major::insert($this->getMajorsData($schoolLevel));
    }
}
