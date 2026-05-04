<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_run_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salary_run_id')->constrained('salary_runs')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->boolean('is_skipped')->default(false);
            $table->decimal('basic_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->decimal('credits_total', 12, 2)->default(0);
            $table->decimal('debits_total', 12, 2)->default(0);
            $table->decimal('ot_hours', 8, 2)->default(0);
            $table->decimal('ot_amount', 12, 2)->default(0);
            $table->decimal('pf_amount', 12, 2)->default(0);
            $table->decimal('esi_amount', 12, 2)->default(0);
            $table->decimal('gross_amount', 12, 2)->default(0);
            $table->decimal('net_amount', 12, 2)->default(0);
            $table->json('calculation_meta')->nullable();
            $table->timestamps();

            $table->unique(['salary_run_id', 'employee_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_run_items');
    }
};

