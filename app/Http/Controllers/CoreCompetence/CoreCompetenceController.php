<?php

namespace App\Http\Controllers\CoreCompetence;

use App\Http\Controllers\Controller;
use App\Models\CoreCompetence;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class CoreCompetenceController extends Controller
{
    /**
     * Get Basic Competences by Core Competence ID
     *
     * @param CoreCompetence $coreCompetence
     * @return \Illuminate\Http\JsonResponse
     */
    public function getBasicCompetences(CoreCompetence $coreCompetence)
    {
        try {
            $basicCompetences = $coreCompetence->basicCompetence()
                ->select(['id', 'code', 'name'])
                ->get();

            return response()->json([
                'status' => 'success',
                'data' => $basicCompetences
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengambil data Kompetensi Dasar: ' . $e->getMessage()
            ], 500);
        }
    }
}
