<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Quotation extends Model
{
    use HasFactory;

    protected $table = 'total_quotations';
    protected $primaryKey = 'quotation_no';
    public $incrementing = false;

    protected $fillable = [
        'quotation_no',
        'company_name_gst',
        'quotation_date',
        'invoice_number',
        'invoice_date',
        'project_name_no',
        'item_category',
        'item_subcategory',
        'description',
        'quantity',
        'unit',
        'rate',
        'amount',
        'total_amount',
        'financial_year',
        'month',
        'authorized'
    ];

    protected $casts = [
        'quotation_date' => 'date',
        'invoice_date' => 'date',
        'amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'rate' => 'decimal:2',
        'authorized' => 'boolean'
    ];

    // Scope for filtering
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['company_name_gst'] ?? false, fn($query, $company) =>
            $query->where('company_name_gst', $company));
        
        $query->when($filters['invoice_number'] ?? false, fn($query, $invoiceNo) =>
            $query->where('invoice_number', $invoiceNo));
            
        // Add other filters similarly...
    }
}