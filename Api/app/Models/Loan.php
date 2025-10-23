<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Loan extends Model
{
    use HasFactory;

    const STATUS_ACTIVE = 'activo';
    const STATUS_RETURNED = 'devuelto';
    const STATUS_OVERDUE = 'vencido';

    protected $fillable = ['user_id', 'loan_date', 'return_date', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function loanDetails()
    {
        return $this->hasMany(LoanDetail::class);
    }
}
