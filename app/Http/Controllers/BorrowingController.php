<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Item;
use App\Models\Fine;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isAdmin() || $user->isOfficer()) {
            $borrowings = Borrowing::with(['user:id,name,email', 'item:id,name'])->paginate(15);
        } else {
            $borrowings = $user->borrowings()->with('item:id,name')->paginate(15);
        }

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $items = Item::where('stock', '>', 0)->get();
        return view('borrowings.create', compact('items'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'due_date' => 'required|date|after:today',
            'notes' => 'nullable|string',
        ]);

        $item = Item::find($validated['item_id']);
        $availableStock = $item->getAvailableStock();

        if ($validated['quantity'] > $availableStock) {
            return back()->with('error', "Stok tidak cukup. Tersedia: {$availableStock}");
        }

        $validated['user_id'] = $user->id;
        $validated['borrow_date'] = Carbon::now()->toDateString();
        $validated['status'] = 'pending';

        Borrowing::create($validated);

        return redirect()->route('borrowings.index')->with('success', 'Permintaan peminjaman berhasil dibuat');
    }

    public function show(Borrowing $borrowing)
    {
        return view('borrowings.show', compact('borrowing'));
    }

    public function edit(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Hanya permintaan yang masih pending yang dapat diubah');
        }

        $items = Item::where('stock', '>', 0)->get();
        return view('borrowings.edit', compact('borrowing', 'items'));
    }

    public function update(Request $request, Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Hanya permintaan yang masih pending yang dapat diubah');
        }

        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1',
            'due_date' => 'required|date|after:today',
            'notes' => 'nullable|string',
        ]);

        $item = Item::find($validated['item_id']);
        $availableStock = $item->getAvailableStock();

        if ($validated['quantity'] > $availableStock) {
            return back()->with('error', "Stok tidak cukup. Tersedia: {$availableStock}");
        }

        $borrowing->update($validated);

        return redirect()->route('borrowings.index')->with('success', 'Permintaan peminjaman berhasil diubah');
    }

    public function approve(Borrowing $borrowing)
    {
        $this->authorize('approve', $borrowing);

        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Hanya permintaan pending yang dapat disetujui');
        }

        $borrowing->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
        ]);

        return back()->with('success', 'Permintaan peminjaman disetujui');
    }

    public function confirmBorrow(Borrowing $borrowing)
    {
        $this->authorize('confirmBorrow', $borrowing);

        if ($borrowing->status !== 'approved') {
            return back()->with('error', 'Hanya permintaan approved yang dapat dikonfirmasi');
        }

        $borrowing->update(['status' => 'borrowed']);

        return back()->with('success', 'Status peminjaman diubah menjadi borrowed');
    }

    public function return(Borrowing $borrowing)
    {
        $this->authorize('return', $borrowing);

        if ($borrowing->status !== 'borrowed') {
            return back()->with('error', 'Hanya item yang sedang dipinjam yang dapat dikembalikan');
        }

        $borrowing->markAsReturned();

        if ($borrowing->isOverdue()) {
            return back()->with('success', 'Item berhasil dikembalikan. Denda telah dibuat.');
        }

        return back()->with('success', 'Item berhasil dikembalikan');
    }

    public function reject(Borrowing $borrowing)
    {
        $this->authorize('approve', $borrowing);

        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Hanya permintaan pending yang dapat ditolak');
        }

        $borrowing->update(['status' => 'rejected']);

        return back()->with('success', 'Permintaan peminjaman ditolak');
    }

    public function destroy(Borrowing $borrowing)
    {
        if ($borrowing->status !== 'pending') {
            return back()->with('error', 'Hanya permintaan pending yang dapat dihapus');
        }

        $borrowing->delete();

        return redirect()->route('borrowings.index')->with('success', 'Permintaan peminjaman dihapus');
    }
}
