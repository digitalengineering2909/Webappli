<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManagerAssignment extends Model
{
    protected $fillable = [
        'group_id',
        'post_id',
        'employee_id',
        'employee_post_id',
        'employee_assignment_id', // NEW: Track which specific assignment (location) was selected
        'employee_wing_id',
        'employee_department_id',
        'manager_group_id',
        'manager_id',
        'manager_post_id',
        'manager_assignment_id', // NEW: Track which specific assignment (location) was selected
        'manager_wing_id',
        'manager_department_id',
        'description',
        'created_by',
        'unassigned_at',
        'unassigned_by',
        'unassign_reason',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'unassigned_at' => 'datetime',
    ];

    /**
     * Get the group that owns the manager assignment.
     */
    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id', 'group_id');
    }

    /**
     * Get the manager group that owns the manager assignment.
     */
    public function managerGroup()
    {
        return $this->belongsTo(Group::class, 'manager_group_id', 'group_id');
    }

    /**
     * Get the post that owns the manager assignment.
     */
    public function post()
    {
        return $this->belongsTo(CreatePost::class, 'post_id');
    }

    /**
     * Get the employee's post/designation.
     */
    public function employeePost()
    {
        return $this->belongsTo(CreatePost::class, 'employee_post_id');
    }

    /**
     * Get the employee's wing.
     */
    public function employeeWing()
    {
        return $this->belongsTo(Wing::class, 'employee_wing_id');
    }

    /**
     * Get the employee's department.
     */
    public function employeeDepartment()
    {
        return $this->belongsTo(NewDepartment::class, 'employee_department_id');
    }

    /**
     * Get the manager's post/designation.
     */
    public function managerPost()
    {
        return $this->belongsTo(CreatePost::class, 'manager_post_id');
    }

    /**
     * Get the manager's wing.
     */
    public function managerWing()
    {
        return $this->belongsTo(Wing::class, 'manager_wing_id');
    }

    /**
     * Get the manager's department.
     */
    public function managerDepartment()
    {
        return $this->belongsTo(NewDepartment::class, 'manager_department_id');
    }

    /**
     * Get the employee who will be managed.
     */
    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    /**
     * Get the manager who will manage the employee.
     */
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    /**
     * Get the user who created the manager assignment.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who unassigned the manager assignment.
     */
    public function unassignedBy()
    {
        return $this->belongsTo(User::class, 'unassigned_by');
    }

    /**
     * Check if the manager assignment is unassigned.
     */
    public function isUnassigned(): bool
    {
        return !is_null($this->unassigned_at);
    }

    /**
     * Get the duration of the manager assignment in days.
     */
    public function getDurationInDays(): int
    {
        if (!$this->unassigned_at) {
            return $this->created_at->diffInDays(now());
        }
        
        return $this->created_at->diffInDays($this->unassigned_at);
    }
}
