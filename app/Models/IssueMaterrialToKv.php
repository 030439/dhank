<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IssueMaterrialToKv extends Model
{
    use HasFactory;
    protected $table = 'issue_material_kv'; 
    protected $fillable = [
        'kv',
        'idate',
        'item',
        'quantity',
        'amount',
    ];
}
