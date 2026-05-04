<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseDetail extends Model
{
    use HasFactory;

    protected $table = 'details_purchase_invoice';

    protected $fillable = [
        'description',
        'name',
        'pan_card',
        'capacity',
        'hsn',
        'denom',
        'quantity',
        'sell_quantity',
        'stock_balance',
        'created_invoice_qty',
        'cost_price',
        'igst',
        'cgst',
        'sgst',
        'amount',
        'total_amount',
        'mrp',
        'selling_price',
        'item_category',
        'item_subcategory',
        'brand',
        'company_name_gst',
        'expiry_date',
        'item_serial_no',
        'additional_remarks',
        'project_name',
        'purchase_type',
        'expense_type',
        'sub_expense_type',
        'invoice_number',
        'invoice_date',
        'pdf_file_path',
        'financial_year',
        'invoice_month',
        'location',
        'address',
        'project_expense',
        'quotation_no',
        'additional',
        'include',
        'inquiry_no',
        'inquiry_date',
        'validity',
        'delivery_day',
        'gst_type',
        'total_invoice_id',
        'post_id',
        'post_name',
        'wing_id',
        'department_id',
    ];

    /**
     * Get the post associated with this purchase detail.
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(CreatePost::class, 'post_id');
    }

    /**
     * Get the wing associated with this purchase detail.
     */
    public function wing(): BelongsTo
    {
        return $this->belongsTo(Wing::class, 'wing_id');
    }

    /**
     * Get the department associated with this purchase detail.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(NewDepartment::class, 'department_id');
    }
}
