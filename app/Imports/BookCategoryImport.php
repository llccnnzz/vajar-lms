<?php

namespace App\Imports;

use App\Models\BookCategory;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class BookCategoryImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Heading "Nama" => key 'nama', "Deskripsi" => 'deskripsi'
            $name = trim((string) ($row['nama'] ?? ''));
            if ($name === '') {
                continue;
            }

            BookCategory::updateOrCreate(
                ['name' => $name],
                ['description' => $row['deskripsi'] ?? null]
            );
        }
    }
}


