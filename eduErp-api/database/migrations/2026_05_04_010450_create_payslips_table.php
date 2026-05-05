<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payslips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')
                ->constrained('employees')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->decimal('base_salary');
            $table->date('date_reference');
            $table->unsignedInteger('hours_extra')->nullable();
            $table->decimal('INSS');
            $table->decimal('IRRF');
            $table->decimal('benefits');
            $table->decimal('others');
            $table->decimal('net_salary');

            $table->unique(['employee_id', 'date_reference']);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payslips');
    }
};
