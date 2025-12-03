<?php

namespace App\Exports;

use App\Models\Position;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class PositionImportSheets implements FromCollection, ShouldAutoSize, WithEvents, WithHeadings, WithMapping, WithTitle
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Position::select('id', 'name')->get();
    }

    public function map($row): array
    {
        return [
            $row->id,
            $row->name
        ];
    }

    public function headings(): array
    {
        return [
            'ID',
            'Jabatan'
        ];
    }

    public function title(): string
    {
        return "Jabatan";
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                // Style header with blue background
                $event->sheet->getDelegate()->getStyle('A1:B1')
                    ->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setARGB('FFD9E1F2');
                
                $event->sheet->getDelegate()->getStyle('A1:B1')
                    ->getFont()
                    ->setBold(true);
                
                // Get total rows (for instructions placement)
                $lastRow = $event->sheet->getDelegate()->getHighestRow();
                $instructionRow = $lastRow + 2;
                
                // Add instructions at the bottom
                $event->sheet->setCellValue('B' . $instructionRow, '═══════════════════════════════════════');
                $event->sheet->setCellValue('B' . ($instructionRow + 1), 'REFERENSI ID JABATAN');
                $event->sheet->mergeCells('B' . ($instructionRow + 1) . ':C' . ($instructionRow + 1));
                $event->sheet->setCellValue('B' . ($instructionRow + 2), 'Sheet ini berisi daftar jabatan yang tersedia.');
                $event->sheet->setCellValue('B' . ($instructionRow + 3), 'Gunakan kolom "ID" untuk mengisi ID Jabatan');
                $event->sheet->setCellValue('B' . ($instructionRow + 4), 'di sheet "Data Guru".');
                $event->sheet->setCellValue('B' . ($instructionRow + 5), '');
                $event->sheet->setCellValue('B' . ($instructionRow + 6), 'Contoh: Jika guru adalah Kepala Sekolah,');
                $event->sheet->setCellValue('B' . ($instructionRow + 7), 'cari "Kepala Sekolah" di kolom Jabatan,');
                $event->sheet->setCellValue('B' . ($instructionRow + 8), 'lalu gunakan angka di kolom ID-nya.');
                
                // Style instructions
                $event->sheet->getDelegate()->getStyle('B' . $instructionRow . ':C' . ($instructionRow + 8))
                    ->getFont()
                    ->setItalic(true)
                    ->getColor()
                    ->setARGB('FF666666');
                
                $event->sheet->getDelegate()->getStyle('B' . ($instructionRow + 1))
                    ->getFont()
                    ->setBold(true)
                    ->setItalic(false)
                    ->getColor()
                    ->setARGB('FF000000');
                
                // Set column widths
                $event->sheet->getDelegate()->getColumnDimension('A')->setWidth(10);
                $event->sheet->getDelegate()->getColumnDimension('B')->setWidth(40);
                
                // Add alternating row colors for data
                for ($row = 2; $row <= $lastRow; $row++) {
                    if ($row % 2 == 0) {
                        $event->sheet->getDelegate()->getStyle('A' . $row . ':B' . $row)
                            ->getFill()
                            ->setFillType(Fill::FILL_SOLID)
                            ->getStartColor()
                            ->setARGB('FFF2F2F2');
                    }
                }
            }
        ];
    }
}
