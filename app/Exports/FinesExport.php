<?php

namespace App\Exports;

use App\Models\Fine;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class FinesExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return Fine::with(['borrowing.user', 'borrowing.item'])
            ->get()
            ->map(function ($fine) {
                return [
                    $fine->id,
                    $fine->borrowing->user->name,
                    $fine->borrowing->item->name,
                    'Rp ' . number_format($fine->amount, 0, ',', '.'),
                    $fine->fine_date->format('d-m-Y'),
                    $fine->paid_date ? $fine->paid_date->format('d-m-Y') : '-',
                    ucfirst($fine->status),
                    $fine->notes ?? '-',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Peminjam',
            'Barang',
            'Jumlah Denda',
            'Tanggal Denda',
            'Tanggal Bayar',
            'Status',
            'Catatan',
        ];
    }

    public function styles($sheet)
    {
        $sheet->getStyle('A1:H1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['type' => 'solid', 'startColor' => ['rgb' => 'ED7D31']],
            'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
        ]);
    }
}
