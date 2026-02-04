<?php

namespace App\Exports;

use App\Models\Item;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ReportExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Dashboard' => new DashboardSheet(),
            'Peminjaman' => new BorrowingsSheet(),
            'Denda' => new FinesSheet(),
            'Stok Barang' => new ItemsSheet(),
            'Pengguna' => new UsersSheet(),
        ];
    }
}

class DashboardSheet implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return collect([
            ['Total Barang', Item::count()],
            ['Total Peminjaman', Borrowing::count()],
            ['Total Denda', Fine::count()],
            ['Total Pengguna', User::where('role', 'user')->count()],
            ['Peminjaman Aktif', Borrowing::where('status', 'borrowed')->count()],
            ['Peminjaman Terlambat', Borrowing::where('status', 'borrowed')->where('due_date', '<', now())->count()],
            ['Denda Belum Terbayar', Fine::where('status', 'unpaid')->count()],
        ]);
    }

    public function headings(): array
    {
        return ['Statistik', 'Jumlah'];
    }

    public function styles($sheet)
    {
        $sheet->getStyle('A1:B1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 12, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['type' => 'solid', 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
        ]);

        $sheet->getStyle('A2:B8')->applyFromArray([
            'font' => ['size' => 11],
            'alignment' => ['horizontal' => 'left', 'vertical' => 'center'],
        ]);
    }
}

class BorrowingsSheet implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return Borrowing::with(['user', 'item'])
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($borrowing) {
                return [
                    $borrowing->id,
                    $borrowing->user->name,
                    $borrowing->item->name,
                    $borrowing->quantity,
                    $borrowing->borrow_date->format('d-m-Y'),
                    $borrowing->due_date->format('d-m-Y'),
                    $borrowing->return_date ? $borrowing->return_date->format('d-m-Y') : 'Belum',
                    ucfirst(str_replace('_', ' ', $borrowing->status)),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Peminjam',
            'Barang',
            'Qty',
            'Tgl Pinjam',
            'Tgl Kembali',
            'Tgl Dikembalikan',
            'Status',
        ];
    }

    public function styles($sheet)
    {
        $sheet->getStyle('A1:H1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['type' => 'solid', 'startColor' => ['rgb' => '4472C4']],
            'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
        ]);
    }
}

class FinesSheet implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return Fine::with(['borrowing.user', 'borrowing.item'])
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($fine) {
                return [
                    $fine->id,
                    $fine->borrowing->user->name,
                    $fine->borrowing->item->name,
                    'Rp ' . number_format($fine->amount, 0, ',', '.'),
                    $fine->fine_date->format('d-m-Y'),
                    $fine->paid_date ? $fine->paid_date->format('d-m-Y') : 'Belum',
                    ucfirst(str_replace('_', ' ', $fine->status)),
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
            'Tgl Denda',
            'Tgl Bayar',
            'Status',
        ];
    }

    public function styles($sheet)
    {
        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['type' => 'solid', 'startColor' => ['rgb' => 'ED7D31']],
            'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
        ]);
    }
}

class ItemsSheet implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return Item::with('category')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    $item->id,
                    $item->item_code,
                    $item->name,
                    $item->category->name,
                    $item->stock,
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Kode',
            'Nama Barang',
            'Kategori',
            'Stok',
        ];
    }

    public function styles($sheet)
    {
        $sheet->getStyle('A1:E1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['type' => 'solid', 'startColor' => ['rgb' => '70AD47']],
            'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
        ]);
    }
}

class UsersSheet implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    public function collection()
    {
        return User::where('role', 'user')
            ->withCount('borrowings')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($user) {
                return [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->phone ?? '-',
                    $user->borrowings_count,
                ];
            });
    }

    public function headings(): array
    {
        return ['ID', 'Nama', 'Email', 'Telepon', 'Peminjaman'];
    }

    public function styles($sheet)
    {
        $sheet->getStyle('A1:E1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['type' => 'solid', 'startColor' => ['rgb' => '5B9BD5']],
            'alignment' => ['horizontal' => 'center', 'vertical' => 'center'],
        ]);
    }
}
