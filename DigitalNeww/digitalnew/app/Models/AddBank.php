<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AddBank extends Model
{
    protected $table = 'add_bank';

    protected $fillable = [
        'bank_name',
        'description',
        'created_date',
    ];

    public $timestamps = true;
}
