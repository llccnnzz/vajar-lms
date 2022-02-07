<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithConditionalSheets;

class StudentImports implements WithMultipleSheets
{
    use WithConditionalSheets;

    /**
    * @param Collection $collection
    */
    public function conditionalSheets() : array 
    {
        return [
            'Siswa' => New StudentImportSheets
        ];
    }
}
