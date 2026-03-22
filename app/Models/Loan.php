<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'member_id',
        'loan_date',
        'return_date',
        'actual_return_date',
        'status'
    ];

    // Relasi ke Buku
    public function book() {
        return $this->belongsTo(Book::class);
    }

    // Relasi ke Member
    public function member() {
        return $this->belongsTo(Member::class);
    }
}
