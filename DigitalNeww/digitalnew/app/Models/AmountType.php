<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AmountType extends Model
{
    use HasFactory;

    protected $table = 'amount_types';

    protected $fillable = [
        'amount_type',
        'description',
        'created_by',
    ];

    // Relationship with user (without foreign key constraint)
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
