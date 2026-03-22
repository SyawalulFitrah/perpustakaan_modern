<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'author',
        'isbn',
        'description',
        'cover',
        'stock',
        'year'
    ];

    /**
     * Relasi ke Category (Existing)
     * Satu buku memiliki satu kategori
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi ke Loan (TAMBAHAN PERBAIKAN)
     * Satu buku bisa memiliki banyak catatan peminjaman
     * Ini yang dibutuhkan fungsi withCount('loans') di Dashboard
     */
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
