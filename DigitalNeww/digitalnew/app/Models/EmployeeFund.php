<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeFund extends Model
{
    use HasFactory;

    protected $table = 'employee_funds';

    protected $fillable = [
        'employee_id',
        'amount',
        'given_date',
        'purpose',
        'status',
        'reference_no',
        'created_by',
        'transaction_id',
    ];

    /**
     * Get the employee who received the fund.
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    /**
     * Get the user who created the record.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
