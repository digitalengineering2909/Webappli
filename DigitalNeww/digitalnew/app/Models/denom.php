<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Denom extends Model
{
    protected $table = 'denom';

    protected $fillable = [
        'denom_name',
        'denom_shortname',
        'description',
        'created_date'
    ];

    public $timestamps = false; // or true if using Laravel timestamps
}
