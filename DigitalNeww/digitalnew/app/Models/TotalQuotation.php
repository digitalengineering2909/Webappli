<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TotalQuotation extends Model
{
    protected $fillable = [
        'company_name', 'gst_number', 'quotation_no', 'quotation_date', 'display_bq_date',
        'project_name_no', 'amount', 'total_amount', 'igst', 'cgst', 'sgst',
        'roundoff_amount',
        'authorized', 'financial_year', 'month', 'validity', 'delivery_days',
        'inquiry_no', 'inquiry_date', 'gst_type', 'work_order_status',
        'pbg_status', 'stage', 'project_no', 'quotation_type', 'warranty', 'created_by',
        'work_start_date', 'work_start_description', 'work_end_date', 'work_end_description',
    ];
    
    protected $casts = [
        'quotation_date' => 'date',
        'display_bq_date' => 'date',
        'inquiry_date' => 'date',
        'work_start_date' => 'date',
        'work_end_date' => 'date',
    ];
    
    public function items(): HasMany
    {
        return $this->hasMany(Quotation::class, 'total_quotation_id');
    }

    /**
     * Get the project associated with this quotation via project_no
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(AddProject::class, 'project_no', 'project_no');
    }

    /**
     * Get the user who created this quotation
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    /**
     * Get the company (client) for this quotation
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(CompanyGst::class, 'company_name', 'company_name');
    }
}