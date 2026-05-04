<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectExpense extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_invoice_id',
        'company_name',
        'project_name',
        'project_expense',
        'rate',
        'quantity',
        'cgst',
        'sgst',
        'igst',
        'amount',
        'total_amount',
        'delivery_challan',
        'date',
        'hsn_code'
    ];

    protected $casts = [
        'date' => 'date',
        'rate' => 'decimal:2',
        'quantity' => 'decimal:2',
        'cgst' => 'decimal:2',
        'sgst' => 'decimal:2',
        'igst' => 'decimal:2',
        'amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function purchaseInvoice(): BelongsTo
    {
        return $this->belongsTo(PurchaseInvoice::class);
    }
}