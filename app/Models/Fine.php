<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    use HasFactory;

    protected $fillable = [
        'borrowing_id',
        'amount',
        'fine_date',
        'paid_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'fine_date' => 'date',
        'paid_date' => 'date',
    ];

    // Relationships
    public function borrowing()
    {
        return $this->belongsTo(Borrowing::class);
    }

    // Helper Methods
    public function markAsPaid()
    {
        $this->paid_date = now();
        $this->status = 'paid';
        $this->save();
    }

    public function getFormattedAmount()
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }
}
