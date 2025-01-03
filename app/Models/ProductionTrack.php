<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionTrack extends Model
{
    use HasFactory;
    protected $table='production_tracks';
    protected $fillable=['production_id','finish_product','final_cost','material_cost','issued_qty','labour_charges','received_qty','edate'];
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
