<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuizQuestionRequest extends FormRequest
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
        $rules = [
            'question_text' => 'nullable|string',
            'question_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'question_type' => 'required|in:multiple_choice,multiple_select,essay',
            'points' => 'required|numeric|min:0.01',
            'order_index' => 'integer|min:0',
            'is_active' => 'boolean',
        ];

        // Add validation for options based on question type
        if (in_array($this->question_type, ['multiple_choice', 'multiple_select'])) {
            $rules['options'] = 'required|array|min:2';
            $rules['options.*.text'] = 'required|string';
            $rules['options.*.image'] = 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048';
            $rules['options.*.is_correct'] = 'boolean';
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'question_text.string' => 'Teks pertanyaan harus berupa string',
            'question_image.image' => 'File harus berupa gambar',
            'question_image.mimes' => 'Gambar harus berformat jpeg, png, jpg, atau gif',
            'question_image.max' => 'Ukuran gambar maksimal 2MB',
            'question_type.required' => 'Tipe pertanyaan harus diisi',
            'question_type.in' => 'Tipe pertanyaan harus berupa Pilihan Ganda, Pilihan Ganda Asosisasi, atau Esai',
            'points.required' => 'Nilai poin harus diisi',
            'points.numeric' => 'Nilai poin harus berupa angka',
            'points.min' => 'Nilai poin minimal 0.01',
            'order_index.integer' => 'Urutan harus berupa angka',
            'order_index.min' => 'Urutan minimal 0',
            'options.required' => 'Opsi jawaban harus diisi untuk tipe multiple choice',
            'options.array' => 'Opsi jawaban harus berupa array',
            'options.min' => 'Minimal 2 opsi jawaban',
            'options.*.text.required' => 'Teks opsi harus diisi',
            'options.*.text.string' => 'Teks opsi harus berupa string',
            'options.*.image.image' => 'File opsi harus berupa gambar',
            'options.*.image.mimes' => 'Gambar opsi harus berformat jpeg, png, jpg, atau gif',
            'options.*.image.max' => 'Ukuran gambar opsi maksimal 2MB',
        ];
    }
}
