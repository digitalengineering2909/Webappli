<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salary_run_item_components', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salary_run_item_id')->constrained('salary_run_items')->cascadeOnDelete();
            $table->foreignId('salary_type_id')->nullable()->constrained('salary_types')->nullOnDelete();
            $table->enum('entry_type', ['credit', 'debit']);
            $table->decimal('amount', 12, 2);
            $table->string('source')->default('global'); // global, override, ot, pf, esi, manual
            $table->string('label')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_run_item_components');
    }
};

