<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeneralLedger extends Model
{
    use HasFactory;
    protected $fillable = [
        'account_id',
        'transaction_id',
        'debit',
        'credit',
        'tdate'
    ];
}
