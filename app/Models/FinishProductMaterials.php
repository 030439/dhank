<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinishProductMaterials extends Model
{
    use HasFactory;
    protected $table='finish_product_materials';
    protected $fillable=['inv_id','fpid','inv_qty','edate'];
}
