<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserHierarchy extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'location_id',
        'new_department_id',
        'manager_id',
        'position_level',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the user that owns the hierarchy record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the location for this hierarchy record.
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Get the department for this hierarchy record.
     */
    public function newDepartment(): BelongsTo
    {
        return $this->belongsTo(NewDepartment::class, 'new_department_id');
    }

    /**
     * Get the manager for this hierarchy record.
     */
    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    /**
     * Get all subordinates of this user.
     */
    public function subordinates(): HasMany
    {
        return $this->hasMany(UserHierarchy::class, 'manager_id', 'user_id');
    }

    /**
     * Scope for active hierarchy records.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for specific location.
     */
    public function scopeForLocation($query, $locationId)
    {
        return $query->where('location_id', $locationId);
    }

    /**
     * Scope for specific position level.
     */
    public function scopeForPositionLevel($query, $positionLevel)
    {
        return $query->where('position_level', $positionLevel);
    }

    /**
     * Get all employees under this user (if this user is a manager).
     */
    public function getSubordinateEmployees()
    {
        return self::where('manager_id', $this->user_id)
            ->where('is_active', true)
            ->with(['user', 'newDepartment', 'location'])
            ->get();
    }

    /**
     * Check if this user has any subordinates.
     */
    public function hasSubordinates()
    {
        return self::where('manager_id', $this->user_id)
            ->where('is_active', true)
            ->exists();
    }

    /**
     * Get the hierarchy path for this user.
     */
    public function getHierarchyPath()
    {
        $path = [];
        $current = $this;
        
        while ($current && $current->manager_id) {
            $manager = self::where('user_id', $current->manager_id)
                ->where('location_id', $current->location_id)
                ->with('user')
                ->first();
            
            if ($manager) {
                $path[] = $manager->user->name . ' (' . ucwords(str_replace('_', ' ', $manager->position_level)) . ')';
                $current = $manager;
            } else {
                break;
            }
        }
        
        return array_reverse($path);
    }
}
