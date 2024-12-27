<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    protected $table='production';
    protected $fillable=['karigar','finish_product','qty','ref','receive','edate'];
    use HasFactory;
}
