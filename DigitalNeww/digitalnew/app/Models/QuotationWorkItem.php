<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuotationWorkItem extends Model
{
    protected $fillable = [
        'quotation_item_id',
        'quotation_no',
        'work_type',
        'item_description',
        'model_no',
        'qty',
        'denom_id',
        'remarks'
    ];

    protected $casts = [
        'qty' => 'decimal:2'
    ];

    public function quotationItem(): BelongsTo
    {
        return $this->belongsTo(Quotation::class, 'quotation_item_id');
    }
}
