<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class QuizRequest extends FormRequest
{
    private $routeName;

    public function __construct()
    {
        $this->routeName = request()->route()->getName();
    }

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
            'title' => 'required|string|max:255',
            'quiz_type' => 'required|in:regular,semester',
            'description' => 'nullable|string',
            'time_limit' => 'nullable|integer|min:1',
            'passing_score' => 'required|numeric|min:0|max:100',
            'is_active' => 'boolean',
            'show_result' => 'boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
        ];
    }

    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            if ($this->quiz_type !== 'semester') {
                return;
            }

            $course = $this->route('course');
            $quiz   = $this->route('quiz');

            $exists = $course->quizzes()
                ->where('quiz_type', 'semester')
                ->when($quiz, fn ($q) => $q->whereKeyNot($quiz->id))
                ->exists();

            if ($exists) {
                $validator->errors()->add(
                    'quiz_type',
                    'Sudah ada quiz semester untuk mata pelajaran ini'
                );
            }
        });
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'title.required' => 'Judul quiz harus diisi',
            'title.max' => 'Judul quiz maksimal 255 karakter',
            'quiz_type.required' => 'Tipe quiz harus dipilih',
            'quiz_type.in' => 'Tipe quiz tidak valid',
            'time_limit.integer' => 'Batas waktu harus berupa angka',
            'time_limit.min' => 'Batas waktu minimal 1 menit',
            'max_attempts.required' => 'Maksimal percobaan harus diisi',
            'max_attempts.integer' => 'Maksimal percobaan harus berupa angka',
            'max_attempts.min' => 'Maksimal percobaan minimal 1',
            'passing_score.required' => 'Nilai kelulusan harus diisi',
            'passing_score.numeric' => 'Nilai kelulusan harus berupa angka',
            'passing_score.min' => 'Nilai kelulusan minimal 0',
            'passing_score.max' => 'Nilai kelulusan maksimal 100',
            'start_date.date' => 'Tanggal mulai harus berupa tanggal yang valid',
            'start_date.after_or_equal' => 'Tanggal mulai harus setelah atau sama dengan hari ini',
            'end_date.date' => 'Tanggal selesai harus berupa tanggal yang valid',
            'end_date.after' => 'Tanggal selesai harus setelah tanggal mulai',
        ];
    }
}
