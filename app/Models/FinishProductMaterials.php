<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinishProductMaterials extends Model
{
    use HasFactory;
    protected $fillable=['inv_id','fpid','inv_qty','edate'];
}
