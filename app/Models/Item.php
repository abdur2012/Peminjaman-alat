<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category_id',
        'stock',
        'description',
        'item_code',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    // Helper Methods
    public function getAvailableStock()
    {
        return $this->stock - $this->borrowings()
            ->whereIn('status', ['pending', 'approved', 'borrowed'])
            ->sum('quantity');
    }

    public function getAvailableQuantity()
    {
        return $this->stock - $this->borrowings()
            ->where('status', 'borrowed')
            ->count();
    }

    public function getBorrowingCount()
    {
        return $this->borrowings()->where('status', 'borrowed')->count();
    }
}
