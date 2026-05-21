<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Entry;
use App\Models\Partner;
use App\Models\Payment;
use App\Models\Payslip;
use App\Models\Product;
use App\Models\Receipt;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->seedUser();
        $this->seedPartner();
        $this->seedProduct();
        $this->seedEntry();
        $this->seedEntry();
        $this->seedEmployee();
        $this->seedPayslips();
        $this->seedPayments();
        $this->seedSales();
        $this->seedReceipts();
    }

    public function seedUser(): void
    {
        User::factory(10)->create();
    }

    public function seedPartner(): void
    {
        Partner::factory(10)->create();
    }

    public function seedProduct(): void
    {
        Product::factory(10)->create();
    }

    public function seedEntry(): void
    {
        Entry::factory(10)->create();
    }

    public function seedEmployee(): void
    {
        Employee::factory(10)->create();
    }

    public function seedPayslips(): void
    {
        Payslip::factory(30)->create();
    }

    public function seedPayments(): void
    {
        Payment::factory(10)->create();
    }

    public function seedSales(): void
    {
        Sale::factory(10)->create();
    }

    public function seedReceipts(): void
    {
        Receipt::factory(10)->create();
    }
}
