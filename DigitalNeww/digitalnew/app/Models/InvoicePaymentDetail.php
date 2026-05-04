<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InvoicePaymentDetail extends Model
{
    use HasFactory;

    protected $table = 'invoice_payment_details';

    protected $fillable = [
        'payment_date',
        'payment_mode',
        'account_no',
        'amount',
        'reference_no',
        'remarks',
        'photo',
        'item_id',
        'created_by',
        'project_no',
        'tds_amount',
        'other_amount',
        'amount_type',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'decimal:2',
        'tds_amount' => 'decimal:2',
        'other_amount' => 'decimal:2',
    ];

    // Relationship with total_sell_invoice
    public function invoice()
    {
        return $this->belongsTo(TotalSellInvoice::class, 'item_id');
    }

    // Relationship with amount_type (without foreign key constraint)
    public function amountType()
    {
        return $this->belongsTo(AmountType::class, 'amount_type');
    }
}
