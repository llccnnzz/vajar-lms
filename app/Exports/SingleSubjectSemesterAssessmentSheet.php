<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SingleSubjectSemesterAssessmentSheet implements FromView, ShouldAutoSize, WithStyles, WithTitle, WithColumnWidths
{
    protected $course;
    protected $studyYear;
    protected $semester;
    protected $students;
    protected $calculationService;
    protected $sheetName;

    public function __construct($course, $studyYear, $semester, $students, $calculationService, $sheetName)
    {
        $this->course = $course;
        $this->studyYear = $studyYear;
        $this->semester = $semester;
        $this->students = $students;
        $this->calculationService = $calculationService;
        $this->sheetName = $sheetName;
    }

    public function view(): View
    {
        // Calculate scores for each student for this specific course
        $data = $this->students->map(function ($student) {
            $calculation = $this->calculationService->calculateFinalScore(
                $this->course,
                $student,
                $this->studyYear,
                $this->semester
            );
            
            return (object) [
                'student' => $student,
                'score' => $calculation['final_score'],
                'calculation' => $calculation
            ];
        });

        return view('assessment.semester_assessment.exports.excel', [
            'data' => $data,
            'studyYear' => $this->studyYear,
            'semester' => $this->semester,
            'course' => $this->course
        ]);
    }

    public function title(): string
    {
        return $this->sheetName;
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:D1');
        $sheet->mergeCells('A2:D2');
        $sheet->mergeCells('A3:D3');
    }
    
    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 20,
            'C' => 30,
            'D' => 15
        ];
    }
}
