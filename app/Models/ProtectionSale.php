<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProtectionSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'policy_no',
        'sale_id',
        'sales_person_id',
        'product_id',
        'customer_name',
        'customer_company',
        'plan_name',
        'coverage_months',
        'premium_amount',
        'coverage_limit',
        'status',
        'sold_at',
    ];

    protected $casts = [
        'coverage_months' => 'integer',
        'premium_amount' => 'integer',
        'coverage_limit' => 'integer',
        'sold_at' => 'datetime',
    ];

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function salesPerson(): BelongsTo
    {
        return $this->belongsTo(SalesPerson::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
