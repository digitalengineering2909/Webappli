<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gst extends Model
{
    use HasFactory;

    // Table name if not plural
    protected $table = 'gst';

    // Mass assignable fields
    protected $fillable = [
        'gst_percentage',
        'description',
    ];
}
