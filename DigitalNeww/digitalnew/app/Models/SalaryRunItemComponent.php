<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryRunItemComponent extends Model
{
    use HasFactory;

    protected $fillable = [
        'salary_run_item_id',
        'salary_type_id',
        'entry_type',
        'amount',
        'source',
        'label',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(SalaryRunItem::class, 'salary_run_item_id');
    }

    public function salaryType(): BelongsTo
    {
        return $this->belongsTo(SalaryType::class);
    }
}

