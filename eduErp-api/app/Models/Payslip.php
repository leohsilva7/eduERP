<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payslip extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    // Uma folha de pagamento pertence a um funcionário 1:N
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    // Uma Folha de Pagamento de uma Conta A Pagar 1:1
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class, 'payslip_id', 'id');
    }
}
