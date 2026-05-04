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
        Schema::create('invoice_payment_details', function (Blueprint $table) {
            $table->id();
            $table->date('payment_date');
            $table->string('payment_mode');
            $table->string('account_no')->nullable(); // Not required for sell invoices
            $table->decimal('amount', 15, 2);
            $table->string('reference_no')->nullable();
            $table->text('remarks')->nullable();
            $table->string('photo')->nullable(); // File upload
            $table->unsignedBigInteger('item_id'); // Foreign key to total_sell_invoice
            $table->string('created_by')->nullable();
            $table->string('project_no')->nullable();
            $table->decimal('tds_amount', 15, 2)->default(0); // TDS field
            $table->decimal('other_amount', 15, 2)->default(0); // Other amount field
            $table->unsignedBigInteger('amount_type')->nullable(); // Foreign key to amount_types
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('item_id')->references('id')->on('total_sell_invoice')->onDelete('cascade');
            // Note: amount_type foreign key constraint removed to match manual table creation
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_payment_details');
    }
};
