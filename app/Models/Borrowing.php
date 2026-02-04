<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'item_id',
        'quantity',
        'borrow_date',
        'due_date',
        'return_date',
        'status',
        'notes',
        'approved_by',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function fines()
    {
        return $this->hasMany(Fine::class);
    }

    // Helper Methods
    public function isOverdue()
    {
        return $this->status === 'borrowed' && Carbon::now()->isAfter($this->due_date);
    }

    public function getDaysOverdue()
    {
        if (!$this->isOverdue()) {
            return 0;
        }
        return Carbon::now()->diffInDays($this->due_date);
    }

    public function getLateFee()
    {
        // Denda: Rp 10.000 per hari
        $daysOverdue = $this->getDaysOverdue();
        return $daysOverdue * 10000;
    }

    public function markAsReturned()
    {
        $this->return_date = Carbon::now();
        $this->status = 'returned';
        $this->save();

        // Create fine if overdue
        if ($this->isOverdue()) {
            Fine::create([
                'borrowing_id' => $this->id,
                'amount' => $this->getLateFee(),
                'fine_date' => Carbon::now(),
                'status' => 'unpaid',
            ]);
        }
    }

    public function hasPendingFine()
    {
        return $this->fines()->where('status', 'unpaid')->exists();
    }
}
