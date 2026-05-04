<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_type_employee', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salary_type_id')->constrained('salary_types')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->decimal('amount', 12, 2)->default(0);
            $table->boolean('is_enabled')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['salary_type_id', 'employee_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_type_employee');
    }
};

