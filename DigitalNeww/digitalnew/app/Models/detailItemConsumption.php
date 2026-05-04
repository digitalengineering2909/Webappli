<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailItemConsumption extends Model
{
    protected $table = 'detail_item_consumption';
    protected $fillable = [
        'company_name',
        'project_name',
        'description',
        'hsn_code',
        'rate',
        'quantity',
        'created_invoice_qty',
        'project_expense',
        'sell_quantity',
        'cost_price',
        'company_name_gst',
        'quotation_no',
        'additional',
        'include'
    ];
}