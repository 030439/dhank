<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    protected $table='production';
    protected $fillable=['karigar','amount','labour_charges','finish_product','qty','ref','receive','rec_amount','edate'];
    public function setTdateAttribute($value)
    {
        $this->attributes['edate'] = date('Y-m-d', strtotime($value));
    }

    // Automatically convert MySQL format back to custom format on retrieval
    public function getTdateAttribute($value)
    {
        return date('d-m-Y', strtotime($value));
    }
    use HasFactory;
}
