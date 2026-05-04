<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PostGrouping extends Model
{
    protected $fillable = [
        'name',
        'description',
        'is_active',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get all members (including historical) for this grouping.
     */
    public function allMembers(): HasMany
    {
        return $this->hasMany(PostGroupingMember::class, 'grouping_id');
    }

    /**
     * Get only active (current) members for this grouping.
     */
    public function activeMembers(): HasMany
    {
        return $this->hasMany(PostGroupingMember::class, 'grouping_id')
            ->whereNull('removed_at');
    }

    /**
     * Get historical (removed) members for this grouping.
     */
    public function historicalMembers(): HasMany
    {
        return $this->hasMany(PostGroupingMember::class, 'grouping_id')
            ->whereNotNull('removed_at');
    }

    /**
     * Get active posts in this grouping (direct relationship).
     */
    public function activePosts()
    {
        return $this->belongsToMany(
            CreatePost::class,
            'post_grouping_members',
            'grouping_id',
            'post_id'
        )->wherePivotNull('removed_at')
         ->withPivot('added_by', 'added_at');
    }

    /**
     * Get the user who created this grouping.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get count of active posts in this grouping.
     */
    public function getActivePostsCountAttribute(): int
    {
        return $this->activeMembers()->count();
    }

    /**
     * Check if grouping is active.
     */
    public function isActive(): bool
    {
        return $this->is_active == 1;
    }

    /**
     * Get all post IDs that are currently in this grouping.
     */
    public function getActivePostIds(): array
    {
        return $this->activeMembers()->pluck('post_id')->toArray();
    }

    /**
     * Check if a specific post is in this grouping.
     */
    public function hasPost($postId): bool
    {
        return $this->activeMembers()
            ->where('post_id', $postId)
            ->exists();
    }

    /**
     * Add a post to this grouping.
     */
    public function addPost($postId, $userId)
    {
        // Check if post is already in grouping (active)
        $existingActive = $this->activeMembers()
            ->where('post_id', $postId)
            ->first();

        if ($existingActive) {
            return ['success' => false, 'message' => 'Post is already in this grouping'];
        }

        // Add the post
        PostGroupingMember::create([
            'grouping_id' => $this->id,
            'post_id' => $postId,
            'added_by' => $userId,
            'added_at' => now(),
        ]);

        return ['success' => true, 'message' => 'Post added to grouping successfully'];
    }

    /**
     * Remove a post from this grouping.
     */
    public function removePost($postId, $userId, $reason = null)
    {
        $member = $this->activeMembers()
            ->where('post_id', $postId)
            ->first();

        if (!$member) {
            return ['success' => false, 'message' => 'Post is not in this grouping'];
        }

        $member->update([
            'removed_at' => now(),
            'removed_by' => $userId,
            'removal_reason' => $reason,
        ]);

        return ['success' => true, 'message' => 'Post removed from grouping successfully'];
    }

    /**
     * Scope for active groupings.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    /**
     * Get all employees who have posts in this grouping.
     */
    public function getEmployeesInGrouping()
    {
        $postIds = $this->getActivePostIds();
        
        return User::whereHas('assignments', function($query) use ($postIds) {
            $query->whereIn('post_id', $postIds)
                  ->whereNull('unassigned_at');
        })->with('employee')->get();
    }
}

