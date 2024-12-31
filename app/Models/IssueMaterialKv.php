<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IssueMaterialKv extends Model
{
    use HasFactory;
    protected $table = 'issue_material_kv_track'; 
    protected $fillable = [
        'kv',
        'idate',
        'item',
        'amount',
        'inout',
        'quantity'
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
