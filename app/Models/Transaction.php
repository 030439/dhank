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

    public function setTdateAttribute($value)
    {
        $this->attributes['tdate'] = date('Y-m-d', strtotime($value));
    }

    // Automatically convert MySQL format back to custom format on retrieval
    public function getTdateAttribute($value)
    {
        return date('d-m-Y', strtotime($value));
    }
}
