<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cases extends Model
{
    use HasFactory;

    protected $fillable = [
        'case_uid',
        'prahari_id',
        'category_id',
        'vehicle_number',
        'location',
        'evidence_file',
        'status',
        'approval_status',
        'violation_datetime'
    ];

    protected $casts = [
        'violation_datetime' => 'datetime',
    ];

    public function prahari()
    {
        return $this->belongsTo(Prahari::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function challan()
    {
        return $this->hasOne(Challan::class);
    }
}