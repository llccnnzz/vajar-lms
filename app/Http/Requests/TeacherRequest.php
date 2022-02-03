<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TeacherRequest extends FormRequest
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
            'identity_number' => 'required',
            'name' => 'required',
            'gender' => 'required',
            'phone_number' => 'required',
            'email' => 'required',
            'birthplace' => 'required',
            'birthdate' => 'required',
            'address' => 'required',
            'year_of_entry' => 'required',
            'picture' => 'mimes:png,jpg,jpeg',
            'status' => 'required',
            'last_education' => 'required',
        ];
    }
}
