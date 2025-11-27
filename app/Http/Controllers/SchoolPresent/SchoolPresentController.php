<?php

namespace App\Http\Controllers\SchoolPresent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClassGroup;
use App\Models\Student;
use App\Models\StudyYear;
use Vinkla\Hashids\Facades\Hashids;
use App\Exports\SchoolPresentExport;
use App\Exports\MultipleClassGroupSchoolPresentExport;
use Excel;
use PDF;

class SchoolPresentController extends Controller
{

    public function index()
    {
        $data = [
            'title' => 'Presensi Sekolah',
            'mods' => 'school_present',
            'studyYear' => StudyYear::all(),
            'classGroup' => ClassGroup::all()
        ];

        return view($this->defaultLayout('school-present.index'), $data);
    }

    public function getData($year, $month, $classGroup)
    {
        if (\Request::ajax()) {
            $data = [
                'studyYear' => StudyYear::find(Hashids::decode($year)[0]),
                'month' => $month,
                'students' => Student::whereHas('studentClass', function ($q) use ($year, $classGroup) {
                    $q->where(['class_group_id' => Hashids::decode($classGroup)[0], 'study_year_id' => Hashids::decode($year)[0]]);
                })->with(['attendance' => function ($q) use ($month) {
                    $q->whereMonth('date', $month);
                }])->get()
            ];

            return view('school-present.view-present', $data);
        } else {
            abort(403);
        }
    }

    public function printPdf($year, $month, $classGroup)
    {
        $data = [
            'title' => 'Cetak Presensi Sekolah',
            'students' => Student::whereHas('studentClass', function ($q) use ($year, $classGroup) {
                $q->where(['class_group_id' => Hashids::decode($classGroup)[0], 'study_year_id' => Hashids::decode($year)[0]]);
            })->with(['attendance' => function ($q) use ($month) {
                $q->whereMonth('date', $month);
            }])->get(),
            'studyYear' => StudyYear::find(Hashids::decode($year)[0]),
            'classGroup' => ClassGroup::find(Hashids::decode($classGroup)[0]),
            'month' => $month
        ];

        $customPaper = array(0, 0, 612.283, 790.866);
        $pdf = PDF::loadview('school-present.print-pdf', $data)->setPaper($customPaper, 'landscape');
        return $pdf->stream();
    }

    public function printExcel($year, $month, $classGroup)
    {
        $monthArray = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];
        $studyYear = StudyYear::find(Hashids::decode($year)[0]);
        $classGroup = ClassGroup::find(Hashids::decode($classGroup)[0]);

