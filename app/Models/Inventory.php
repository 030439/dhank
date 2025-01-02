<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;
    protected $fillable = ['name','design_id' ,'opening_qty','converted_qty', 'total_qty', 'opening_cost','avg_cost','type','unit_id','edate'];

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
