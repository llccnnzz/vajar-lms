<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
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
        $bookId = $this->route('book') ? $this->route('book')->id : null;

        return [
            'book_category_id' => 'required|exists:book_categories,id',
            'isbn' => 'nullable|string|unique:books,isbn,' . $bookId,
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'publication_year' => 'nullable|integer|min:1900|max:' . date('Y'),
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
            'stock_quantity' => 'required|integer|min:0'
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
            'book_category_id.required' => 'Kategori buku harus dipilih',
            'book_category_id.exists' => 'Kategori buku tidak valid',
            'isbn.unique' => 'ISBN sudah digunakan',
            'title.required' => 'Judul buku harus diisi',
            'title.string' => 'Judul buku harus berupa string',
            'title.max' => 'Judul buku maksimal 255 karakter',
            'author.required' => 'Penulis harus diisi',
            'author.string' => 'Penulis harus berupa string',
            'author.max' => 'Penulis maksimal 255 karakter',
            'publisher.string' => 'Penerbit harus berupa string',
            'publisher.max' => 'Penerbit maksimal 255 karakter',
            'publication_year.integer' => 'Tahun terbit harus berupa angka',
            'publication_year.min' => 'Tahun terbit minimal 1900',
            'publication_year.max' => 'Tahun terbit tidak boleh melebihi tahun sekarang',
            'cover_image.image' => 'File harus berupa gambar',
            'cover_image.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif',
            'cover_image.max' => 'Ukuran gambar maksimal 2MB',
            'description.string' => 'Deskripsi harus berupa string',
            'stock_quantity.required' => 'Jumlah stok harus diisi',
            'stock_quantity.integer' => 'Jumlah stok harus berupa angka',
            'stock_quantity.min' => 'Jumlah stok minimal 0'
        ];
    }
}