        $filename = 'Presensi Sekolah Kelas (' . $classGroup->degree->degree . ')  ' . $classGroup->name . ' Tahun Ajaran ' . $studyYear->year . '-' . ($studyYear->year + 1) . ' Bulan ' . $monthArray[$month] . '.xlsx';
        return Excel::download(new SchoolPresentExport($studyYear->hashid, $month, $classGroup->hashid), $filename);
    }

    /**
     * Get available class groups for export selection
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAvailableClassGroups(Request $request)
    {
        try {
            if (!$request->has(['year', 'month'])) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Missing required parameters',
                    'data' => []
                ], 400);
            }

            $yearId = Hashids::decode($request->year)[0];
            
            // Get class groups that have students in this study year
            $classGroups = ClassGroup::whereHas('studentClass', function($q) use ($yearId) {
                $q->where('study_year_id', $yearId);
            })
            ->with('degree')
            ->orderBy('id')
            ->get();
            
            return response()->json([
                'status' => 'success',
                'data' => $classGroups,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    /**
     * Export multiple class groups (handle both Excel and PDF)
     *
     * @param Request $request
     * @return mixed
     */
    public function export(Request $request)
    {
        // Multiple class groups selected
        if ($request->has('classGroups') && is_array($request->classGroups) && count($request->classGroups) > 0) {
            if ($request->type == 'pdf') {
                return $this->exportMultipleClassGroupsPdf($request);
            }
            return $this->exportMultipleClassGroupsExcel($request);
        }

        // No class groups selected
        return redirect()->route('admin.school-present')
            ->with('error', 'Silakan pilih minimal 1 kelas');
    }

    /**
     * Export multiple class groups to Excel with multiple sheets
     *
     * @param Request $request
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    protected function exportMultipleClassGroupsExcel(Request $request)
    {
        try {
            $yearId = Hashids::decode($request->year)[0];
            $studyYear = StudyYear::where('id', $yearId)->first();
            
            if (!$studyYear) {
                return redirect()->route('admin.school-present')
                    ->with('error', 'Tahun ajaran tidak ditemukan');
            }
            
            // Decode class group IDs
            $classGroupIds = array_map(function($hashid) {
                return Hashids::decode($hashid)[0];
            }, $request->classGroups);
            
            // Get class groups with relations
            $classGroups = ClassGroup::whereIn('id', $classGroupIds)
                ->with('degree')
                ->get();
            
            if ($classGroups->isEmpty()) {
                return redirect()->route('admin.school-present')
                    ->with('error', 'Kelas tidak ditemukan');
            }
            
            // Month name
            $monthArray = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];
            
            // Generate filename
            $monthName = $monthArray[$request->month];
            $filename = "Presensi_Sekolah_Bulan_{$monthName}_TA_{$studyYear->year}.xlsx";
            
            // Create multi-sheet export
            return Excel::download(
                new MultipleClassGroupSchoolPresentExport($classGroups, $request->year, $request->month),
                $filename
            );
            
        } catch (\Exception $e) {
            return redirect()->route('admin.school-present')
                ->with('error', 'Gagal export: ' . $e->getMessage());
        }
    }

    /**
     * Export multiple class groups to PDF with sequential pages
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    protected function exportMultipleClassGroupsPdf(Request $request)
    {
        try {
            $yearId = Hashids::decode($request->year)[0];
            $studyYear = StudyYear::where('id', $yearId)->first();
            
            if (!$studyYear) {
                return redirect()->route('admin.school-present')
                    ->with('error', 'Tahun ajaran tidak ditemukan');
            }
            
            // Decode class group IDs
            $classGroupIds = array_map(function($hashid) {
                return Hashids::decode($hashid)[0];
            }, $request->classGroups);
            
            // Get class groups with relations
            $classGroups = ClassGroup::whereIn('id', $classGroupIds)
                ->with('degree')
                ->get();
            
            if ($classGroups->isEmpty()) {
                return redirect()->route('admin.school-present')
                    ->with('error', 'Kelas tidak ditemukan');
            }
            
            // Prepare data for each class group
            $classGroupsData = [];
            foreach ($classGroups as $classGroup) {
                $students = Student::whereHas('studentClass', function ($q) use ($classGroup, $yearId) {
                    $q->where(['class_group_id' => $classGroup->id, 'study_year_id' => $yearId]);
                })->with(['attendance' => function ($q) use ($request) {
                    $q->whereMonth('date', $request->month);
                }])->get();
                
                // Calculate days in month
                $daysInMonth = date('t', strtotime($studyYear->year .'-'. str_pad($request->month, 2, 0, STR_PAD_LEFT) .'-01'));
                
                $classGroupsData[] = [
                    'classGroup' => $classGroup,
                    'students' => $students,
                    'daysInMonth' => $daysInMonth
                ];
            }
            
            // Month name
            $monthArray = [
                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
            ];
            
            // Generate filename
            $monthName = $monthArray[$request->month];
            $filename = "Presensi_Sekolah_Bulan_{$monthName}_TA_{$studyYear->year}.pdf";
            
            // Generate PDF with all class groups (landscape)
            $customPaper = array(0, 0, 612.283, 790.866);
            $pdf = PDF::loadView('school-present.print-pdf-multiple', [
                'classGroupsData' => $classGroupsData,
                'studyYear' => $studyYear,
                'month' => $request->month
            ])->setPaper($customPaper, 'landscape');
            
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            return redirect()->route('admin.school-present')
                ->with('error', 'Gagal export PDF: ' . $e->getMessage());
        }
    }
}
