<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoreQualification extends Model
{
    protected $table = 'core_qualifications';

    protected $fillable = [
        'qualification_name',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
