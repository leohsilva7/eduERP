<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int id
 * @property bool is_supplier
 */
class Partner extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];

    protected $hidden = [
        'id',
    ];

    protected $casts = [
        'is_supplier' => 'boolean',
    ];

    // Um Fornecedor (parceiro com is_supplier === true) pode ter vários produtos 1:N
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'partner_id', 'id');
    }
}
