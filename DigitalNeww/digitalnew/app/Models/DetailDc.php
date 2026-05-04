<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailDc extends Model
{
    protected $table = 'detail_dc';
    
    protected $fillable = [
        'total_dc_id',
        'dc_number',
        'company_name',
        'item_description',
        'hsn_code',
        'denom',
        'rate',
        'quantity',
        'amount',
        'cgst',
        'sgst',
        'igst',
        'total',
        'delivery_address',
        'delivery_address_id',
        'created_date',
        'created_by'
    ];

    public $timestamps = false;

    public function totalDc(): BelongsTo
    {
        return $this->belongsTo(TotalDc::class, 'total_dc_id');
    }
}
