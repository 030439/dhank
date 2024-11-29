<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChartsOfAccount extends Model
{
    use HasFactory;

    protected $table = 'chart_of_accounts';  // Agar table ka naam plural nahi hai
    protected $primaryKey = 'account_id';  // Agar custom primary key ho

    protected $fillable = [
        'account_code',
        'account_name',
        'account_type',
        'opening_balance',
        'opening_balance_type',
        'parent_account_id',
         // 'subtype',
    ];

   
    public function parentAccount()
    {
        return $this->belongsTo(Account::class, 'parent_id');
    }

   
    public function childAccounts()
    {
        return $this->hasMany(Account::class, 'parent_id');
    }
    
    public function contacts()
    {
        return $this->hasMany(Contact::class, 'account_id', 'id');
    }
}