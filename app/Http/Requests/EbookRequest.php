<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EbookRequest extends FormRequest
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
            'ebook_category_id' => 'required|exists:ebook_categories,id',
            'isbn' => 'nullable|string|max:50',
            'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'publication_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'total_pages' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
        ];

        // Ebook file is required for create, optional for update (PDF only)
        // Check if this is update by checking route parameter 'ebook'
        if ($this->route('ebook')) {
            // Update mode - file is optional
            $rules['ebook_file'] = 'nullable|file|mimes:pdf|max:51200'; // 50MB
        } else {
            // Create mode - file is required
            $rules['ebook_file'] = 'required|file|mimes:pdf|max:51200'; // 50MB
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
            'ebook_category_id.required' => 'Kategori e-book harus dipilih',
            'ebook_category_id.exists' => 'Kategori e-book tidak valid',
            'isbn.max' => 'ISBN maksimal 50 karakter',
            'title.required' => 'Judul e-book harus diisi',
            'title.max' => 'Judul e-book maksimal 255 karakter',
            'author.required' => 'Penulis harus diisi',
            'author.max' => 'Penulis maksimal 255 karakter',
            'publisher.required' => 'Penerbit harus diisi',
            'publisher.max' => 'Penerbit maksimal 255 karakter',
            'publication_year.required' => 'Tahun terbit harus diisi',
            'publication_year.integer' => 'Tahun terbit harus berupa angka',
            'publication_year.min' => 'Tahun terbit minimal 1900',
            'publication_year.max' => 'Tahun terbit tidak valid',
            'cover_image.image' => 'Cover harus berupa gambar',
            'cover_image.mimes' => 'Cover harus berformat: jpeg, png, jpg, gif',
            'cover_image.max' => 'Ukuran cover maksimal 5MB',
            'ebook_file.required' => 'File e-book harus diupload',
            'ebook_file.file' => 'File e-book tidak valid',
            'ebook_file.mimes' => 'File e-book harus berformat PDF',
            'ebook_file.max' => 'Ukuran file e-book maksimal 50MB'
        ];
    }
}
