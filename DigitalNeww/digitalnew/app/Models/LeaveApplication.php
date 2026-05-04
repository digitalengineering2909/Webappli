<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class LeaveApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'start_date',
        'end_date',
        'leave_type',
        'reason',
        'status',
        'leave_category',
        'parent_leave_id',
        'total_days',
        'approved_by',
        'approved_at',
        'rejection_reason',
        'is_editable',
        'recommendation_status',
        'recommendation_by',
        'recommendation_at',
        'location_head_forwarding_status',
        'location_head_forwarded_by',
        'location_head_forwarded_at',
        'hr_approval_status',
        'hr_approved_by',
        'hr_approved_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
        'recommendation_at' => 'datetime',
        'location_head_forwarded_at' => 'datetime',
        'hr_approved_at' => 'datetime',
        'is_editable' => 'boolean',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function recommendationBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recommendation_by');
    }

    public function locationHeadForwardedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'location_head_forwarded_by');
    }

    public function hrApprovedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hr_approved_by');
    }

    public function parentLeave(): BelongsTo
    {
        return $this->belongsTo(LeaveApplication::class, 'parent_leave_id');
    }

    public function extensions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(LeaveApplication::class, 'parent_leave_id')->where('leave_category', 'extension');
    }

    public function earlyReturns(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(LeaveApplication::class, 'parent_leave_id')->where('leave_category', 'early_return');
    }

    public function leaveTypes(): BelongsToMany
    {
        return $this->belongsToMany(LeaveType::class, 'leave_application_leave_types')
            ->withPivot('days')
            ->withTimestamps();
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function getTotalDaysAttribute(): int
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }
}

