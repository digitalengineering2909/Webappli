<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DirectExpense extends Model
{
    use HasFactory;

    protected $table = 'direct_expense';

    protected $fillable = [
        'expense_type',   // name of expense
        'description',
        'type',           // direct or indirect
        'created_date',
    ];

    public $timestamps = true;
}
