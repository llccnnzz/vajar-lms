<?php

namespace App\Http\Controllers\Classroom\TeachingMaterial;

use App\Http\Controllers\Controller;
use App\Models\CoreCompetence;
use App\Models\Course;
use Illuminate\Http\Request;

class TeachingMaterialController extends Controller
{
    public function index(Course $course)
    {
        $data = [
            'title' => 'Bahan Ajar',
            'mods' => 'teaching_material',
            'action' => route('classroom.teaching-materials.store', $course->id),
            'coreCompetences' => CoreCompetence::all()
        ];
        return view($this->defaultLayout('classroom.teaching_material.index'), $data);
    }
}
