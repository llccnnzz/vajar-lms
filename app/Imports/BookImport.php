<?php

namespace App\Imports;

use App\Models\Book;
use App\Models\BookCategory;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BookImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Heading WithHeadingRow akan menjadi snake_case dari judul kolom
            // contoh: "ID Kategori" => 'id_kategori'
            $categoryId = $row['id_kategori'] ?? null;
            if ($categoryId === null || $categoryId === '') {
                // Skip jika tidak ada ID kategori
                continue;
            }
            $categoryId = (int) $categoryId;
            if ($categoryId <= 0 || !BookCategory::where('id', $categoryId)->exists()) {
                // Skip jika ID kategori tidak valid/tidak ditemukan
                continue;
            }

            $isbn = $row['isbn'] ?? null;
            $payload = [
                'book_category_id' => $categoryId,
                'title' => (string) ($row['judul'] ?? ''),
                'author' => (string) ($row['penulis'] ?? ''),
                'publisher' => $row['penerbit'] ?? null,
                'publication_year' => $row['tahun_terbit'] !== null && $row['tahun_terbit'] !== '' ? (int) $row['tahun_terbit'] : null,
                'description' => $row['deskripsi'] ?? null,
                'stock_quantity' => (int) ($row['stok'] ?? 0),
            ];

            if ($isbn) {
                $book = Book::updateOrCreate(
                    ['isbn' => (string) $isbn],
                    $payload
                );
                if ($book->wasRecentlyCreated && ($book->available_quantity === null || $book->available_quantity === 0)) {
                    $book->available_quantity = $book->stock_quantity;
                    $book->save();
                }
            } else {
                $book = Book::create(array_merge($payload, [
                    'isbn' => null,
                    'available_quantity' => (int) ($row['stok'] ?? 0),
                ]));
            }
        }
    }
}


