<?php

namespace Database\Seeders;

use App\Models\Degree;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DegreeSeeder extends Seeder
{
    /**
     * Get degrees data based on school level
     *
     * @param string $schoolLevel
     * @return array
     */
    private function getDegreesData(string $schoolLevel): array
    {
        $now = Carbon::now();

        return match ($schoolLevel) {
            'SD' => [
                ['degree' => 'I', 'number' => 1, 'created_at' => $now],
                ['degree' => 'II', 'number' => 2, 'created_at' => $now],
                ['degree' => 'III', 'number' => 3, 'created_at' => $now],
                ['degree' => 'IV', 'number' => 4, 'created_at' => $now],
                ['degree' => 'V', 'number' => 5, 'created_at' => $now],
                ['degree' => 'VI', 'number' => 6, 'created_at' => $now],
            ],
            'SMP' => [
                ['degree' => 'VII', 'number' => 7, 'created_at' => $now],
                ['degree' => 'VIII', 'number' => 8, 'created_at' => $now],
                ['degree' => 'IX', 'number' => 9, 'created_at' => $now],
            ],
            default => [ // SMA, SMK, or any other level
                ['degree' => 'X', 'number' => 10, 'created_at' => $now],
                ['degree' => 'XI', 'number' => 11, 'created_at' => $now],
                ['degree' => 'XII', 'number' => 12, 'created_at' => $now],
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

        Degree::insert($this->getDegreesData($schoolLevel));
    }
}
