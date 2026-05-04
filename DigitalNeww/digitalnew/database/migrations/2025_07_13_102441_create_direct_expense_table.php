<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('direct_expense', function (Blueprint $table) {
        $table->id();
        $table->string('expense_type'); // <-- actual expense name
        $table->string('description');
        $table->enum('type', ['direct', 'indirect']); // <-- direct/indirect flag
        $table->timestamp('created_date')->useCurrent();
        $table->timestamps();
    });
    
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('direct_expense');
    }
};
