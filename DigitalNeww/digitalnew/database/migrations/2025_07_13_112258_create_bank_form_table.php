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
        Schema::create('bank_form', function (Blueprint $table) {
            $table->id();
            $table->string('company_name')->nullable();
            $table->string('bank_name');
            $table->string('account_no')->nullable();
            $table->string('ifsc_code')->nullable();
            $table->string('swift_code')->nullable();
            $table->string('micr_code')->nullable();
            $table->string('branch_name')->nullable();
            $table->string('account_holder')->nullable();
            $table->string('category')->nullable();
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bank_form');
    }
};
