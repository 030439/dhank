<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseLedger extends Model
{
    use HasFactory;
    protected $table = 'expense_ledgers';  // Agar table ka naam plural nahi hai
    protected $primaryKey = 'id';  // Agar custom primary key ho
    use HasFactory;
    protected $fillable = [
        'coa',
        'narration',
        'credit',
        'debit',
        'payment_vid',
        'received_vid'
    ];
}
