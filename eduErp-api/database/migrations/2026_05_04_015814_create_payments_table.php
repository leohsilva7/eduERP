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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payslip_id')
                ->nullable()
                ->constrained('payslips')
                ->cascadeOnUpdate()
                ->cascadeOnDelete();
            $table->date('payment_date')->index();
            $table->date('expires_date')->index();
            $table->decimal('price');
            $table->text('description');
            $table->string('status')->index();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
