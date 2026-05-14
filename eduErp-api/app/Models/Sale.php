<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'date_hour' => 'datetime',
    ];

    public function productSales(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_sale', 'sale_id', 'product_id')
            ->withPivot(['date_hour', 'unit_value', 'quantity'])
            ->withTimestamps();
    }

    public function receipt(): HasOne
    {
        return $this->hasOne(Receipt::class, 'sale_id', 'id');
    }
}
