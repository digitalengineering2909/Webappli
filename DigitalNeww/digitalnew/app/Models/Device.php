<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Device extends Model
{
    use HasFactory;

    protected $fillable = [
        'sub_location_id',
        'device_name',
        'device_id',
        'device_holder_name',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the sub location that owns the device
     */
    public function subLocation(): BelongsTo
    {
        return $this->belongsTo(SubLocation::class);
    }
}

