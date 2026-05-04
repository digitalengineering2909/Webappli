<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDetailItemConsumptionIdToTotalDcTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('total_dc', function (Blueprint $table) {
            // Add column to store detail_item_consumption IDs as JSON array
            $table->json('detail_item_consumption_id')->nullable()->after('created_by');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('total_dc', function (Blueprint $table) {
            $table->dropColumn('detail_item_consumption_id');
        });
    }
}
