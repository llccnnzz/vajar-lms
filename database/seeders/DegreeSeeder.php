<?php

namespace Database\Seeders;

use App\Models\Degree;
use Illuminate\Database\Seeder;

class DegreeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Degree::insert([
            [
                'degree' => 'X',
                'number' => 10
            ],
            [
                'degree' => 'XI',
                'number' => 11
            ],
            [
                'degree' => 'XII',
                'number' => 12
            ]
        ]);
    }
}
