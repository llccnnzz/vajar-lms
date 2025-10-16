<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BookCategory;
use App\Models\Book;
use App\Models\LibrarySetting;

class LibrarySampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create sample book categories
        $categories = [
            ['name' => 'Fiksi', 'description' => 'Buku-buku fiksi'],
            ['name' => 'Non-Fiksi', 'description' => 'Buku-buku non-fiksi'],
            ['name' => 'Pelajaran', 'description' => 'Buku pelajaran'],
            ['name' => 'Referensi', 'description' => 'Buku referensi'],
        ];

        foreach ($categories as $categoryData) {
            BookCategory::firstOrCreate([
                'name' => $categoryData['name']
            ], $categoryData);
        }

        // Create sample books
        $books = [
            [
                'book_category_id' => 1,
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'publisher' => 'Bentang Pustaka',
                'publication_year' => 2005,
                'description' => 'Novel tentang perjuangan anak-anak di Belitung',
                'stock_quantity' => 5,
                'available_quantity' => 5,
            ],
            [
                'book_category_id' => 1,
                'title' => 'Sang Pemimpi',
                'author' => 'Andrea Hirata',
                'publisher' => 'Bentang Pustaka',
                'publication_year' => 2006,
                'description' => 'Kisah perjuangan seorang pemimpi',
                'stock_quantity' => 3,
                'available_quantity' => 3,
            ],
            [
                'book_category_id' => 2,
                'title' => 'Sejarah Indonesia',
                'author' => 'Prof. Dr. Sartono Kartodirdjo',
                'publisher' => 'Gramedia',
                'publication_year' => 2010,
                'description' => 'Buku sejarah Indonesia lengkap',
                'stock_quantity' => 2,
                'available_quantity' => 2,
            ],
            [
                'book_category_id' => 3,
                'title' => 'Matematika SMA Kelas 10',
                'author' => 'Tim Penulis',
                'publisher' => 'Erlangga',
                'publication_year' => 2020,
                'description' => 'Buku pelajaran matematika untuk SMA kelas 10',
                'stock_quantity' => 10,
                'available_quantity' => 10,
            ],
        ];

        foreach ($books as $bookData) {
            Book::firstOrCreate([
                'title' => $bookData['title'],
                'author' => $bookData['author']
            ], $bookData);
        }

        // Ensure library settings exist
        if (LibrarySetting::count() == 0) {
            LibrarySetting::create([
                'loan_duration_days' => 7,
                'max_books_per_student' => 3,
                'max_extensions' => 1,
                'fine_per_day' => 1000
            ]);
        }
    }
}
