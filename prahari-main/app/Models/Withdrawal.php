<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    protected $fillable = [
        'request_id',
        'prahari_id',
        'amount',
        'bank_account',
        'status',
        'date'
    ];

    public function prahari()
    {
        return $this->belongsTo(Prahari::class);
    }
}
