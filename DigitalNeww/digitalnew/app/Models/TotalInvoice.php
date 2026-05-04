<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TotalInvoice extends Model
{
    use HasFactory;

    protected $table = 'total_invoice';

    protected $fillable = [
        'company_name_gst',
        'invoice_no',
        'invoice_date',
        'name',
        'pan_card',
        'expense_type',
        'sub_expense',
        'igst',
        'cgst',
        'sgst',
        'total_gst',
        'amount',
        'total_amount',
        'pdf_file_path',
        'payment_status',
        'pay_amount',
        'financial_year',
        'invoice_month',
        'input_igst',
        'input_cgst',
        'input_sgst',
        'input_date',
        'input_gst_payment_status',
        'gst_received_amount',
        'created_by',
        'post_id',
        'post_name',
        'wing_id',
        'department_id',
    ];

    /**
     * Get the post associated with this invoice.
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(CreatePost::class, 'post_id');
    }

    /**
     * Get the wing associated with this invoice.
     */
    public function wing(): BelongsTo
    {
        return $this->belongsTo(Wing::class, 'wing_id');
    }

    /**
     * Get the department associated with this invoice.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(NewDepartment::class, 'department_id');
    }

    /**
     * Get the creator user associated with this invoice.
     */
    public function creator_data(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
