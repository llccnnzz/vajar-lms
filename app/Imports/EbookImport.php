<?php

namespace App\Imports;

use App\Models\Ebook;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class EbookImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        return new Ebook([
            'ebook_category_id' => $row['ebook_category_id'],
            'isbn' => $row['isbn'] ?? null,
            'title' => $row['title'],
            'author' => $row['author'] ?? null,
            'publisher' => $row['publisher'] ?? null,
            'publication_year' => $row['publication_year'] ?? null,
            'description' => $row['description'] ?? null,
            // Note: file_path, file_format, file_size, total_pages will be null
            // Admin must upload files manually after import
        ]);
    }

    public function rules(): array
    {
        return [
            'ebook_category_id' => 'required|exists:ebook_categories,id',
            'isbn' => 'nullable|string|max:20',
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'publication_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'description' => 'nullable|string',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'ebook_category_id.required' => 'Kategori e-book harus diisi',
            'ebook_category_id.exists' => 'Kategori e-book tidak valid',
            'title.required' => 'Judul e-book harus diisi',
            'title.max' => 'Judul e-book maksimal 255 karakter',
            'publication_year.integer' => 'Tahun publikasi harus berupa angka',
            'publication_year.min' => 'Tahun publikasi minimal 1900',
            'publication_year.max' => 'Tahun publikasi tidak valid',
        ];
    }
}
