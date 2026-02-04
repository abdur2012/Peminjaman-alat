<?php

namespace App\Http\Controllers;

use App\Models\Fine;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class FineController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        $user = auth()->user();

        // Build base query scoped by user role
        if ($user->isAdmin() || $user->isOfficer()) {
            $baseQuery = Fine::with('borrowing.user', 'borrowing.item');
        } else {
            // Peminjam hanya melihat denda miliknya
            $baseQuery = Fine::whereHas('borrowing', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->with('borrowing.user', 'borrowing.item');
        }

        // Summary metrics for the dashboard cards
        $totalFines = (clone $baseQuery)->count();
        $unpaidCount = (clone $baseQuery)->where('status', 'unpaid')->count();
        $paidCount = (clone $baseQuery)->where('status', 'paid')->count();
        $totalAmount = (clone $baseQuery)->sum('amount');

        // Paginate results for the listing
        $fines = $baseQuery->paginate(15);

        return view('fines.index', compact('fines', 'totalFines', 'unpaidCount', 'paidCount', 'totalAmount'));
    }

    public function show(Fine $fine)
    {
        $this->authorize('view', $fine);
        return view('fines.show', compact('fine'));
    }

    public function payFine(Fine $fine)
    {
        $this->authorize('payFine', $fine);

        if ($fine->status === 'paid') {
            return back()->with('warning', 'Denda ini sudah dibayar');
        }

        $fine->markAsPaid();

        return back()->with('success', 'Denda berhasil dibayarkan');
    }

    public function report()
    {
        // Check if user is admin
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        $unpaidFines = Fine::where('status', 'unpaid')
            ->with('borrowing.user', 'borrowing.item')
            ->get();

        $paidFines = Fine::where('status', 'paid')
            ->with('borrowing.user', 'borrowing.item')
            ->get();

        $totalUnpaid = $unpaidFines->sum('amount');
        $totalPaid = $paidFines->sum('amount');

        return view('fines.report', compact(
            'unpaidFines',
            'paidFines',
            'totalUnpaid',
            'totalPaid'
        ));
    }

    public function checkOverdue()
    {
        // Cek apakah ada peminjaman yang overdue dan belum punya denda
        $overdues = Borrowing::where('status', 'borrowed')
            ->whereDate('due_date', '<', now())
            ->whereDoesntHave('fines')
            ->get();

        foreach ($overdues as $borrowing) {
            Fine::create([
                'borrowing_id' => $borrowing->id,
                'amount' => $borrowing->getLateFee(),
                'fine_date' => now(),
                'status' => 'unpaid',
            ]);
        }

        return back()->with('success', 'Pengecekan overdue selesai');
    }
}
