<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseRequest extends Model
{
    protected $fillable = [
        'employee_id',
        'location_id',
        'request_date',
        'description',
        'client_name',
        'project_name',
        'amount',
        'attachment',
        'attachment_type',
        'qr_attachment',
        'qr_attachment_type',
        'status',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
        'gst_type',
        'location_head_approval_status',
        'location_head_approved_by',
        'location_head_approved_at',
        'location_head_notes',
        'hr_approval_status',
        'hr_approved_by',
        'hr_approved_at',
        'hr_notes',
        'director_approval_status',
        'director_approved_by',
        'director_approved_at',
        'director_notes',
        'needs_multilevel_approval',
        'edit_count',
        'is_editable',
        'is_finalized',
        'finalized_by',
        'finalized_at',
        'is_submitted',
        'submitted_by',
        'submitted_at',
        'is_returned',
        'returned_by',
        'returned_at',
        'return_notes',
        'expense_type',
        'expense_name',
    ];

    protected $casts = [
        'request_date' => 'date',
        'reviewed_at'  => 'datetime',
        'location_head_approved_at' => 'datetime',
        'hr_approved_at' => 'datetime',
        'director_approved_at' => 'datetime',
        'finalized_at' => 'datetime',
        'submitted_at' => 'datetime',
        'returned_at' => 'datetime',
        'amount'       => 'decimal:2',
        'needs_multilevel_approval' => 'boolean',
        'is_editable' => 'boolean',
        'is_finalized' => 'boolean',
        'is_submitted' => 'boolean',
        'is_returned' => 'boolean',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function locationHeadApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'location_head_approved_by');
    }

    public function hrApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hr_approved_by');
    }

    public function directorApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'director_approved_by');
    }

    public function finalizedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'finalized_by');
    }

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function returnedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'returned_by');
    }

    public function payments()
    {
        return $this->hasMany(PurchaseRequestPayment::class)->orderBy('paid_at', 'asc');
    }

    public function edits()
    {
        return $this->hasMany(PurchaseRequestEdit::class);
    }

    public function totalPaid(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    public function remainingAmount(): float
    {
        return max(0, (float) $this->amount - $this->totalPaid());
    }


    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            'approved' => 'success',
            'rejected' => 'danger',
            default    => 'warning',
        };
    }
}
