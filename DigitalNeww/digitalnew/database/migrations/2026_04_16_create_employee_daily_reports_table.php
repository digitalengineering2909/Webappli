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
        Schema::create('employee_daily_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id'); // User ID
            $table->date('report_date');
            $table->text('report_content'); // What employee did today
            $table->unsignedBigInteger('work_assignment_id')->nullable(); // Link to work assignment if any
            $table->timestamps();
            
            $table->foreign('employee_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('work_assignment_id')->references('id')->on('work_item_employee_assignments')->onDelete('set null');
            $table->index('employee_id');
            $table->index('report_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_daily_reports');
    }
};
