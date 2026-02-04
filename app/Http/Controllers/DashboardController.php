<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Item;
use App\Models\Borrowing;
use App\Models\Fine;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } elseif ($user->isOfficer()) {
            return $this->officerDashboard();
        } else {
            return $this->borrowerDashboard();
        }
    }

    private function adminDashboard()
    {
        $totalUsers = User::count();
        $totalItems = Item::sum('stock');
        $totalBorrowings = Borrowing::count();
        $overdueBorrowings = Borrowing::where('status', 'borrowed')
            ->whereDate('due_date', '<', now())
            ->count();
        
        $totalFines = Fine::where('status', 'unpaid')->sum('amount');
        $recentBorrowings = Borrowing::with(['user:id,name,email', 'item:id,name'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.admin', compact(
            'totalUsers',
            'totalItems',
            'totalBorrowings',
            'overdueBorrowings',
            'totalFines',
            'recentBorrowings'
        ));
    }

    private function officerDashboard()
    {
        $pendingBorrowings = Borrowing::where('status', 'pending')
            ->with(['user:id,name,email', 'item:id,name'])
            ->get();
        
        $borrowedItems = Borrowing::where('status', 'borrowed')
            ->with(['user:id,name,email', 'item:id,name'])
            ->get();
        
        $overdueCount = Borrowing::where('status', 'borrowed')
            ->whereDate('due_date', '<', now())
            ->count();

        $unpaidFines = Fine::where('status', 'unpaid')
            ->with(['borrowing.user:id,name,email', 'borrowing.item:id,name'])
            ->get();

        return view('dashboard.officer', compact(
            'pendingBorrowings',
            'borrowedItems',
            'overdueCount',
            'unpaidFines'
        ));
    }

    private function borrowerDashboard()
    {
        $user = auth()->user();
        
        $myBorrowings = $user->borrowings()
            ->with('item', 'fines')
            ->get();
        
        $pendingBorrowings = $myBorrowings->where('status', 'pending');
        $activeBorrowings = $myBorrowings->where('status', 'borrowed');
        $totalUnpaidFines = $user->getTotalFines();
        $unpaidFines = Fine::whereHas('borrowing', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('status', 'unpaid')
            ->with('borrowing.item')
            ->get();

        return view('dashboard.borrower', compact(
            'myBorrowings',
            'pendingBorrowings',
            'activeBorrowings',
            'totalUnpaidFines',
            'unpaidFines'
        ));
    }
}
