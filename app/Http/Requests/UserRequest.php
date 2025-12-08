<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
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
        // For update route, only validate editable fields
        if ($this->routeName == 'users.update') {
            return [
                'name' => 'required',
                'email' => [
                    'required',
                    'email',
                    Rule::unique('users', 'email')->ignoreModel($this->user)
                ],
                'username' => [
                    'required',
                    Rule::unique('users', 'username')->ignoreModel($this->user)
                ],
                'is_active' => 'required|in:0,1',
            ];
        }

        // For store route
        return [
            'name' => 'required',
            'email' => [
                'required',
                'email',
                'unique:users,email'
            ],
            'username' => [
                'required',
                'unique:users,username'
            ],
            'password' => 'required',
            'confirm_password' => [
                'required',
                'required_with:password',
                'same:password',
            ],
            'role' => 'required|in:Administrator',
            'file' => 'mimes:jpg,jpeg,png'
        ];
    }
}
