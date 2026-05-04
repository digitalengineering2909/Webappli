<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_runs', function (Blueprint $table) {
            $table->id();
            $table->date('run_month')->index(); // first day of month
            $table->string('status')->default('draft'); // draft, approved, locked
            $table->integer('total_employees')->default(0);
            $table->integer('processed_employees')->default(0);
            $table->integer('skipped_employees')->default(0);
            $table->decimal('total_gross', 14, 2)->default(0);
            $table->decimal('total_net', 14, 2)->default(0);
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('locked_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique('run_month');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_runs');
    }
};

