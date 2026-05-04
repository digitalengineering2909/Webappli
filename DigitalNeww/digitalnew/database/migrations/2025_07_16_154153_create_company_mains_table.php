<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('company_main', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_gst_id')->constrained('company_gst')->onDelete('cascade');
            $table->string('logo')->nullable();
            $table->string('header')->nullable();
            $table->string('footer')->nullable();
            $table->string('mobile_no2')->nullable();
            $table->string('color')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('company_main');
    }
};