<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('salary_type_employee', function (Blueprint $table) {
            $table->unsignedBigInteger('project_id')->nullable()->after('employee_id');
            $table->foreign('project_id')->references('id')->on('add_project')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('salary_type_employee', function (Blueprint $table) {
            $table->dropForeign(['project_id']);
            $table->dropColumn('project_id');
        });
    }
};

