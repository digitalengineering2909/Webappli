<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryTypeEmployee extends Model
{
    use HasFactory;

    protected $table = 'salary_type_employee';

    protected $fillable = [
        'salary_type_id',
        'employee_id',
        'project_id',
        'amount',
        'amount_type',
        'percentage',
        'effective_month',
        'is_enabled',
        'enabled_month',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'percentage' => 'decimal:2',
        'effective_month' => 'date',
        'is_enabled' => 'boolean',
    ];

    public function salaryType(): BelongsTo
    {
        return $this->belongsTo(SalaryType::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(\App\Models\AddProject::class, 'project_id');
    }
}

