<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyGst extends Model
{
    use HasFactory;

    protected $table = 'company_gst';
    
    protected $fillable = [
        'gst_state_code',
        'gst_number',
        'company_name',
        'pan_no',
        'tan_no',
        'mobile_no',
        'state_name',
        'email_id',
        'deals_in',
        'pin_code',
        'address',
        'remarks',
        'company_established',
        'designation',
        'time_attension',
        'city',
        'company_gst_type'
    ];

    protected $dates = ['company_established'];

    public function companyMain()
    {
        return $this->hasOne(CompanyMain::class);
    }
}