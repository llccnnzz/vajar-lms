<?php

namespace App\Exports;

use App\Models\Teacher;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TeacherExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    public function collection()
    {
        return Teacher::with('position')->orderBy('created_at', 'DESC')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'NIP',
            'Nama',
            'Jenis Kelamin',
            'No. Telepon',
            'Email',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Alamat',
            'Tahun Masuk',
            'Pendidikan Terakhir',
            'Jabatan',
            'Status',
        ];
    }

    public function map($teacher): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $teacher->identity_number,
            $teacher->name,
            $teacher->gender === 'male' ? 'Laki-Laki' : ($teacher->gender === 'female' ? 'Perempuan' : 'Lainnya'),
            $teacher->phone_number,
            $teacher->email,
            $teacher->birthplace ?? '-',
            $teacher->birthdate ? \Carbon\Carbon::parse($teacher->birthdate)->format('d/m/Y') : '-',
            $teacher->address,
            $teacher->year_of_entry,
            $teacher->last_education ?? '-',
            $teacher->position->name ?? '-',
            $teacher->status ? 'Aktif' : 'Tidak Aktif',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4']
                ]
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 15,
            'C' => 30,
            'D' => 15,
            'E' => 15,
            'F' => 25,
            'G' => 20,
            'H' => 15,
            'I' => 30,
            'J' => 12,
            'K' => 20,
            'L' => 20,
            'M' => 12,
        ];
    }
}

