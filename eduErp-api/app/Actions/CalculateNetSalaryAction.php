<?php

declare(strict_types=1);

namespace App\Actions;

readonly class CalculateNetSalaryAction
{
    private int $scale;

    public function __construct()
    {
        $this->scale = 4;
    }

    public function execute(
        string|int|float $salary,
        ?int $extraHours,
        string|int|float|null $inss,
        string|int|float|null $irrf,
        string|int|float|null $benefits,
        string|int|float|null $others,
    ): string {
        $baseSalary = (string) $salary;
        $hours = (string) ($extraHours ?? 0);
        $percInss = (string) ($inss ?? 0);
        $percIrrf = (string) ($irrf ?? 0);
        $percBen = (string) ($benefits ?? 0);
        $percOth = (string) ($others ?? 0);

        $hourlyRate = bcdiv($baseSalary, '160', $this->scale);
        $extraPay = bcmul($hourlyRate, $hours, $this->scale);

        // Função para calculos de porcentagem (sálario * porcentagem)
        $getVal = fn (string $p) => bcmul($baseSalary, bcdiv($p, '100', $this->scale), $this->scale);

        $totalEarnings = bcadd(bcadd($baseSalary, $extraPay, $this->scale), $getVal($percBen), $this->scale);

        $totalDeductions = bcadd(
            bcadd($getVal($percOth), $getVal($percInss), $this->scale),
            $getVal($percIrrf),
            $this->scale
        );

        return bcadd(bcsub($totalEarnings, $totalDeductions, $this->scale), '0', 2);
    }
}
