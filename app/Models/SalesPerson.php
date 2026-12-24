<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesPerson extends Model
{
    use HasFactory;

    protected $table = 'sales_people';

    protected $fillable = [
        'code',
        'name',
        'email',
        'phone',
        'region',
        'role_title',
        'monthly_quota',
        'commission_rate',
        'status',
        'joined_at',
    ];

    protected $casts = [
        'monthly_quota' => 'integer',
        'commission_rate' => 'float',
        'joined_at' => 'date',
    ];

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function protectionSales(): HasMany
    {
        return $this->hasMany(ProtectionSale::class);
    }
}
