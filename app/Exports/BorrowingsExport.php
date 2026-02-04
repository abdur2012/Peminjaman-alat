<?php

namespace App\Exports;

use App\Models\Borrowing;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class BorrowingsExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return Borrowing::with(['user', 'item'])
            ->get()
            ->map(function ($borrowing) {
                return [
                    $borrowing->id,
                    $borrowing->user->name,
                    $borrowing->item->name,
                    $borrowing->quantity,
                    $borrowing->borrow_date->format('d-m-Y'),
                    $borrowing->due_date->format('d-m-Y'),
                    $borrowing->return_date ? $borrowing->return_date->format('d-m-Y') : '-',
                    ucfirst($borrowing->status),
                    $borrowing->notes ?? '-',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Peminjam',
            'Barang',
            'Jumlah',
            'Tanggal Pinjam',
            'Tanggal Jatuh Tempo',
            'Tanggal Kembali',
            'Status',
            'Catatan',
        ];
    }

    public function styles($sheet)
    {
        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['type' => 'solid', 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
        ]);
    }
}
