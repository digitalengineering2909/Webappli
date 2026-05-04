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
        Schema::table('employee_documents', function (Blueprint $table) {
            $table->foreignId('document_category_id')->nullable()->after('employee_id')->constrained()->onDelete('set null');
            $table->foreignId('sub_document_category_id')->nullable()->after('document_category_id')->constrained()->onDelete('set null');
            $table->foreignId('sub_sub_document_category_id')->nullable()->after('sub_document_category_id')->constrained()->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_documents', function (Blueprint $table) {
            $table->dropForeign(['document_category_id']);
            $table->dropForeign(['sub_document_category_id']);
            $table->dropForeign(['sub_sub_document_category_id']);
            $table->dropColumn(['document_category_id', 'sub_document_category_id', 'sub_sub_document_category_id']);
        });
    }
};
