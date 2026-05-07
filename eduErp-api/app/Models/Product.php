<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int stock_current
 * @property int stock_min
 * @property int stock_max
 */
class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    // Um Produto Pertence a um Fornecedor (partner com is_supplier === true)
    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class, 'partner_id', 'id');
    }

    public function productSales(): BelongsToMany
    {
        return $this->belongsToMany(Sale::class, 'product_sale', 'product_id', 'sale_id')
            ->withPivot(['date_hour', 'unit_value', 'quantity'])
            ->withTimestamps();
    }
}
