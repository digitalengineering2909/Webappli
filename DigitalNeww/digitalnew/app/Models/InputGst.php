<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InputGst extends Model
{
    use HasFactory;

    protected $table = 'input_gst';

    protected $fillable = [
        'payment_date',
        'igst',
        'cgst',
        'sgst',
        'amount',
        'total_amount',
        'remarks',
        'photo',
        'item_id',
        'status',
        'created_by',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'igst' => 'decimal:2',
        'cgst' => 'decimal:2',
        'sgst' => 'decimal:2',
        'amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    // Relationship with total_sell_invoice
    public function invoice()
    {
        return $this->belongsTo(TotalSellInvoice::class, 'item_id');
    }

    // Relationship with user who created the record
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
