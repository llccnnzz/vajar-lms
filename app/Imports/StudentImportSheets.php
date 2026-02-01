<?php

namespace App\Imports;

use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentImportSheets implements ToCollection, WithHeadingRow
{
    /**
     * @param Collection $collection
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (isset($row['id_jurusan'])) {
                // Check including soft-deleted records
                $existingStudent = Student::withTrashed()
                    ->where('identity_number', $row['nomor_identitas'])
                    ->first();

                if ($existingStudent) {
                    // Restore if soft-deleted
                    if ($existingStudent->trashed()) {
                        $existingStudent->restore();
                    }

                    // Update student data
                    $existingStudent->update([
                        'major_id' => $row['id_jurusan'],
                        'identity_number' => $row['nomor_identitas'],
                        'name' => $row['nama'],
                        'gender' => ($row['jenis_kelamin_lp'] == 'L') ? 'male' : 'female',
                        'birthplace' => $row['tempat_lahir'],
                        'birthdate' => date('Y-m-d', strtotime($row['tanggal_lahir'])),
                        'email' => $row['email'],
                        'phone_number' => $row['nomor_telepon'],
                        'parent_phone_number' => $row['nomor_telepon_ortu'],
                        'address' => $row['alamat'],
                        'status' => true
                    ]);

                    // Ensure user exists and is active
                    $user = User::withTrashed()
                        ->where(['userable_type' => Student::class, 'userable_id' => $existingStudent->id])
                        ->first();

                    if ($user) {
                        if ($user->trashed()) {
                            $user->restore();
                        }
                        $user->update([
                            'name' => $row['nama'],
                            'email' => $row['email'],
                            'username' => $row['nomor_identitas'],
                            'password' => Hash::make($row['nomor_identitas']),
                            'status' => true
                        ]);
                    } else {
                        // Create user if doesn't exist
                        $user = User::create([
                            'userable_type' => Student::class,
                            'userable_id' => $existingStudent->id,
                            'picture' => 'default.png',
                            'name' => $row['nama'],
                            'email' => $row['email'],
                            'username' => $row['nomor_identitas'],
                            'password' => Hash::make($row['nomor_identitas'])
                        ]);
                        $user->assignRole('Siswa');
                    }
                } else {
                    // Create new student
                    $student = Student::create([
                        'major_id' => $row['id_jurusan'],
                        'uid' => null,
                        'identity_number' => $row['nomor_identitas'],
                        'name' => $row['nama'],
                        'gender' => ($row['jenis_kelamin_lp'] == 'L') ? 'male' : 'female',
                        'birthplace' => $row['tempat_lahir'],
                        'birthdate' => date('Y-m-d', strtotime($row['tanggal_lahir'])),
                        'email' => $row['email'],
                        'phone_number' => $row['nomor_telepon'],
                        'parent_phone_number' => $row['nomor_telepon_ortu'],
                        'picture' => 'default.png',
                        'address' => $row['alamat'],
                    ]);

                    // Create user for new student
                    $user = User::create([
                        'userable_type' => Student::class,
                        'userable_id' => $student->id,
                        'picture' => 'default.png',
                        'name' => $row['nama'],
                        'email' => $row['email'],
                        'username' => $row['nomor_identitas'],
                        'password' => Hash::make($row['nomor_identitas'])
                    ]);
                    $user->assignRole('Siswa');
                }
            }
        }
    }
}
