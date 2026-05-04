<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubGst extends Model
{
    protected $table = 'sub_gst';

    protected $fillable = [
        'company_name',
        'department',
        'officer_name',
        'remarks',
        'gst_number',
        'mobile_no',
        'created_by',
        'status'
    ];
}
