<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class Prahari extends Authenticatable
{
    use HasApiTokens, Notifiable;

protected $fillable = [
    'prahari_uid',
    'name',
    'mobile',
    'adhaar_status',
    'bank_account_number',
    'ifsc_code',
    'adhaar_number',
    'status'
];
public function cases()
{
    return $this->hasMany(Cases::class);
}

public function challans()
{
    return $this->hasMany(Challan::class);
}

public function payments()
{
    return $this->hasMany(Payment::class);
}

public function withdrawals()
{
    return $this->hasMany(Withdrawal::class);
}
}