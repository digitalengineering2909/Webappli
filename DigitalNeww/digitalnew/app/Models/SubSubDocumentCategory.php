<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubSubDocumentCategory extends Model
{
    protected $fillable = [
        'document_category_id',
        'sub_document_category_id',
        'name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the parent category
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(DocumentCategory::class, 'document_category_id');
    }

    /**
     * Get the parent sub category
     */
    public function subCategory(): BelongsTo
    {
        return $this->belongsTo(SubDocumentCategory::class, 'sub_document_category_id');
    }
}
