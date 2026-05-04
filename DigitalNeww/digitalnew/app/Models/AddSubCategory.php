<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AddSubCategory extends Model
{
    use HasFactory;

    protected $table = 'add_sub_category';

    protected $fillable = [
        'category_name',
        'sub_category',
        'description',
        'photo'
    ];
}

