<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TotalItemConsumption extends Model
{
    protected $table = 'total_item_consumption';

    protected $fillable = [
        'company_name',
        'gst_number',
        'project_name',
        'project_no',
        'add_project_id',
    ];
}

