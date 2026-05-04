<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryType extends Model
{
    use HasFactory;

    protected $fillable = [
        'entry_type',
        'name',
        'description',
        'amount',
        'is_selected',
        'created_by',
        'created_for_month',
    ];

    protected $casts = [
        'entry_type' => 'string',
        'amount' => 'decimal:2',
        'is_selected' => 'boolean',
        'created_for_month' => 'date',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function employeeOverrides()
    {
        return $this->hasMany(SalaryTypeEmployee::class);
    }
}

