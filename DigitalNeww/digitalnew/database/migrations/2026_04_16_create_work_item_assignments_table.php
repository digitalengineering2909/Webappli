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
        Schema::create('work_item_assignments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('work_item_id');
            $table->unsignedBigInteger('quotation_item_id');
            $table->date('assign_date');
            $table->text('employee_ids'); // JSON array of employee IDs
            $table->text('employees_names'); // Comma-separated employee names
            $table->text('description');
            $table->timestamps();
            
            $table->foreign('work_item_id')->references('id')->on('quotation_work_items')->onDelete('cascade');
            $table->foreign('quotation_item_id')->references('id')->on('quotations')->onDelete('cascade');
            $table->index('assign_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_item_assignments');
    }
};
