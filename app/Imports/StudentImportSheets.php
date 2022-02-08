<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StudentImportSheets implements ToCollection, WithHeadingRow
{
    /**
     * @param Collection $collection
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $student = Student::create([
                'major_id' => $row->id_jurusan,
                'uid' => Str::random(30),
                'identity_number' => $row->nomor_identitas,
                'name' => $row->nama,
                'gender' => ($row->jenis_kelamin_l_p == 'L') ? 'male' : 'female',
                'birthplace' => $row->tempat_lahir,
                'birthdate' => $row->tanggal_lahir,
                'email' => $row->email,
                'phone_number' => $row->nomor_telepon,
                'parent_phone_number' => $row->nomor_telepon_ortu,
                'picture' => 'default.png',
                'address' => $row->alamat,
            ]);

            User::create([
                'userable_type' => Student::class,
                'userable_id' => $student->id,
                'picture' => 'default.png',
                'name' => $row->nama,
                'email' => $row->email,
                'username' => $row->nomor_identitas,
                'password' => Hash::make($row->nomor_identitas)
            ]);
        }
    }
}
