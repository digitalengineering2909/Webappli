<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $table = 'brand';
    public $timestamps = false; // Because we are using created_at manually
    protected $fillable = ['brand_name', 'description', 'file_name'];
}

