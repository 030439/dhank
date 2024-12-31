<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IssueMaterrialToKv extends Model
{
    use HasFactory;
    protected $table = 'issue_material_kv'; 
    protected $fillable = [
        'kv',
        'idate',
        'item',
        'quantity',
        'amount',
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
