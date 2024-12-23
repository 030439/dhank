<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IssueMaterialKv extends Model
{
    use HasFactory;
    protected $table = 'issue_material_kv_track'; 
    protected $fillable = [
        'kv',
        'idate',
        'item',
        'amount',
        'inout',
        'quantity'
    ];
}
