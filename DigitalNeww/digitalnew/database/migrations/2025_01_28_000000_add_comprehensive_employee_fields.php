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
        Schema::table('employees', function (Blueprint $table) {
            // Personal Information Fields
            $table->string('passport_photo')->nullable()->after('name');
            $table->string('uan')->nullable()->after('employee_id');
            $table->string('esic')->nullable()->after('uan');
            $table->string('qualification')->nullable()->after('esic');
            $table->string('designation')->nullable()->after('qualification');
            $table->enum('gender', ['male', 'female', 'other'])->nullable()->after('date_of_birth');
            $table->string('nationality')->nullable()->after('gender');
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed'])->nullable()->after('nationality');
            $table->string('blood_group')->nullable()->after('marital_status');
            $table->text('body_identity_mark')->nullable()->after('blood_group');
            $table->string('father_name')->nullable()->after('body_identity_mark');
            
            // Contact Information
            $table->string('mobile_regular')->nullable()->after('phone');
            $table->string('mobile_emergency')->nullable()->after('mobile_regular');
            $table->text('present_address')->nullable()->after('address');
            $table->text('permanent_address')->nullable()->after('present_address');
            
            // Document Information
            $table->string('aadhar_card')->nullable()->after('aadhar_number');
            $table->string('pan_card')->nullable()->after('pan_number');
            
            // Nominee Information
            $table->string('nominee_name')->nullable()->after('pan_card');
            $table->string('nominee_relation')->nullable()->after('nominee_name');
            $table->string('nominee_aadhar')->nullable()->after('nominee_relation');
            
            // Bank Information
            $table->string('branch_name')->nullable()->after('ifsc_code');
            
            // Additional Information
            $table->text('remarks')->nullable()->after('notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'passport_photo',
                'uan',
                'esic',
                'qualification',
                'designation',
                'gender',
                'nationality',
                'marital_status',
                'blood_group',
                'body_identity_mark',
                'father_name',
                'mobile_regular',
                'mobile_emergency',
                'present_address',
                'permanent_address',
                'aadhar_card',
                'pan_card',
                'nominee_name',
                'nominee_relation',
                'nominee_aadhar',
                'branch_name',
                'remarks'
            ]);
        });
    }
};
