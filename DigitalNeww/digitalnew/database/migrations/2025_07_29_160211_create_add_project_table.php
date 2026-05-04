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
        Schema::create('add_project', function (Blueprint $table) {
            $table->id();
            $table->date('selecte_date');
            $table->string('project_no')->unique();
            $table->string('client');
            $table->string('gst')->nullable(); // separate GST field
            $table->string('department');
            $table->string('officer_name');
            $table->string('department_name'); // optional: combined version if needed
            $table->string('project_name');
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('value', 15, 2);
            $table->string('file_name')->nullable();
            $table->string('created_by')->nullable();
            $table->string('financial_year')->nullable();
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('add_project');
    }
};
