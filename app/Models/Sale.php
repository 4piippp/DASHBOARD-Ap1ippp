<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_no',
        'customer_name',
        'customer_company',
        'sales_person_id',
        'product_id',
        'quantity',
        'unit_price',
        'discount_amount',
        'total_amount',
        'profit_amount',
        'channel',
        'status',
        'sold_at',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'integer',
        'discount_amount' => 'integer',
        'total_amount' => 'integer',
        'profit_amount' => 'integer',
        'sold_at' => 'datetime',
    ];

    public function salesPerson(): BelongsTo
    {
        return $this->belongsTo(SalesPerson::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
