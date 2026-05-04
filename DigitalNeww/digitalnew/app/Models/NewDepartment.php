<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NewDepartment extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the user hierarchies for this department.
     */
    public function userHierarchies(): HasMany
    {
        return $this->hasMany(UserHierarchy::class, 'new_department_id');
    }

    /**
     * Get the assignments for this department.
     */
    public function assignments()
    {
        return $this->belongsToMany(Assignment::class, 'assignment_department', 'department_id', 'assignment_id');
    }

    /**
     * Scope for active departments.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
