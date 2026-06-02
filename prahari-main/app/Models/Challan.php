<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Challan extends Model
{
    use HasFactory;

    protected $fillable = [
        'prahari_id',
        'case_id',
        'category_id',
        'vehicle_number',
        'fine_amount',
        'status',
        'date'
    ];
    public function case()
{
    return $this->belongsTo(Cases::class);
}

public function prahari()
{
    return $this->belongsTo(Prahari::class);
}

public function category()
{
    return $this->belongsTo(Category::class);
}
}
