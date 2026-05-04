<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtSetting extends Model
{
    use HasFactory;

    protected $table = 'ot_settings';

    protected $fillable = [
        'auto_calculate_rate',
        'variable_time_minutes',
    ];

    protected $casts = [
        'auto_calculate_rate' => 'decimal:2',
        'variable_time_minutes' => 'integer',
    ];

    /**
     * Get the current OT settings (singleton pattern)
     */
    public static function getSettings(): self
    {
        $settings = self::first();
        if (!$settings) {
            $settings = self::create([
                'auto_calculate_rate' => null,
                'variable_time_minutes' => 0,
            ]);
        }
        return $settings;
    }
}

