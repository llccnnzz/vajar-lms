<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'class_group_id' => 'required',
            'teacher_id' => 'required',
            'study_year_id' => 'required',
            'semester' => 'required',
            'number_of_meetings' => 'required|numeric',
            'thumbnail' => 'mimes:png,jpg,jpeg',
            'subject_id' => 'required',
            'status' => 'required|in:open,close',
            'core_competence_knowledge_weight' => 'required|numeric|min:0|max:100',
            'core_competence_skill_weight' => 'required|numeric|min:0|max:100',
            'presence_weight' => 'required|numeric|min:0|max:100',
            'quiz_weight' => 'required|numeric|min:0|max:100',
            'semester_assessment_weight' => 'required|numeric|min:0|max:100',
        ];
    }
}
