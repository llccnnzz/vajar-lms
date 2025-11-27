<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MultipleSubjectClassAttendanceExport implements WithMultipleSheets
{
    protected $courses;
    protected $classGroup;
    protected $year;
    protected $semester;

    public function __construct($courses, $classGroup, $year, $semester)
    {
        $this->courses = $courses;
        $this->classGroup = $classGroup;
        $this->year = $year;
        $this->semester = $semester;
    }

    public function sheets(): array
    {
        $sheets = [];
        $usedNames = [];

        foreach ($this->courses as $course) {
            // Sanitize sheet name (Excel limit: 31 chars, no special chars)
            $sheetName = $this->sanitizeSheetName($course->subject->name, $usedNames);
            $usedNames[] = $sheetName;

            // Create sheet for this course
            $sheets[] = new SingleSubjectAttendanceSheet(
                $course,
                $this->classGroup,
                $this->year,
                $this->semester,
                $sheetName
            );
        }

        return $sheets;
    }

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
