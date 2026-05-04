<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkItemEmployeeAssignment extends Model
{
    protected $fillable = [
        'work_item_id',
        'quotation_item_id',
        'employee_id',
        'assign_date',
        'description',
        'status',
        'completion_remarks',
        'completed_at'
    ];

    protected $casts = [
        'assign_date' => 'date',
        'completed_at' => 'datetime'
    ];

    public function workItem(): BelongsTo
    {
        return $this->belongsTo(QuotationWorkItem::class, 'work_item_id');
    }

    public function quotationItem(): BelongsTo
    {
        return $this->belongsTo(Quotation::class, 'quotation_item_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }
}
