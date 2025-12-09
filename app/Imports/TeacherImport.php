<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class TeacherImport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Data Guru' => new TeacherImportSheets
        ];
    }
}
