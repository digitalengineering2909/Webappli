<?php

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
        Schema::create('work_item_employee_assignments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('work_item_id');
            $table->unsignedBigInteger('quotation_item_id');
            $table->unsignedBigInteger('employee_id'); // User ID of employee
            $table->date('assign_date');
            $table->text('description');
            $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending');
            $table->timestamps();
            
            $table->foreign('work_item_id')->references('id')->on('quotation_work_items')->onDelete('cascade');
            $table->foreign('quotation_item_id')->references('id')->on('quotations')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('users')->onDelete('cascade');
            $table->index('employee_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_item_employee_assignments');
    }
};
