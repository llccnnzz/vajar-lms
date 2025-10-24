<?php

namespace App\Exports;

use App\Models\BookLoan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class BookLoanExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $filters;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = BookLoan::with(['book.bookCategory', 'student.user']);

        // Apply status filter
        if (isset($this->filters['status']) && $this->filters['status'] !== 'all') {
            $query->where('status', $this->filters['status']);
        }

        // Apply student filter
        if (isset($this->filters['student']) && $this->filters['student'] !== 'all') {
            $query->where('student_id', $this->filters['student']);
        }

        // Apply date range filter
        if (isset($this->filters['date_from']) && isset($this->filters['date_to']) && !empty($this->filters['date_from']) && !empty($this->filters['date_to'])) {
            $query->whereBetween('loan_date', [$this->filters['date_from'], $this->filters['date_to']]);
        } elseif (isset($this->filters['date_from']) && !empty($this->filters['date_from'])) {
            $query->where('loan_date', '>=', $this->filters['date_from']);
        } elseif (isset($this->filters['date_to']) && !empty($this->filters['date_to'])) {
            $query->where('loan_date', '<=', $this->filters['date_to']);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Judul Buku',
            'Kategori Buku',
            'Nama Siswa',
            'NISN',
            'Tanggal Pinjam',
            'Jatuh Tempo',
            'Tanggal Kembali',
            'Status',
            'Jumlah Denda (Rp)',
            'Status Pembayaran Denda',
            'Tanggal Pembayaran Denda',
            'Perpanjangan',
            'Catatan'
        ];
    }

    public function map($bookLoan): array
    {
        static $counter = 0;
        $counter++;

        $statusText = '';
        switch ($bookLoan->status) {
            case 'pending':
                $statusText = 'Menunggu Persetujuan';
                break;
            case 'borrowed':
                $statusText = 'Dipinjam';
                break;
            case 'returned':
                $statusText = 'Dikembalikan';
                break;
            case 'overdue':
                $statusText = 'Terlambat';
                break;
            case 'rejected':
                $statusText = 'Ditolak';
                break;
        }

        $fineStatus = '';
        $finePaidDate = '';
        if ($bookLoan->fine_amount > 0) {
            if ($bookLoan->fine_paid_at) {
                $fineStatus = 'Lunas';
                $finePaidDate = $bookLoan->fine_paid_at->format('d/m/Y H:i');
            } else {
                $fineStatus = 'Belum Bayar';
            }
        } else {
            $fineStatus = 'Tidak Ada Denda';
        }

        return [
            $counter,
            $bookLoan->book->title,
            $bookLoan->book->bookCategory->name ?? '-',
            $bookLoan->student->user->name,
            $bookLoan->student->identity_number,
            $bookLoan->loan_date->format('d/m/Y'),
            $bookLoan->due_date->format('d/m/Y'),
            $bookLoan->return_date ? $bookLoan->return_date->format('d/m/Y') : '-',
            $statusText,
            $bookLoan->fine_amount > 0 ? number_format((float) $bookLoan->fine_amount, 2, '.', '') : 0,
            $fineStatus,
            $finePaidDate,
            $bookLoan->extension_count > 0 ? 'Ya (' . $bookLoan->extension_count . 'x)' : 'Tidak',
            $bookLoan->notes ?? '-'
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
            'A' => 5,   // No
            'B' => 30,  // Judul Buku
            'C' => 20,  // Kategori Buku
            'D' => 25,  // Nama Siswa
            'E' => 15,   // NISN
            'F' => 15,   // Tanggal Pinjam
            'G' => 15,   // Jatuh Tempo
            'H' => 15,   // Tanggal Kembali
            'I' => 20,   // Status
            'J' => 20,   // Jumlah Denda
            'K' => 25,   // Status Pembayaran Denda
            'L' => 25,   // Tanggal Pembayaran Denda
            'M' => 15,   // Perpanjangan
            'N' => 30,   // Catatan
        ];
    }

}
