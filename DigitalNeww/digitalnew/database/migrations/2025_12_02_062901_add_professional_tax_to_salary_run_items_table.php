<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('salary_run_items', function (Blueprint $table) {
            $table->decimal('professional_tax_amount', 12, 2)->default(0)->after('esi_amount');
        });
    }

    public function down(): void
    {
        Schema::table('salary_run_items', function (Blueprint $table) {
            $table->dropColumn('professional_tax_amount');
        });
    }
};
