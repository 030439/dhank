<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryTrack extends Model
{
    use HasFactory;
    protected $fillable = [
        'inv_id',
        'in',
        'out',
        'total_cost',
        'narrtion',
        'entry_id',
    ];
}
