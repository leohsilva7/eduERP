<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductSale extends Pivot
{
    use SoftDeletes;

    protected $table = 'product_sale';

    protected $guarded = [];
}
