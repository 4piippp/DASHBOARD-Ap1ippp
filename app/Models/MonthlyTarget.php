<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonthlyTarget extends Model
{
    use HasFactory;

    protected $fillable = [
        'year_month',
        'target_revenue',
        'target_orders',
        'notes',
    ];

    protected $casts = [
        'target_revenue' => 'integer',
        'target_orders' => 'integer',
    ];
}
