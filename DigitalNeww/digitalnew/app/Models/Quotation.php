<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quotation extends Model
{
    protected $fillable = [
        'total_quotation_id', 'description', 'capacity', 'hsn', 'denom', 
        'quantity', 'stock_balance', 'cost_price', 'igst', 'cgst', 'sgst',
        'amount', 'total_amount', 'mrp', 'selling_price', 'item_category',
        'item_subcategory', 'brand', 'company_name', 'gst_number', 'expiry_date',
        'item_serial_no', 'additional_remarks', 'project_name', 'purchase_type',
        'expense_type', 'sub_expense_type', 'project_number', 'quotation_no',
        'invoice_date', 'pdf_file_path', 'financial_year', 'invoice_month',
        'validity', 'delivery_day', 'project_expense', 'inquiry_no', 'inquiry_date',
        'gst_type'
    ];
    
    public function totalQuotation(): BelongsTo
    {
        return $this->belongsTo(TotalQuotation::class);
    }

    public function workItems(): HasMany
    {
        return $this->hasMany(QuotationWorkItem::class, 'quotation_item_id');
    }
}