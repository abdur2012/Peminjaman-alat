<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ItemsExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return Item::with('category')
            ->get()
            ->map(function ($item) {
                return [
                    $item->id,
                    $item->item_code,
                    $item->name,
                    $item->category->name,
                    $item->stock,
                    $item->description ?? '-',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Kode Barang',
            'Nama Barang',
            'Kategori',
            'Stok',
            'Deskripsi',
        ];
    }

    public function styles($sheet)
    {
        $sheet->getStyle('A1:F1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['type' => 'solid', 'startColor' => ['rgb' => '70AD47']],
            'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
        ]);
    }
}
