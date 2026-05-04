<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TotalSellInvoice extends Model
{
    use HasFactory;

    protected $table = 'total_sell_invoice';

    protected $fillable = [
        'company_name',
        'invoice_no',
        'invoice_date',
        'display_invoice_date',
        'amount',
        'gst_amount',
        'total_amount',
        'created_by',
        'created_date',
        'financial_year',
        'invoice_month',
        'total_igst',
        'total_cgst',
        'total_sgst',
        'gstr_financial_year',
        'gstr_quarter',
        'quotation_no',
        'project_no',
        'pay_amount',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'display_invoice_date' => 'date',
        'created_date' => 'date',
        'amount' => 'decimal:2',
        'gst_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'total_igst' => 'decimal:2',
        'total_cgst' => 'decimal:2',
        'total_sgst' => 'decimal:2',
        'pay_amount' => 'decimal:2',
    ];

    // Relationship with payment details
    public function paymentDetails()
    {
        return $this->hasMany(InvoicePaymentDetail::class, 'item_id');
    }
}
