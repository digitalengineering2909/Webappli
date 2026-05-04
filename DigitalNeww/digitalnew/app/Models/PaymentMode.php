<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMode extends Model
{
    protected $table = 'payment_mode';

    protected $fillable = [
        'payment_mode',
        'description',
        'created_date'
    ];

}
