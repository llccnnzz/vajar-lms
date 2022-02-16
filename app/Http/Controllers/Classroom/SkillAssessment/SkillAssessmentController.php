<?php

namespace App\Http\Controllers\Classroom\SkillAssessment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SkillAssessmentController extends Controller
{
    
    public function index()
    {
        $data = [
            'title' => 'Penilaian Keterampilan',
            'mods' => 'skill_assessment'
        ];

        return view($this->defaultLayout('classroom.skill-assessment.index'), $data);
    }

}
