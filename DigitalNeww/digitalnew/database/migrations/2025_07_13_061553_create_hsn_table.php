<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHsnTable extends Migration
{
    public function up()
    {
        Schema::create('hsn', function (Blueprint $table) {
            $table->id();
            $table->string('hsn_code', 10);
            $table->string('gst_percentage');
            $table->string('description');
            $table->timestamps(); // For created_at and updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('hsn');
    }
}

