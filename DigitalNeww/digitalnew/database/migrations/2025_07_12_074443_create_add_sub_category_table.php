<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAddSubCategoryTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('add_sub_category', function (Blueprint $table) {
            $table->id();

            $table->string('category_name'); // You are storing the category name as string (not foreign key)
            $table->string('sub_category');
            $table->text('description')->nullable();
            $table->string('photo'); // Stores file path like: sub_category/filename.jpg

            $table->timestamps(); // Adds created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('add_sub_category');
    }
}
