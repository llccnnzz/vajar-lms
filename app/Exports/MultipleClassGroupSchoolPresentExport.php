<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MultipleClassGroupSchoolPresentExport implements WithMultipleSheets
{
    protected $classGroups;
    protected $year;
    protected $month;

    public function __construct($classGroups, $year, $month)
    {
        $this->classGroups = $classGroups;
        $this->year = $year;
        $this->month = $month;
    }

    /**
     * Generate multiple sheets - one per class group
     *
     * @return array
     */
    public function sheets(): array
    {
        $sheets = [];
        $usedNames = [];

        foreach ($this->classGroups as $classGroup) {
            // Sanitize sheet name (Excel limit: 31 chars, no special chars)
            $sheetName = $this->sanitizeSheetName($classGroup->degree->degree . ' ' . $classGroup->name, $usedNames);
            $usedNames[] = $sheetName;

            // Create sheet for this class group
            $sheets[] = new SingleClassGroupSchoolPresentSheet(
                $classGroup,
                $this->year,
                $this->month,
                $sheetName
            );
        }

        return $sheets;
    }

    /**
     * Sanitize sheet name for Excel compatibility
     *
     * @param string $name
     * @param array $usedNames
     * @return string
     */
    protected function sanitizeSheetName($name, $usedNames)
    {
        // Remove invalid characters: \ / ? * [ ]
        $sanitized = preg_replace('/[\\/\\\\\\?\\*\\[\\]]/', '', $name);
        
        // Remove extra spaces
        $sanitized = preg_replace('/\\s+/', ' ', trim($sanitized));
        
        // Limit to 31 characters (Excel limit)
        if (strlen($sanitized) > 31) {
            $sanitized = substr($sanitized, 0, 31);
        }
        
        // Ensure uniqueness
        if (in_array($sanitized, $usedNames)) {
            $counter = 1;
            $baseName = substr($sanitized, 0, 28); // Leave room for " (X)"
            
            while (in_array($baseName . " ($counter)", $usedNames)) {
                $counter++;
            }
            
            $sanitized = $baseName . " ($counter)";
        }
        
        return $sanitized;
    }
}
