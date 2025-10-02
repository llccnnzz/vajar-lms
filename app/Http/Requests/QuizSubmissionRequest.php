<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuizSubmissionRequest extends FormRequest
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
            'answers' => 'required|array',
            'answers.*.text' => 'nullable|string',
            'answers.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'answers.*.option_id' => 'nullable|exists:quiz_question_options,id',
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
            'answers.required' => 'Jawaban harus diisi',
            'answers.array' => 'Jawaban harus berupa array',
            'answers.*.text.string' => 'Teks jawaban harus berupa string',
            'answers.*.image.image' => 'File jawaban harus berupa gambar',
            'answers.*.image.mimes' => 'Gambar jawaban harus berformat jpeg, png, jpg, atau gif',
            'answers.*.image.max' => 'Ukuran gambar jawaban maksimal 2MB',
            'answers.*.option_id.exists' => 'Opsi yang dipilih tidak valid',
        ];
    }
}
