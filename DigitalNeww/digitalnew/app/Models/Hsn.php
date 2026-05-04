<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hsn extends Model
{
    use HasFactory;

    protected $table = 'hsn';

    protected $fillable = [
        'hsn_code',
        'gst_percentage',
        'description',
    ];
}

