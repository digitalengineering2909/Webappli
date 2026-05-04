<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkItemAssignment extends Model
{
    protected $fillable = [
        'work_item_id',
        'quotation_item_id',
        'assign_date',
        'employee_ids',
        'employees_names',
        'description'
    ];

    protected $casts = [
        'assign_date' => 'date',
        'employee_ids' => 'array'
    ];

    public function workItem(): BelongsTo
    {
        return $this->belongsTo(QuotationWorkItem::class, 'work_item_id');
    }

    public function quotationItem(): BelongsTo
    {
        return $this->belongsTo(Quotation::class, 'quotation_item_id');
    }
}
