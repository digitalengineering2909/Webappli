<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeDailyReport extends Model
{
    protected $fillable = [
        'employee_id',
        'report_date',
        'report_content',
        'work_assignment_id'
    ];

    protected $casts = [
        'report_date' => 'date'
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function workAssignment(): BelongsTo
    {
        return $this->belongsTo(WorkItemEmployeeAssignment::class, 'work_assignment_id');
    }
}
