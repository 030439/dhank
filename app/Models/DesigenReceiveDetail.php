<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DesigenReceiveDetail extends Model
{
    use HasFactory;
    protected $table = 'desigen_revceive_detail';  // Agar table ka naam plural nahi hai
    protected $primaryKey = 'id'; 
    protected $fillable = [
        'ds_id',
        'machine',
        'design',
        'sheet',
        'idate',
        'invoice',
        'design_amount',
        'design_qty',
        'total_design_cost',
        'material_cost',
        'used_material',
        'final_cost',
    ];

    public function setTdateAttribute($value)
    {
        $this->attributes['idate'] = date('Y-m-d', strtotime($value));
    }

    // Automatically convert MySQL format back to custom format on retrieval
    public function getTdateAttribute($value)
    {
        return date('d-m-Y', strtotime($value));
    }
    
}
