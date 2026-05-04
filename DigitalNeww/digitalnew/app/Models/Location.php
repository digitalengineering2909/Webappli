<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'latitude',
        'longitude',
        'geofence_range',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get all user hierarchies for this location
     */
    public function userHierarchies(): HasMany
    {
        return $this->hasMany(UserHierarchy::class);
    }

    /**
     * Get all users assigned to this location
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get all projects for this location
     */
    public function projects(): HasMany
    {
        return $this->hasMany(AddProject::class);
    }

    /**
     * Get all sub locations for this location
     */
    public function subLocations(): HasMany
    {
        return $this->hasMany(SubLocation::class);
    }
}
