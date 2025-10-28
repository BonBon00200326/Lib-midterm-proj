<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author', 
        'isbn',
        'category',
        'total_copies',
        'available_copies',
        'publication_year'
    ];

    protected $casts = [
        'publication_year' => 'integer',
        'total_copies' => 'integer',
        'available_copies' => 'integer'
    ];

    // Relationship: One book can have many borrowings
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    // Relationship: Active borrowings (not returned)
    public function activeBorrowings()
    {
        return $this->hasMany(Borrowing::class)->whereNull('returned_date');
    }

    // Check if book is available
    public function isAvailable()
    {
        return $this->available_copies > 0;
    }
}