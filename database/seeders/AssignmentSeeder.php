<?php

namespace Database\Seeders;

use App\Models\Assignment;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AssignmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $now = Carbon::now();
        $startTime = $now->copy()->subDays(7);
        $endTime = $now->copy()->addDays(14);

        Assignment::insert([
            // Course 1 - Tugas Pengetahuan
            [
                'course_id' => 1,
                'name' => 'Tugas Pemrograman Dasar - Algoritma',
                'type' => 'knowledge',
                'number_of_meeting' => 1,
                'scheme' => 'writing_test',
                'day_assessment' => 1,
                'description' => 'Jelaskan perbedaan algoritma sequential dan looping. Berikan contoh masing-masing!',
                'start_time' => $startTime->toDateTimeString(),
                'end_time' => $endTime->toDateTimeString(),
                'is_uploaded' => true,
                'allow_late_collection' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'course_id' => 1,
                'name' => 'Tugas ERD Database',
                'type' => 'knowledge',
                'number_of_meeting' => 2,
                'scheme' => 'writing_test',
                'day_assessment' => 2,
                'description' => 'Buatlah ERD untuk sistem perpustakaan dengan minimal 5 entitas.',
                'start_time' => $startTime->toDateTimeString(),
                'end_time' => $endTime->toDateTimeString(),
                'is_uploaded' => true,
                'allow_late_collection' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'course_id' => 1,
                'name' => 'Quiz Pemrograman - Variabel & Tipe Data',
                'type' => 'knowledge',
                'number_of_meeting' => 3,
                'scheme' => 'oral_test',
                'day_assessment' => 3,
                'description' => 'Quiz tentang variabel dan tipe data di PHP.',
                'start_time' => $startTime->toDateTimeString(),
                'end_time' => $endTime->toDateTimeString(),
                'is_uploaded' => true,
                'allow_late_collection' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            // Course 1 - Tugas Keterampilan
            [
                'course_id' => 1,
                'name' => 'Praktikum Membuat Kalkulator',
                'type' => 'skill',
                'number_of_meeting' => 0,
                'scheme' => 'practice',
                'day_assessment' => 0,
                'description' => 'Buatlah aplikasi kalkulator sederhana menggunakan PHP dengan operasi +, -, *, /.',
                'start_time' => $startTime->toDateTimeString(),
                'end_time' => $endTime->toDateTimeString(),
                'is_uploaded' => true,
                'allow_late_collection' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'course_id' => 1,
                'name' => 'Praktikum CRUD Sederhana',
                'type' => 'skill',
                'number_of_meeting' => 0,
                'scheme' => 'practice',
                'day_assessment' => 0,
                'description' => 'Buatlah aplikasi CRUD sederhana untuk data siswa menggunakan Laravel.',
                'start_time' => $startTime->toDateTimeString(),
                'end_time' => $endTime->toDateTimeString(),
                'is_uploaded' => true,
                'allow_late_collection' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // Course 2 - Matematika
            [
                'course_id' => 2,
                'name' => 'Tugas Persamaan Linear',
                'type' => 'knowledge',
                'number_of_meeting' => 1,
                'scheme' => 'writing_test',
                'day_assessment' => 1,
                'description' => 'Selesaikan 10 soal persamaan linear pada LKS halaman 45-50.',
                'start_time' => $startTime->toDateTimeString(),
                'end_time' => $endTime->toDateTimeString(),
                'is_uploaded' => true,
                'allow_late_collection' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'course_id' => 2,
                'name' => 'Praktikum Pengukuran',
                'type' => 'skill',
                'number_of_meeting' => 0,
                'scheme' => 'practice',
                'day_assessment' => 0,
                'description' => 'Lakukan pengukuran objek di sekitar sekolah dan buat laporan.',
                'start_time' => $startTime->toDateTimeString(),
                'end_time' => $endTime->toDateTimeString(),
                'is_uploaded' => true,
                'allow_late_collection' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],

            // Course 3 - Bahasa Indonesia 
            [
                'course_id' => 3,
                'name' => 'Tugas Analisis Puisi',
                'type' => 'knowledge',
                'number_of_meeting' => 1,
                'scheme' => 'writing_test',
                'day_assessment' => 1,
                'description' => 'Analisis puisi "Aku" karya Chairil Anwar dari segi struktur dan makna.',
                'start_time' => $startTime->toDateTimeString(),
                'end_time' => $endTime->toDateTimeString(),
                'is_uploaded' => true,
                'allow_late_collection' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'course_id' => 3,
                'name' => 'Presentasi Cerpen',
                'type' => 'skill',
                'number_of_meeting' => 0,
                'scheme' => 'practice',
                'day_assessment' => 0,
                'description' => 'Presentasikan cerpen pilihan secara berkelompok.',
                'start_time' => $startTime->toDateTimeString(),
                'end_time' => $endTime->toDateTimeString(),
                'is_uploaded' => true,
                'allow_late_collection' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
