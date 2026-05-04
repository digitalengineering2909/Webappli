<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;

    protected $table = 'states'; // optional, if you follow Laravel naming conventions

    protected $fillable = [
        'state_name',
        'state_gst',
        'location',
        'remarks',
    ];
}
