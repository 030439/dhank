<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'opening_qty', 'total_qty', 'opening_cost','avg_cost','type','unit_id','edate'];
}
