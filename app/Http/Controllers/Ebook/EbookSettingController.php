<?php

namespace App\Http\Controllers\Ebook;

use App\Http\Controllers\Controller;
use App\Models\EbookSetting;
use Illuminate\Http\Request;

class EbookSettingController extends Controller
{
    public function index()
    {
        $ebookSetting = EbookSetting::first();

        if (!$ebookSetting) {
            $ebookSetting = EbookSetting::create([
                'student_access_duration_days' => 7,
                'teacher_access_duration_days' => 30,
                'max_ebooks_per_student' => 5,
                'max_ebooks_per_teacher' => 10,
                'max_file_size_mb' => 50.00
            ]);
        }

        $data = [
            'title' => getMenuLabel('pengaturan-ebook'),
            'ebookSetting' => $ebookSetting
        ];

        return view($this->defaultLayout('ebook.setting.index'), $data);
    }

    public function update(Request $request)
    {
        $request->validate([
            'student_access_duration_days' => 'required|integer|min:1|max:90',
            'teacher_access_duration_days' => 'required|integer|min:1|max:365',
            'max_ebooks_per_student' => 'required|integer|min:1|max:20',
            'max_ebooks_per_teacher' => 'required|integer|min:1|max:50',
            'max_file_size_mb' => 'required|numeric|min:1|max:500'
        ], [
            'student_access_duration_days.required' => 'Durasi akses siswa harus diisi',
            'student_access_duration_days.integer' => 'Durasi akses siswa harus berupa angka',
            'student_access_duration_days.min' => 'Durasi akses siswa minimal 1 hari',
            'student_access_duration_days.max' => 'Durasi akses siswa maksimal 90 hari',
            'teacher_access_duration_days.required' => 'Durasi akses guru harus diisi',
            'teacher_access_duration_days.integer' => 'Durasi akses guru harus berupa angka',
            'teacher_access_duration_days.min' => 'Durasi akses guru minimal 1 hari',
            'teacher_access_duration_days.max' => 'Durasi akses guru maksimal 365 hari',
            'max_ebooks_per_student.required' => 'Maksimal e-book per siswa harus diisi',
            'max_ebooks_per_student.integer' => 'Maksimal e-book per siswa harus berupa angka',
            'max_ebooks_per_student.min' => 'Maksimal e-book per siswa minimal 1',
            'max_ebooks_per_student.max' => 'Maksimal e-book per siswa maksimal 20',
            'max_ebooks_per_teacher.required' => 'Maksimal e-book per guru harus diisi',
            'max_ebooks_per_teacher.integer' => 'Maksimal e-book per guru harus berupa angka',
            'max_ebooks_per_teacher.min' => 'Maksimal e-book per guru minimal 1',
            'max_ebooks_per_teacher.max' => 'Maksimal e-book per guru maksimal 50',
            'max_file_size_mb.required' => 'Maksimal ukuran file harus diisi',
            'max_file_size_mb.numeric' => 'Maksimal ukuran file harus berupa angka',
            'max_file_size_mb.min' => 'Maksimal ukuran file minimal 1 MB',
            'max_file_size_mb.max' => 'Maksimal ukuran file maksimal 500 MB'
        ]);

        try {
            $ebookSetting = EbookSetting::first();

            if (!$ebookSetting) {
                $ebookSetting = new EbookSetting();
            }

            $ebookSetting->update([
                'student_access_duration_days' => $request->student_access_duration_days,
                'teacher_access_duration_days' => $request->teacher_access_duration_days,
                'max_ebooks_per_student' => $request->max_ebooks_per_student,
                'max_ebooks_per_teacher' => $request->max_ebooks_per_teacher,
                'max_file_size_mb' => $request->max_file_size_mb
            ]);

            return response()->json(['message' => 'Pengaturan e-book berhasil diperbarui']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }
}
