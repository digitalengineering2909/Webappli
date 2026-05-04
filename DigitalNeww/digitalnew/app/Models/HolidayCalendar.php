<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HolidayCalendar extends Model
{
    use HasFactory;

    protected $fillable = [
        'year',
        'holiday_id',
        'holiday_date',
        'is_mandatory',
        'holiday_limit',
        'created_by',
    ];

    protected $casts = [
        'holiday_date' => 'date',
        'is_mandatory' => 'boolean',
        'year' => 'integer',
    ];

    public function holiday(): BelongsTo
    {
        return $this->belongsTo(Holiday::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function employeeHolidays(): HasMany
    {
        return $this->hasMany(EmployeeHoliday::class);
    }
}

