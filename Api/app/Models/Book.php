<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'authors',
        'genre',
        'code',
        'publication_year',
        'available_copies',
        'total_copies',
        'description',
        'cover_image'
    ];

    public function loanDetails()
    {
        return $this->hasMany(LoanDetail::class);
    }
}
