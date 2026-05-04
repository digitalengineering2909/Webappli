<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeAttendanceSummary extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'month',
        'present_days',
        'sundays_count',
        'holidays_count',
        'total_days',
        'remarks',
        'created_by',
    ];

    protected $casts = [
        'month' => 'date',
        'present_days' => 'decimal:2',
        'sundays_count' => 'decimal:2',
        'holidays_count' => 'decimal:2',
        'total_days' => 'decimal:2',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

