<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BookSampleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = \App\Models\BookCategory::all();

        \App\Models\Book::create([
            'book_category_id' => $categories->where('name', 'Fiksi')->first()->id,
            'isbn' => '978-602-123456-7',
            'title' => 'Laskar Pelangi',
            'author' => 'Andrea Hirata',
            'publisher' => 'Bentang Pustaka',
            'publication_year' => 2005,
            'description' => 'Novel tentang perjuangan anak-anak di Belitung',
            'stock_quantity' => 5,
            'available_quantity' => 5
        ]);

        \App\Models\Book::create([
            'book_category_id' => $categories->where('name', 'Pelajaran')->first()->id,
            'isbn' => '978-602-123456-8',
            'title' => 'Matematika SMA Kelas 10',
            'author' => 'Dr. Budi Santoso',
            'publisher' => 'Erlangga',
            'publication_year' => 2023,
            'description' => 'Buku pelajaran matematika untuk SMA kelas 10',
            'stock_quantity' => 10,
            'available_quantity' => 10
        ]);

        \App\Models\Book::create([
            'book_category_id' => $categories->where('name', 'Sains')->first()->id,
            'isbn' => '978-602-123456-9',
            'title' => 'Fisika Dasar',
            'author' => 'Prof. Dr. Ahmad Wijaya',
            'publisher' => 'Gramedia',
            'publication_year' => 2022,
            'description' => 'Buku referensi fisika dasar untuk mahasiswa',
            'stock_quantity' => 3,
            'available_quantity' => 3
        ]);

        \App\Models\Book::create([
            'book_category_id' => $categories->where('name', 'Sejarah')->first()->id,
            'isbn' => '978-602-123456-0',
            'title' => 'Sejarah Indonesia',
            'author' => 'Dr. Siti Rahayu',
            'publisher' => 'Kompas',
            'publication_year' => 2021,
            'description' => 'Buku sejarah Indonesia dari masa pra-kemerdekaan hingga sekarang',
            'stock_quantity' => 7,
            'available_quantity' => 7
        ]);

        \App\Models\Book::create([
            'book_category_id' => $categories->where('name', 'Non-Fiksi')->first()->id,
            'isbn' => '978-602-123456-1',
            'title' => 'Cara Sukses Berbisnis',
            'author' => 'Bambang Hartono',
            'publisher' => 'Elex Media',
            'publication_year' => 2023,
            'description' => 'Panduan lengkap untuk memulai dan mengembangkan bisnis',
            'stock_quantity' => 4,
            'available_quantity' => 4
        ]);
    }
}
