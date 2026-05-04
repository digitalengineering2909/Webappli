<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryDetail extends Model
{
    use HasFactory;

    protected $table = 'delivery_details';
    public $timestamps = false;

    protected $fillable = [
        'company_name',
        'state',
        'mobile_no',
        'email',
        'pin_code',
        'remarks',
        'location',
        'company_address',
        'created_by',
    ];
}

