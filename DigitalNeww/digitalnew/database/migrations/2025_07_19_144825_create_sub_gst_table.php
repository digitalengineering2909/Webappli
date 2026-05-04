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
        Schema::create('sub_gst', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('department');
            $table->string('officer_name');
            $table->string('remarks');
            $table->string('gst_number')->nullable(); // New column
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_gst');
    }
};
