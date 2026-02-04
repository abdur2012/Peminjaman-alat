<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with('category')->paginate(10);

        $totalItems = Item::count();
        $totalCategories = Category::count();

        // Hitung total stok dan yang sedang dipinjam
        $totalStock = Item::sum('stock');
        
        // Hitung jumlah item yang sedang dipinjam (status = borrowed)
        $totalBorrowed = Borrowing::where('status', 'borrowed')->count();
        
        $totalAvailable = $totalStock - $totalBorrowed;

        return view('items.index', compact(
            'items',
            'totalItems',
            'totalAvailable',
            'totalBorrowed',
            'totalCategories'
        ));
    }


    public function create()
    {
        $categories = Category::all();
        return view('items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'item_code' => 'required|string|unique:items',
        ]);

        Item::create($validated);

        return redirect()->route('items.index')->with('success', 'Alat berhasil ditambahkan');
    }

    public function edit(Item $item)
    {
        $categories = Category::all();
        return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'item_code' => 'required|string|unique:items,item_code,' . $item->id,
        ]);

        $item->update($validated);

        return redirect()->route('items.index')->with('success', 'Alat berhasil diubah');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('items.index')->with('success', 'Alat berhasil dihapus');
    }

    public function show(Item $item)
    {
        $borrowingHistory = $item->borrowings()
            ->with('user')
            ->latest()
            ->paginate(10);
        
        return view('items.show', compact('item', 'borrowingHistory'));
    }
}
