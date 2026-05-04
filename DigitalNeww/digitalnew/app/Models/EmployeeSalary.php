<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeSalary extends Model
{
    use HasFactory;

    protected $table = 'employee_salary_histories';

    protected $fillable = [
        'employee_id',
        'amount', // basic salary
        'total_amount',
        'effective_from',
        'effective_to',
        'changed_by',
        'notes',
        'ot_applicable',
    ];

    protected $casts = [
        'effective_from' => 'date',
        'effective_to' => 'date',
        'amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'ot_applicable' => 'boolean',
    ];

    /**
     * Boot method to auto-update employees table when salary is created/updated
     */
    protected static function boot()
    {
        parent::boot();

        // After creating a new salary entry, update employees table if it's the active one
        static::created(function ($salary) {
            if (is_null($salary->effective_to)) {
                $salary->employee->update(['salary' => $salary->amount]);
            }
        });

        // After updating, sync employees table if this becomes the active salary
        static::updated(function ($salary) {
            if (is_null($salary->effective_to)) {
                $salary->employee->update(['salary' => $salary->amount]);
            }
        });
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function changedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}

