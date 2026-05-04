<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentCategory extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the sub categories
     */
    public function subCategories(): HasMany
    {
        return $this->hasMany(SubDocumentCategory::class);
    }

    /**
     * Get the sub-sub categories
     */
    public function subSubCategories(): HasMany
    {
        return $this->hasMany(SubSubDocumentCategory::class);
    }
}
