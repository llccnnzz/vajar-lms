<?php

namespace App\Imports;

use App\Models\Teacher;
use App\Models\User;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Validators\Failure;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Spatie\Permission\Models\Role;

class TeacherImportSheets implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, SkipsOnFailure
{
    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            Log::warning('Import row skipped', [
                'row' => $failure->row(),
                'attribute' => $failure->attribute(),
                'errors' => $failure->errors(),
                'values' => $failure->values()
            ]);
        }
    }

    public function model(array $row)
    {
        if (empty($row['nuptk_nik']) || empty($row['nama_lengkap_gelar']) || empty($row['email'])) {
            return null;
        }
        
        $nuptk = trim($row['nuptk_nik']);
        if (preg_match('/^(Instruksi|Cara|Catatan|[0-9]+\.|Gunakan|NUPTK|NIK)/i', $nuptk)) {
            return null;
        }
        
        if (!is_numeric($row['nuptk_nik'])) {
            return null;
        }

        try {
            $gender = match(strtolower(trim($row['jenis_kelamin_lp'] ?? ''))) {
                'l','laki-laki','pria','male' => 'male',
                'p','perempuan','wanita','female' => 'female',
                default => 'other'
            };

            $birthdate = null;
            if (!empty($row['tanggal_lahir'])) {
                try {
                    $birthdate = is_numeric($row['tanggal_lahir']) 
                        ? Carbon::instance(Date::excelToDateTimeObject($row['tanggal_lahir'])) 
                        : Carbon::parse($row['tanggal_lahir']);
                } catch (Exception $e) {
                    Log::warning('==Failed to parse birthdate: ' . $e->getMessage());
                }
            }

            $teacher = Teacher::updateOrCreate(
                ['identity_number' => $row['nuptk_nik']],
                [
                    'position_id'     => $row['id_jabatan'] ?? null,
                    'name'            => $row['nama_lengkap_gelar'],
                    'gender'          => $gender,
                    'phone_number'    => $row['nomor_telepon'] ?? null,
                    'email'           => $row['email'],
                    'birthplace'      => $row['tempat_lahir'] ?? null,
                    'birthdate'       => $birthdate ? $birthdate->format('Y-m-d') : null,
                    'address'         => $row['alamat'] ?? null,
                    'year_of_entry'   => $row['tahun_masuk'] ?? null,
                    'last_education'  => $row['pendidikan_terakhir'] ?? null,
                ]
            );

            $user = User::updateOrCreate(
                [
                    'userable_type' => Teacher::class, 
                    'userable_id' => $teacher->id
                ],
                [
                    'name'     => $row['nama_lengkap_gelar'],
                    'email'    => $row['email'],
                    'username' => $teacher->identity_number,
                    'password' => Hash::make($teacher->identity_number),
                ]
            );

            // Ensure imported teacher gets the Guru role
            $guruRole = Role::firstOrCreate(['name' => 'Guru'], ['guard_name' => 'web']);
            if (! $user->hasRole($guruRole)) {
                $user->syncRoles([$guruRole]);
            }

            return $teacher;
        } catch (Exception $e) {
            Log::error('==Error importing teacher', [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'nuptk' => $row['nuptk_nik'] ?? null
            ]);
            return null;
        }
    }

    public function rules(): array {
        return [
            'nuptk_nik' => 'required',
            'nama_lengkap_gelar' => 'required',
            'jenis_kelamin_lp' => 'required|string|in:L,P,l,p,Laki-Laki,Perempuan,Pria,Wanita,laki-laki,perempuan,pria,wanita,male,female,Male,Female',
            'email' => 'required|email',
            'nomor_telepon' => 'nullable',
            'tempat_lahir' => 'nullable',
            'tanggal_lahir' => 'nullable',
            'tahun_masuk' => 'nullable|digits:4',
            'pendidikan_terakhir' => 'nullable',
            'alamat' => 'nullable',
            'id_jabatan' => 'nullable|integer|exists:positions,id',
        ];
    }

    public function messages(): array
    {
        return [
            'nuptk_nik.required' => 'NUPTK / NIK harus diisi',
            'nama_lengkap_gelar.required' => 'Nama Lengkap harus diisi',
            'jenis_kelamin_lp.required' => 'Jenis Kelamin harus diisi',
            'jenis_kelamin_lp.in' => 'Jenis Kelamin harus L atau P',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format Email tidak valid',
            'tanggal_lahir.required' => 'Tanggal Lahir harus diisi',
            'tahun_masuk.digits' => 'Tahun Masuk harus 4 digit',
            'id_jabatan.exists' => 'ID Jabatan tidak valid',
            'id_jabatan.integer' => 'ID Jabatan harus berupa angka',
        ];
    }
}
