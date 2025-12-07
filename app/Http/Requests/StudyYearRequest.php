<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudyYearRequest extends FormRequest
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
            'year' => 'required|numeric|digits:4'
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'year.required' => 'Tahun ajaran wajib diisi.',
            'year.numeric' => 'Tahun ajaran harus berupa angka.',
            'year.digits' => 'Tahun ajaran harus 4 digit angka.'
        ];
    }
}
