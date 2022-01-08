<?php

namespace Database\Seeders;

use App\Models\BasicCompetence;
use Illuminate\Database\Seeder;

class BasicCompetenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        BasicCompetence::insert([
            [
                'core_competence_id' => 1,
                'course_id' => 1,
                'semester' => 1,
                'name' => 'Mengenal dan menggunakan Bahasa Pemrograman',
            ], 
            [
                'core_competence_id' => 1,
                'course_id' => 1,
                'semester' => 1,
                'name' => 'Menerapkan prinsip dasar-dasar pemrograman',
            ], 
            [
                'core_competence_id' => 1,
                'course_id' => 1,
                'semester' => 2,
                'name' => 'Menganalisis dan menyelesaikan masalah pemrograman',
            ], 
            [
                'core_competence_id' => 1,
                'course_id' => 1,
                'semester' => 2,
                'name' => 'Membuat aplikasi sederhana dengan menggunakan bahasa C++',
            ], 
        ]);
    }
}
