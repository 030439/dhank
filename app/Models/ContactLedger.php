<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactLedger extends Model
{
    protected $table = 'contacts_ledger';  // Agar table ka naam plural nahi hai
    protected $primaryKey = 'id';  // Agar custom primary key ho
    use HasFactory;
    protected $fillable = [
        'payment_vid',
        'received_vid',
        'credit',
        'debit',
        'narration',
        'status',
        'contact_id',
         // 'subtype',
    ];
    

}
