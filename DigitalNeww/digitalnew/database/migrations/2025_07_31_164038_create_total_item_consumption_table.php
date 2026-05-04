<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTotalItemConsumptionTable extends Migration
{
    public function up()
    {
        Schema::create('total_item_consumption', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('gst_number');
            $table->string('project_name');
            $table->string('project_no');
            $table->unsignedBigInteger('add_project_id');
            $table->timestamps();

            // Foreign key reference (optional but recommended)
            $table->foreign('add_project_id')->references('id')->on('add_projects')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('total_item_consumption');
    }
}
