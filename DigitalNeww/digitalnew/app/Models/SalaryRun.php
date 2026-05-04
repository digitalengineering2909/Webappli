<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalaryRun extends Model
{
    use HasFactory;

    protected $fillable = [
        'run_month',
        'status',
        'total_employees',
        'processed_employees',
        'skipped_employees',
        'total_gross',
        'total_net',
        'approved_by',
        'approved_at',
        'locked_at',
        'created_by',
    ];

    protected $casts = [
        'run_month' => 'date',
        'approved_at' => 'datetime',
        'locked_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(SalaryRunItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopeForMonth($query, \Carbon\Carbon $month)
    {
        return $query->where('run_month', $month->copy()->startOfMonth()->format('Y-m-d'));
    }

    public function isLocked(): bool
    {
        return $this->status === 'locked';
    }

    public function isApproved(): bool
    {
        return in_array($this->status, ['approved', 'locked']);
    }
}

