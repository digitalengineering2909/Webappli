<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * TotalDc Model
 * 
 * This model represents a Delivery Challan (DC) that contains references
 * to the original consumption items from detail_item_consumption table.
 * 
 * Usage examples:
 * - $totalDc->detail_item_consumption_id (returns JSON string)
 * - $totalDc->detail_item_consumption_ids (returns array via accessor)
 * - $totalDc->getConsumptionItems() (returns collection of consumption items)
 */
class TotalDc extends Model
{
    protected $table = 'total_dc';
    
    protected $fillable = [
        'dc_number',
        'grand_igst',
        'grand_cgst', 
        'grand_sgst',
        'grand_amount',
        'grand_total',
        'file_name',
        'created_date',
        'created_by',
        'detail_item_consumption_id'
    ];

    public $timestamps = false;

    public function detailDcs(): HasMany
    {
        return $this->hasMany(DetailDc::class, 'total_dc_id');
    }

    /**
     * Get the detail_item_consumption_id as an array
     */
    public function getDetailItemConsumptionIdsAttribute()
    {
        return json_decode($this->detail_item_consumption_id, true) ?? [];
    }

    /**
     * Set the detail_item_consumption_id from an array
     */
    public function setDetailItemConsumptionIdsAttribute($value)
    {
        $this->attributes['detail_item_consumption_id'] = is_array($value) ? json_encode($value) : $value;
    }

    /**
     * Get the consumption items associated with this DC
     */
    public function getConsumptionItems()
    {
        $consumptionIds = $this->getDetailItemConsumptionIdsAttribute();
        if (empty($consumptionIds)) {
            return collect();
        }
        
        return \App\Models\DetailItemConsumption::whereIn('id', $consumptionIds)->get();
    }
}
