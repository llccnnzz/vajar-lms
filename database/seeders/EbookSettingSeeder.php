<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EbookSetting;

class EbookSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create default ebook settings
        EbookSetting::updateOrCreate(
            ['id' => 1],
            [
                'student_access_duration_days' => 7,        // 7 days for students
                'teacher_access_duration_days' => 30,       // 30 days for teachers
                'max_ebooks_per_student' => 5,              // Max 5 ebooks per student
                'max_ebooks_per_teacher' => 10,             // Max 10 ebooks per teacher
                'max_file_size_mb' => 50.00                 // Max 50MB per file
            ]
        );

        $this->command->info('✅ E-Book settings created successfully!');
    }
}
