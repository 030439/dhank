<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductionTrack extends Model
{
    use HasFactory;
    protected $table='production_tracks';
    protected $fillable=['production_id','finish_product','issued_qty','labour_charges','received_qty','edate'];
}
