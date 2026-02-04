<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Borrowing;
use App\Models\Fine;
use App\Models\Category;
use App\Models\User;
use App\Exports\ReportExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    /**
     * Tampilkan halaman laporan rekap
     */
    public function index()
    {
        // Statistik umum
        $totalItems = Item::count();
        $totalBorrowings = Borrowing::count();
        $totalFines = Fine::count();
        $totalUsers = User::where('role', 'user')->count();

        // Statistik peminjaman
        $activeBorrowings = Borrowing::where('status', 'borrowed')->count();
        $returnedBorrowings = Borrowing::where('status', 'returned')->count();
        $overdueBorrowings = Borrowing::where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->count();

        // Statistik denda
        $totalFinesAmount = Fine::sum('amount');
        $paidFines = Fine::where('status', 'paid')->sum('amount');
        $unpaidFines = Fine::where('status', 'unpaid')->sum('amount');

        // Data kategori
        $categoryStats = Category::withCount('items')
            ->get()
            ->map(function ($cat) {
                $cat->borrowed_count = Item::where('category_id', $cat->id)
                    ->pluck('id')
                    ->count();
                return $cat;
            });

        // Top 10 items yang sering dipinjam
        $topBorrowedItems = Item::withCount('borrowings')
            ->orderByDesc('borrowings_count')
            ->limit(10)
            ->get();

        // Data peminjam aktif
        $topBorrowers = User::where('role', 'user')
            ->withCount('borrowings')
            ->orderByDesc('borrowings_count')
            ->limit(10)
            ->get();

        // Recent activity
        $recentBorrowings = Borrowing::with(['user', 'item'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $recentFines = Fine::with(['borrowing.user', 'borrowing.item'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        // Grafik data untuk chart
        $borrowingsTrend = $this->getBorrowingsTrend();
        $finesTrend = $this->getFinesTrend();

        return view('reports.index', compact(
            'totalItems',
            'totalBorrowings',
            'totalFines',
            'totalUsers',
            'activeBorrowings',
            'returnedBorrowings',
            'overdueBorrowings',
            'totalFinesAmount',
            'paidFines',
            'unpaidFines',
            'categoryStats',
            'topBorrowedItems',
            'topBorrowers',
            'recentBorrowings',
            'recentFines',
            'borrowingsTrend',
            'finesTrend'
        ));
    }

    /**
     * Export laporan ke Excel
     */
    public function export(Request $request)
    {
        $fileName = 'Laporan_Rekap_' . date('Y-m-d_H-i-s') . '.xlsx';
        
        return Excel::download(new ReportExport(), $fileName);
    }

    /**
     * Export peminjaman ke Excel
     */
    public function exportBorrowings(Request $request)
    {
        $fileName = 'Laporan_Peminjaman_' . date('Y-m-d_H-i-s') . '.xlsx';
        
        return Excel::download(new \App\Exports\BorrowingsExport(), $fileName);
    }

    /**
     * Export denda ke Excel
     */
    public function exportFines(Request $request)
    {
        $fileName = 'Laporan_Denda_' . date('Y-m-d_H-i-s') . '.xlsx';
        
        return Excel::download(new \App\Exports\FinesExport(), $fileName);
    }

    /**
     * Export stok barang ke Excel
     */
    public function exportItems(Request $request)
    {
        $fileName = 'Laporan_Stok_Barang_' . date('Y-m-d_H-i-s') . '.xlsx';
        
        return Excel::download(new \App\Exports\ItemsExport(), $fileName);
    }

    /**
     * Dapatkan trend peminjaman (7 hari terakhir)
     */
    private function getBorrowingsTrend()
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $count = Borrowing::whereDate('created_at', $date)->count();
            $data[] = [
                'date' => date('d/m', strtotime($date)),
                'count' => $count
            ];
        }
        return $data;
    }

    /**
     * Dapatkan trend denda (7 hari terakhir)
     */
    private function getFinesTrend()
    {
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $amount = Fine::whereDate('created_at', $date)->sum('amount');
            $data[] = [
                'date' => date('d/m', strtotime($date)),
                'amount' => $amount
            ];
        }
        return $data;
    }
}
