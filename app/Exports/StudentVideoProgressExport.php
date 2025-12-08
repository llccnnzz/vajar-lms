<?php

namespace App\Exports;

use App\Models\Course;
use App\Models\TeachingMaterial;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentVideoProgressExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle
{
    protected $course;
    protected $teachingMaterial;
    protected $progressData;

    public function __construct(Course $course, TeachingMaterial $teachingMaterial)
    {
        $this->course = $course;
        $this->teachingMaterial = $teachingMaterial;
        $this->progressData = $this->getProgressData();
    }

    public function collection()
    {
        return collect($this->progressData);
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Siswa',
            'Progress (%)',
            'Video Selesai',
            'Total Video',
            'Status',
            'Terakhir Update',
            'Tanggal Export'
        ];
    }

    public function map($student): array
    {
        return [
            $student['no'],
            $student['student_name'],
            $student['progress_percentage'],
            $student['watched_videos'],
            $student['total_videos'],
            $student['status_text'],
            $student['last_activity_formatted'],
            now()->format('d/m/Y H:i')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Header styles
        $sheet->getStyle('A1:H1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '2E86AB']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);

        // Data rows styles
        $sheet->getStyle('A2:H' . (count($this->progressData) + 1))->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'CCCCCC']
                ]
            ]
        ]);

        // Progress column center alignment
        $sheet->getStyle('C2:C' . (count($this->progressData) + 1))->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER
            ]
        ]);

        // Status column center alignment
        $sheet->getStyle('F2:F' . (count($this->progressData) + 1))->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER
            ]
        ]);

        // Auto-fit row height
        foreach (range(1, count($this->progressData) + 1) as $row) {
            $sheet->getRowDimension($row)->setRowHeight(20);
        }
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,   // No
            'B' => 25, // Nama Siswa
            'C' => 12,  // Progress (%)
            'D' => 12,  // Video Selesai
            'E' => 12,  // Total Video
            'F' => 15,  // Status
            'G' => 20,  // Terakhir Update
            'H' => 18,  // Tanggal Export
        ];
    }

    public function title(): string
    {
        return 'Progress Video Course';
    }

    protected function getProgressData()
    {
        // Get all students in this course
        $students = $this->course->classGroup->studentClass()
            ->with(['student.user'])
            ->where('study_year_id', getStudyYear()->id)
            ->get();

        $videoCourseDetails = $this->teachingMaterial->videoCourseDetails()->orderBy('order_index')->get();
        $totalVideos = $videoCourseDetails->count();

        $progressData = [];
        $no = 1;

        foreach ($students as $studentClass) {
            $student = $studentClass->student;
            $studentId = $student->id;

            // Get progress for this student
            $watchedVideos = \App\Models\VideoCourseProgress::where('student_id', $studentId)
                ->where('teaching_material_id', $this->teachingMaterial->id)
                ->where('is_watched', true)
                ->count();

            $progressPercentage = $totalVideos > 0 ? round(($watchedVideos / $totalVideos) * 100, 2) : 0;

            // Get last activity
            $lastActivity = \App\Models\VideoCourseProgress::where('student_id', $studentId)
                ->where('teaching_material_id', $this->teachingMaterial->id)
                ->orderBy('updated_at', 'desc')
                ->first();

            // Determine status
            $status = 'not-started';
            $statusText = 'Belum Mulai';
            if ($progressPercentage == 100) {
                $status = 'completed';
                $statusText = 'Selesai';
            } elseif ($progressPercentage > 0) {
                $status = 'in-progress';
                $statusText = 'Sedang Belajar';
            }

            $progressData[] = [
                'no' => $no++,
                'student_id' => $student->id,
                'student_name' => $student->name,
                'watched_videos' => $watchedVideos,
                'total_videos' => $totalVideos,
                'progress_percentage' => $progressPercentage,
                'status' => $status,
                'status_text' => $statusText,
                'last_activity' => $lastActivity ? $lastActivity->updated_at : null,
                'last_activity_formatted' => $lastActivity ? $lastActivity->updated_at->format('d/m/Y H:i') : 'Belum ada aktivitas'
            ];
        }

        return $progressData;
    }
}
