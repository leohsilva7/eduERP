<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sale extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    public function productSales(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_table', 'sale_id', 'product_id')
            ->withPivot(['date_hour', 'unit_value', 'quantity'])
            ->withTimestamps();
    }
}
