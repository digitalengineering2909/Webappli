<?php

// app/Models/AddCategory.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AddCategory extends Model
{
    protected $table = 'add_category';

    protected $fillable = [
        'category_name',
        'description',
        'photo',
    ];
}

