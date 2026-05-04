<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('salary_run_items', function (Blueprint $table) {
            $table->decimal('hra_amount', 12, 2)->default(0)->after('basic_amount');
            $table->decimal('conveyance_amount', 12, 2)->default(0)->after('hra_amount');
            $table->decimal('medical_amount', 12, 2)->default(0)->after('conveyance_amount');
            $table->decimal('mobile_recharge_amount', 12, 2)->default(0)->after('medical_amount');
            $table->decimal('fooding_allowance_amount', 12, 2)->default(0)->after('mobile_recharge_amount');
            $table->decimal('outstation_allowance_amount', 12, 2)->default(0)->after('fooding_allowance_amount');
            $table->decimal('other_allowance_amount', 12, 2)->default(0)->after('outstation_allowance_amount');
        });
    }

    public function down(): void
    {
        Schema::table('salary_run_items', function (Blueprint $table) {
            $table->dropColumn([
                'hra_amount',
                'conveyance_amount',
                'medical_amount',
                'mobile_recharge_amount',
                'fooding_allowance_amount',
                'outstation_allowance_amount',
                'other_allowance_amount',
            ]);
        });
    }
};
