<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinishProductMaterials extends Model
{
    use HasFactory;
    protected $table='finish_product_materials';
    protected $fillable=['inv_id','fpid','inv_qty','edate'];
    public function setTdateAttribute($value)
    {
        $this->attributes['edate'] = date('Y-m-d', strtotime($value));
    }

    // Automatically convert MySQL format back to custom format on retrieval
    public function getTdateAttribute($value)
    {
        return date('d-m-Y', strtotime($value));
    }
}
