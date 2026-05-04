<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Entry extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected $casts = [
        'is_outflow' => 'boolean',
    ];

    // Uma Entrada Pertence a um Produto (Um Produto pode ter Várias Entradas) 1:N
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}
