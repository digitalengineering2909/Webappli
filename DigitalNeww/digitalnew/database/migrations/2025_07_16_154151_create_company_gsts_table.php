<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('company_gst', function (Blueprint $table) {
            $table->id();
            $table->string('gst_state_code');
            $table->string('gst_number')->unique();
            $table->string('company_name');
            $table->string('pan_no')->nullable();
            $table->string('tan_no')->nullable();
            $table->string('mobile_no');
            $table->string('state_name');
            $table->string('email_id');
            $table->string('deals_in')->nullable();
            $table->string('pin_code');
            $table->text('address');
            $table->text('remarks')->nullable();
            $table->date('company_established');
            $table->string('designation');
            $table->string('time_attension')->nullable();
            $table->string('city')->nullable();
            $table->enum('company_gst_type', ['GST', 'NON GST'])->default('GST');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('company_gst');
    }
};