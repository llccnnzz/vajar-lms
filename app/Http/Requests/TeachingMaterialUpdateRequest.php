<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TeachingMaterialUpdateRequest extends FormRequest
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
            'type' => 'required',
            'name' => 'required',
            'core_competence_id' => 'required',
            'basic_competence_id' => 'required',
        ];

        // attachment_item is optional on update (nullable if not provided)
        if ($this->hasFile('attachment_item')) {
            $rules['attachment_item'] = array_merge(['nullable'], $this->determineMediaValidationRule());
        } else {
            // For link types, video_course, and other text-based attachments
            $rules['attachment_item'] = 'nullable|string';
        }

        return $rules;
    }

    protected function determineMediaValidationRule()
    {
        switch ($this->type) {
            case 'image':
                return ['mimes:jpg,jpeg,png,bmp,svg,gif', 'max:10000'];
            case 'video':
                return ['file', 'mimetypes:video/mp4,video/3gpp,video/x-matroska,video/webm,video/x-msvideo,video/quicktime,video/x-flv,video/x-ms-wmv,video/avi,application/octet-stream', 'max:512000'];
            case 'audio':
                return ['mimes:mp3,mp4,wav,avi'];
            default:
                return [];
        }
    }
}
