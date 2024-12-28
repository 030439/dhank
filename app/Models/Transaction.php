<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    protected $fillable = [
        'account_id',
        'contact_id',
        'amount',
        'debit',
        'credit',
        'narration',
        'entry_id',
        'transaction_type',
        'tdate',
    ];
}
