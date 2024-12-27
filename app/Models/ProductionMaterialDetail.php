<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionMaterialDetail extends Model
{
    use HasFactory;
    protected $table='production_material_details';
    protected $fillable=['production_id','inv_id','req_qty','iss_qty','rem_qty'];
}
