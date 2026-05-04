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
        Schema::table('total_quotations', function (Blueprint $table) {
            $table->date('display_bq_date')->nullable()->after('quotation_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('total_quotations', function (Blueprint $table) {
            $table->dropColumn('display_bq_date');
        });
    }
};
