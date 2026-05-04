<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalaryRunItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'salary_run_id',
        'employee_id',
        'is_skipped',
        'present_days',
        'total_days',
        'leave_days',
        'emergency_leave_days',
        'holiday_days',
        'leave_deduction_amount',
        'basic_amount',
        'hra_amount',
        'conveyance_amount',
        'medical_amount',
        'mobile_recharge_amount',
        'fooding_allowance_amount',
        'outstation_allowance_amount',
        'other_allowance_amount',
        'total_amount',
        'credits_total',
        'debits_total',
        'ot_hours',
        'ot_amount',
        'pf_amount',
        'esi_amount',
        'professional_tax_amount',
        'gross_amount',
        'net_amount',
        'attendance_deduction_amount',
        'attendance_deduction_hours',
        'expected_hours',
        'actual_hours',
        'shortfall_hours',
        'calculation_meta',
    ];

    protected $casts = [
        'is_skipped' => 'boolean',
        'calculation_meta' => 'array',
        'present_days' => 'decimal:2',
        'total_days' => 'integer',
        'leave_days' => 'decimal:2',
        'emergency_leave_days' => 'decimal:2',
        'holiday_days' => 'integer',
        'leave_deduction_amount' => 'decimal:2',
        'basic_amount' => 'decimal:2',
        'hra_amount' => 'decimal:2',
        'conveyance_amount' => 'decimal:2',
        'medical_amount' => 'decimal:2',
        'mobile_recharge_amount' => 'decimal:2',
        'fooding_allowance_amount' => 'decimal:2',
        'outstation_allowance_amount' => 'decimal:2',
        'other_allowance_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'credits_total' => 'decimal:2',
        'debits_total' => 'decimal:2',
        'ot_hours' => 'decimal:2',
        'ot_amount' => 'decimal:2',
        'pf_amount' => 'decimal:2',
        'esi_amount' => 'decimal:2',
        'professional_tax_amount' => 'decimal:2',
        'gross_amount' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'attendance_deduction_amount' => 'decimal:2',
        'attendance_deduction_hours' => 'decimal:2',
        'expected_hours' => 'decimal:2',
        'actual_hours' => 'decimal:2',
        'shortfall_hours' => 'decimal:2',
    ];

    public function run(): BelongsTo
    {
        return $this->belongsTo(SalaryRun::class, 'salary_run_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function components(): HasMany
    {
        return $this->hasMany(SalaryRunItemComponent::class);
    }
}

