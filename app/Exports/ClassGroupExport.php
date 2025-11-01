<?php

namespace App\Exports;

use App\Models\ClassGroup;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ClassGroupExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        $sheets = [
            new ClassGroupListSheet()
        ];

        // Get all class groups with degree relationship loaded
        $classGroups = ClassGroup::with(['degree', 'major'])
            ->orderBy('created_at', 'DESC')
            ->get();

        // Add student sheet for each class group
        foreach ($classGroups as $classGroup) {
            $sheets[] = new ClassGroupStudentSheet($classGroup);
        }

        return $sheets;
    }
}

