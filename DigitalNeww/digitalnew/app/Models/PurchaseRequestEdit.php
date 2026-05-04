<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseRequestEdit extends Model
{
    protected $fillable = [
        'purchase_request_id',
        'user_id',
        'edit_type',
        'old_attachment',
        'new_attachment',
        'old_attachment_type',
        'new_attachment_type',
        'edited_at',
        'edit_notes',
    ];

    protected $casts = [
        'edited_at' => 'datetime',
    ];

    public function purchaseRequest(): BelongsTo
    {
        return $this->belongsTo(PurchaseRequest::class);
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
