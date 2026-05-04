<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDenomTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('denom', function (Blueprint $table) {
            $table->id();
            $table->string('denom_name');
            $table->string('denom_shortname');
            $table->string('description');
            $table->timestamp('created_date')->useCurrent(); // Automatically sets current timestamp on creation
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('denom');
    }
}
