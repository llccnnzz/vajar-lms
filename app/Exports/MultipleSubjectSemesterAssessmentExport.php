<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MultipleSubjectSemesterAssessmentExport implements WithMultipleSheets
{
    protected $courses;
    protected $studyYear;
    protected $semester;
    protected $students;
    protected $calculationService;

    public function __construct($courses, $studyYear, $semester, $students, $calculationService)
    {
        $this->courses = $courses;
        $this->studyYear = $studyYear;
        $this->semester = $semester;
        $this->students = $students;
        $this->calculationService = $calculationService;
    }

    public function sheets(): array
    {
        $sheets = [];
        $usedNames = [];

        foreach ($this->courses as $course) {
            // Sanitize sheet name (Excel limit: 31 chars, no special chars)
            $sheetName = $this->sanitizeSheetName($course->subject->name, $usedNames);
            $usedNames[] = $sheetName;

            // Create sheet for this subject
            $sheets[] = new SingleSubjectSemesterAssessmentSheet(
                $course,
                $this->studyYear,
                $this->semester,
                $this->students,
                $this->calculationService,
                $sheetName
            );
        }

        return $sheets;
    }

    protected function sanitizeSheetName($name, $usedNames)
    {
        // Remove invalid characters: \ / ? * [ ]
        $sanitized = preg_replace('/[\/\\\?\*\[\]]/', '', $name);
        
        // Remove extra spaces
        $sanitized = preg_replace('/\s+/', ' ', trim($sanitized));
        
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
