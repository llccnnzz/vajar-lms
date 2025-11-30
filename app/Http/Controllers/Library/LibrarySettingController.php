<?php

namespace App\Http\Controllers\Library;

use App\Http\Controllers\Controller;
use App\Models\LibrarySetting;
use Illuminate\Http\Request;

class LibrarySettingController extends Controller
{
    public function index()
    {
        $librarySetting = LibrarySetting::first();

        if (!$librarySetting) {
            $librarySetting = LibrarySetting::create([
                'loan_duration_days' => 7,
                'max_books_per_student' => 3,
                'max_extensions' => 1,
                'fine_per_day' => 1000
            ]);
        }

        $data = [
            'title' => getMenuLabel('pengaturan-library'),
            'librarySetting' => $librarySetting
        ];

        return view($this->defaultLayout('library.setting.index'), $data);
    }

    public function update(Request $request)
    {
        $request->validate([
            'loan_duration_days' => 'required|integer|min:1|max:30',
            'max_books_per_student' => 'required|integer|min:1|max:10',
            'max_extensions' => 'required|integer|min:0|max:5',
            'fine_per_day' => 'required|numeric|min:0'
        ], [
            'loan_duration_days.required' => 'Durasi peminjaman harus diisi',
            'loan_duration_days.integer' => 'Durasi peminjaman harus berupa angka',
            'loan_duration_days.min' => 'Durasi peminjaman minimal 1 hari',
            'loan_duration_days.max' => 'Durasi peminjaman maksimal 30 hari',
            'max_books_per_student.required' => 'Maksimal buku per siswa harus diisi',
            'max_books_per_student.integer' => 'Maksimal buku per siswa harus berupa angka',
            'max_books_per_student.min' => 'Maksimal buku per siswa minimal 1',
            'max_books_per_student.max' => 'Maksimal buku per siswa maksimal 10',
            'max_extensions.required' => 'Maksimal perpanjangan harus diisi',
            'max_extensions.integer' => 'Maksimal perpanjangan harus berupa angka',
            'max_extensions.min' => 'Maksimal perpanjangan minimal 0',
            'max_extensions.max' => 'Maksimal perpanjangan maksimal 5',
            'fine_per_day.required' => 'Denda per hari harus diisi',
            'fine_per_day.numeric' => 'Denda per hari harus berupa angka',
            'fine_per_day.min' => 'Denda per hari minimal 0'
        ]);

        try {
            $librarySetting = LibrarySetting::first();

            if (!$librarySetting) {
                $librarySetting = new LibrarySetting();
            }

            $librarySetting->update([
                'loan_duration_days' => $request->loan_duration_days,
                'max_books_per_student' => $request->max_books_per_student,
                'max_extensions' => $request->max_extensions,
                'fine_per_day' => $request->fine_per_day
            ]);

            return response()->json(['message' => 'Data telah diperbarui']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }
}
