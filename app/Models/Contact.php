<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;
    protected $fillable = [
        'type',
        'name',
        'code',
        'phone',
        'address',
        'cnic',
        'comapny_name',
        'opening_balance',
        'opening_balance_type',
    ];
}
