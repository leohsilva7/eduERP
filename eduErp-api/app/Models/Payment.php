<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property PaymentStatus status;
 */
class Payment extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [
        'updated_at',
        'created_at',
        'deleted_at',
    ];

    protected $casts = [
        'status' => PaymentStatus::class,
        'price' => 'decimal:2',
    ];

    // Uma Conta a Pagar pode Pertencer a uma Folha de Pagamento 1:1
    public function payslip(): BelongsTo
    {
        return $this->belongsTo(Payslip::class, 'payslip_id', 'id');
    }
}
