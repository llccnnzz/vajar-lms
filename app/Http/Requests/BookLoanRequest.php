<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookLoanRequest extends FormRequest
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
            'book_id' => 'required|exists:books,id',
            'student_id' => 'required|exists:students,id',
            'loan_date' => 'required|date',
            'due_date' => 'required|date|after:loan_date',
            'notes' => 'nullable|string'
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'book_id.required' => 'Buku harus dipilih',
            'book_id.exists' => 'Buku tidak valid',
            'student_id.required' => 'Siswa harus dipilih',
            'student_id.exists' => 'Siswa tidak valid',
            'loan_date.required' => 'Tanggal peminjaman harus diisi',
            'loan_date.date' => 'Tanggal peminjaman harus berupa tanggal yang valid',
            'due_date.required' => 'Tanggal jatuh tempo harus diisi',
            'due_date.date' => 'Tanggal jatuh tempo harus berupa tanggal yang valid',
            'due_date.after' => 'Tanggal jatuh tempo harus setelah tanggal peminjaman',
            'notes.string' => 'Catatan harus berupa string'
        ];
    }
}
