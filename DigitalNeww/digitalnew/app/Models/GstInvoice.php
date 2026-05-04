<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GstInvoice extends Model
{
    use HasFactory;

    protected $table = 'gst_invoice';

    protected $fillable = [
        'company_name_gst',
        'invoice_no',
        'invoice_date',
        'expense_type',
        'sub_expense',
        'igst',
        'cgst',
        'sgst',
        'amount',
        'total_amount',
        'created_by',
    ];
}
