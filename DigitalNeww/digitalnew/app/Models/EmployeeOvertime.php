<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class EmployeeOvertime extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'ot_date',
        'hours',
        'rate',
        'amount',
        'description',
        'created_by',
        'manager_approved',
        'manager_approved_by',
        'manager_approved_at',
        'is_approved',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'ot_date' => 'date',
        'hours' => 'decimal:2',
        'rate' => 'decimal:2',
        'amount' => 'decimal:2',
        'manager_approved' => 'boolean',
        'manager_approved_at' => 'datetime',
        'is_approved' => 'boolean',
        'approved_at' => 'datetime',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function managerApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_approved_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}

