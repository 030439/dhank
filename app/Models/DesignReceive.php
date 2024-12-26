<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DesignReceive extends Model
{
    use HasFactory;
    protected $table = 'design_receive';  // Agar table ka naam plural nahi hai
    protected $primaryKey = 'id'; 
    protected $fillable = [
        'kv ',
        'amount',
        'idate',
        'invoice',
        'amount',
    ];
}
