<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class EbookImportTemplate implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new EbookTemplateSheet(),
            new EbookCategoryReferenceSheet(),
        ];
    }
}
