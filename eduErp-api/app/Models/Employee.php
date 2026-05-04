<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    // Um Funcionário tem muitas folhas de pagamento 1:N
    public function payslips(): HasMany
    {
        return $this->hasMany(Payslip::class, 'employee_id', 'id');
    }
}
