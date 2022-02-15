<?php

namespace App\Http\Controllers\KnowledgeAssignment;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class KnowledgeAssignmentController extends Controller
{
    
    public function index()
    {
        $data = [
            'title' => 'Daftar Tugas Pengetahuan',
            'mods' => 'knowledge_assignment',
            'assignments' => Assignment::with(['knowledge_assessment' => function($q){
                $q->where('student_id', getInfoLogin()->userable_id);
            }])->whereIsUploaded(true)->get(),
        ];

        return view($this->defaultLayout('knowledge-assignment.index'), $data);
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:pdf,doc,docx,xlx,xlsx,jpg,png,jpeg,ppt'
        ]);

        try {
            

            return response()->json([
                'message' => 'Data telah diupload'
            ]);
        } catch (Exception $e){
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ], 500);
        }
    }

}
