<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostGroupingMember extends Model
{
    protected $table = 'post_grouping_members';
    
    protected $fillable = [
        'grouping_id',
        'grouping_name',
        'post_id',
        'added_by',
        'added_at',
        'removed_at',
        'removed_by',
        'removal_reason',
    ];

    protected $casts = [
        'added_at' => 'datetime',
        'removed_at' => 'datetime',
    ];

    // Disable default timestamps since we use custom fields
    public $timestamps = false;

    /**
     * Get the grouping this member belongs to.
     */
    public function grouping(): BelongsTo
    {
        return $this->belongsTo(PostGrouping::class, 'grouping_id');
    }

    /**
     * Get the post for this member.
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(CreatePost::class, 'post_id');
    }

    /**
     * Get the user who added this post to the grouping.
     */
    public function addedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by');
    }

    /**
     * Get the user who removed this post from the grouping.
     */
    public function removedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'removed_by');
    }

    /**
     * Check if this member is currently active (not removed).
     */
    public function isActive(): bool
    {
        return is_null($this->removed_at);
    }

    /**
     * Get duration in days (from added to removed or now).
     */
    public function getDurationInDays(): int
    {
        $endDate = $this->removed_at ?? now();
        return $this->added_at->diffInDays($endDate);
    }

    /**
     * Scope for active members only.
     */
    public function scopeActive($query)
    {
        return $query->whereNull('removed_at');
    }

    /**
     * Scope for removed (historical) members only.
     */
    public function scopeRemoved($query)
    {
        return $query->whereNotNull('removed_at');
    }

    /**
     * Scope for specific grouping.
     */
    public function scopeForGrouping($query, $groupingId)
    {
        return $query->where('grouping_id', $groupingId);
    }

    /**
     * Scope for specific post.
     */
    public function scopeForPost($query, $postId)
    {
        return $query->where('post_id', $postId);
    }
}

