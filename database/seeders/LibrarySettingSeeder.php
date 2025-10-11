<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LibrarySettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\LibrarySetting::create([
            'loan_duration_days' => 7,
            'max_books_per_student' => 3,
            'max_extensions' => 1,
            'fine_per_day' => 1000
        ]);
    }
}
