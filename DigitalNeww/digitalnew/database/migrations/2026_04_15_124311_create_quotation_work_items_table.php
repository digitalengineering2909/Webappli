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
        Schema::create('quotation_work_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quotation_item_id');
            $table->string('quotation_no');
            $table->text('item_description');
            $table->string('model_no')->nullable();
            $table->decimal('qty', 10, 2)->default(1);
            $table->text('remarks')->nullable();
            $table->timestamps();
            
            $table->foreign('quotation_item_id')->references('id')->on('quotations')->onDelete('cascade');
            $table->index('quotation_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotation_work_items');
    }
};
