<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'borrower_name',
        'borrower_email',
        'borrowed_date',
        'due_date',
        'returned_date',
        'status'
    ];

    protected $casts = [
        'borrowed_date' => 'date',
        'due_date' => 'date',
        'returned_date' => 'date'
    ];

    // Relationship: Each borrowing belongs to a book
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // Check if borrowing is overdue
    public function isOverdue()
    {
        return $this->status !== 'returned' && Carbon::now()->gt($this->due_date);
    }

    // Auto-update status based on due date
    public function updateStatus()
    {
        if ($this->returned_date) {
            $this->status = 'returned';
        } elseif ($this->isOverdue()) {
            $this->status = 'overdue';
        } else {
            $this->status = 'borrowed';
        }
        $this->save();
    }
}