<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BookCategorySampleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\BookCategory::create([
            'name' => 'Fiksi',
            'description' => 'Buku-buku fiksi dan novel'
        ]);

        \App\Models\BookCategory::create([
            'name' => 'Non-Fiksi',
            'description' => 'Buku-buku non-fiksi dan referensi'
        ]);

        \App\Models\BookCategory::create([
            'name' => 'Pelajaran',
            'description' => 'Buku-buku pelajaran dan akademik'
        ]);

        \App\Models\BookCategory::create([
            'name' => 'Sains',
            'description' => 'Buku-buku sains dan teknologi'
        ]);

        \App\Models\BookCategory::create([
            'name' => 'Sejarah',
            'description' => 'Buku-buku sejarah dan biografi'
        ]);
    }
}
