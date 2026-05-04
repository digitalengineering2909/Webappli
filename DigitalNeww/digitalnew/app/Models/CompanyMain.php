<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyMain extends Model
{
    use HasFactory;

    protected $table = 'company_main';

    protected $fillable = [
        'company_gst_id',
        'logo',
        'header',
        'footer',
        'mobile_no2',
        'color'
    ];

    public function companyGst()
    {
        return $this->belongsTo(CompanyGst::class);
    }
}