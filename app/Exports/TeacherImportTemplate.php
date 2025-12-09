<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class TeacherImportTemplate implements WithMultipleSheets
{
    public function sheets(): array
    {
        $sheets = [
            new TeacherImportSheets,
            new PositionImportSheets
        ];

        return $sheets;
    }
}
