<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactType extends Model
{
    use HasFactory;

    protected $table = 'contact_type';  // Agar table ka naam plural nahi hai
    protected $primaryKey = 'id';  // Agar custom primary key ho

    protected $fillable = [
        'chart_of_account_id',
        'name',
    ];

}