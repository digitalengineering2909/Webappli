<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'location_id',
        'employee_id',
        'approval_status',
        'is_active',
        'activated_at',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'activated_at' => 'datetime',
        'last_login_at' => 'datetime',
    ];

    /**
     * The roles that belong to the user.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    /**
     * Check if user has a specific role.
     */
    public function hasRole(string $role): bool
    {
        try {
            return $this->getAllRoles()->where('name', $role)->isNotEmpty();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Check if user has any of the given roles.
     */
    public function hasAnyRole(array $roles): bool
    {
        try {
            $userRoles = $this->getAllRoles()->pluck('name')->toArray();
            return !empty(array_intersect($userRoles, $roles));
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Check if user has a specific permission.
     * NOW: Checks ALL active assignments, not just the latest one.
     * ALWAYS fetches fresh data from database (no caching).
     */
    public function hasPermission(string $permission): bool
    {
        try {
            // IMPORTANT: Always refresh relationships to get latest data
            $this->load('employee', 'roles');
            
            // Get valid admin group IDs
            $adminGroupIds = $this->getAdminGroupIds();
            
            // Check ALL active assignments for super admin groups (FRESH query)
            $activeAssignments = $this->assignments()
                ->whereNull('unassigned_at')
                ->get();
            
            foreach ($activeAssignments as $assignment) {
                if (in_array($assignment->group_id, $adminGroupIds)) {
                    return true; // Super admin access - admin groups have all permissions
                }
            }
            
            // Refresh employee relationship
            if ($this->employee) {
                $this->employee->refresh();
            }
            
            // Check through employee role_id first (super admin check)
            if ($this->employee && $this->employee->role_id && in_array($this->employee->role_id, $adminGroupIds)) {
                return true; // Super admin access - admin groups have all permissions
            }

            // Check through ALL active assignment roles
            foreach ($activeAssignments as $assignment) {
                // Find the role that matches this assignment's group_id (group_manager_id)
                $role = \App\Models\Role::where('group_manager_id', $assignment->group_id)->first();
                if ($role) {
                    // Check if this role has the required permission (fresh query)
                    $hasPermission = $role->permissions()->where('name', $permission)->exists();
                    if ($hasPermission) {
                        return true; // Found permission in one of the roles
                    }
                }
            }

            // Check through employee role permissions (for backward compatibility)
            if ($this->employee && $this->employee->role_id) {
                // Find the role that matches this employee's role_id (group_manager_id)
                $role = \App\Models\Role::where('group_manager_id', $this->employee->role_id)->first();
                if ($role) {
                    // Check if this role has the required permission
                    $hasPermission = $role->permissions()->where('name', $permission)->exists();
                    if ($hasPermission) {
                        return true;
                    }
                }
            }

            // Check through user roles (for users assigned roles via user_roles table)
            return $this->roles()->where(function($query) use ($permission) {
                $query->whereHas('permissions', function ($permissionQuery) use ($permission) {
                    $permissionQuery->where('name', $permission);
                });
            })->exists();
        } catch (\Exception $e) {
            \Log::error('Error in hasPermission: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Assign role to user.
     */
    public function assignRole(Role $role): void
    {
        $this->roles()->syncWithoutDetaching([$role->id]);
    }

    /**
     * Remove role from user.
     */
    public function removeRole(Role $role): void
    {
        $this->roles()->detach($role->id);
    }

    /**
     * Get all permissions for the user through roles.
     * NOW: Includes permissions from ALL active assignments.
     */
    public function getAllPermissions()
    {
        try {
            // Get valid admin group IDs
            $adminGroupIds = $this->getAdminGroupIds();
            
            // Check if user has super admin groups in ANY active assignment - they get all permissions
            $activeAssignments = $this->assignments()->whereNull('unassigned_at')->get();
            foreach ($activeAssignments as $assignment) {
                if (in_array($assignment->group_id, $adminGroupIds)) {
                    // Super admin groups have all permissions
                    return \App\Models\Permission::all();
                }
            }
            
            // Check employee role_id for super admin groups
            if ($this->employee && $this->employee->role_id && in_array($this->employee->role_id, $adminGroupIds)) {
                // Super admin groups have all permissions
                return \App\Models\Permission::all();
            }
            
            // Get all roles (including ALL assignment-based roles)
            $allRoles = $this->getAllRoles();
            
            // Get permissions from all roles
            $permissions = collect();
            foreach ($allRoles as $role) {
                if ($role) {
                    // Check if role is super admin group
                    if ($role->group_manager_id && in_array($role->group_manager_id, $adminGroupIds)) {
                        // Super admin groups have all permissions
                        return \App\Models\Permission::all();
                    }
                    
                    // Load permissions if not already loaded
                    if (!$role->relationLoaded('permissions')) {
                        $role->load('permissions');
                    }
                    
                    if ($role->permissions) {
                        $permissions = $permissions->merge($role->permissions);
                    }
                }
            }
            
            return $permissions->unique('id');
        } catch (\Exception $e) {
            \Log::error('Error in getAllPermissions: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Check if user can access a menu item based on permission.
     */
    public function canAccessMenu(string $permission): bool
    {
        return $this->hasPermission($permission);
    }

    /**
     * Check if user is HR (has HR role, permission or is HR manager).
     */
    public function isHR(): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return $this->hasRole('HR') || 
               $this->hasRole('hr') || 
               $this->hasRole('hr_manager') || 
               $this->isHRManager() || 
               $this->hasPermission('hr');
    }

    /**
     * Get user's primary role name.
     */
    public function getPrimaryRole(): ?string
    {
        // First try to get role from direct user_roles relationship
        $role = $this->roles()->first();
        if ($role) {
            return $role->name;
        }
        
        // If no direct role, try to get role from assignment
        $assignmentRole = $this->getAssignmentRole();
        if ($assignmentRole) {
            return $assignmentRole->name;
        }
        
        // If no assignment role, try to get role from employee record
        if ($this->employee && $this->employee->role) {
            return $this->employee->role->name;
        }
        
        return null;
    }

    /**
     * Get the primary role object (not just the name).
     */
    public function getPrimaryRoleObject(): ?\App\Models\Role
    {
        // First try to get role from direct user_roles relationship
        $role = $this->roles()->first();
        if ($role) {
            return $role;
        }
        
        // If no direct role, try to get role from assignment
        $assignmentRole = $this->getAssignmentRole();
        if ($assignmentRole) {
            return $assignmentRole;
        }
        
        // If no assignment role, try to get role from employee record
        if ($this->employee && $this->employee->role) {
            return $this->employee->role;
        }
        
        return null;
    }

    /**
     * Get the location that the user belongs to.
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Get the user's hierarchy record.
     */
    public function hierarchy(): HasOne
    {
        return $this->hasOne(UserHierarchy::class);
    }

    /**
     * Get all hierarchy records for this user (in case user has multiple locations).
     */
    public function hierarchies(): HasMany
    {
        return $this->hasMany(UserHierarchy::class);
    }

    /**
     * Get projects assigned to this user.
     */
    public function assignedProjects(): HasMany
    {
        return $this->hasMany(AddProject::class, 'assigned_to');
    }

    /**
     * Get all subordinates of this user.
     */
    public function subordinates(): HasMany
    {
        return $this->hasMany(UserHierarchy::class, 'manager_id', 'id');
    }

    /**
     * Get the manager of this user.
     */
    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id', 'manager_id')
            ->whereHas('hierarchies', function($query) {
                $query->where('manager_id', $this->id);
            });
    }

    /**
     * Check if user is a project manager for any location.
     */
    public function isProjectManager(): bool
    {
        return $this->hierarchies()->where('position_level', 'project_manager')->exists();
    }

    /**
     * Check if user is HR manager (has access to all locations).
     */
    public function isHRManager(): bool
    {
        return $this->hierarchies()->where('position_level', 'hr_manager')->exists();
    }

    /**
     * Get user's current location ID.
     */
    public function getCurrentLocationId(): ?int
    {
        return $this->hierarchy ? $this->hierarchy->location_id : null;
    }

    /**
     * Get the employee record associated with this user.
     */
    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class, 'user_id');
    }

    /**
     * Get the assignment through employee relationship.
     */
    public function assignment(): HasOne
    {
        return $this->hasOne(Assignment::class, 'employee_id')->whereNull('unassigned_at')->latest();
    }

    /**
     * Get all assignments for this user.
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class, 'employee_id');
    }

    /**
     * Get manager assignments for this user (as employee being managed).
     */
    public function managerAssignments(): HasMany
    {
        return $this->hasMany(ManagerAssignment::class, 'employee_id');
    }

    /**
     * Get assignments where this user is the manager.
     */
    public function managingAssignments(): HasMany
    {
        return $this->hasMany(ManagerAssignment::class, 'manager_id');
    }

    /**
     * Get current assignment role (from group_id in active assignment).
     */
    public function getAssignmentRole()
    {
        $assignment = $this->assignments()->whereNull('unassigned_at')->latest()->first();
        if (!$assignment) {
            return null;
        }

        // Find role based on group_id (group_manager_id)
        return Role::where('group_manager_id', $assignment->group_id)->first();
    }

    /**
     * Get current assignment location.
     */
    public function getAssignmentLocation()
    {
        $assignment = $this->assignments()->whereNull('unassigned_at')->latest()->first();
        return $assignment ? $assignment->location : null;
    }

    /**
     * Get current assignment departments (all departments from ALL active assignments).
     */
    public function getAssignmentDepartments()
    {
        try {
            $assignments = $this->assignments()->whereNull('unassigned_at')->get();
            
            if ($assignments->isEmpty()) {
                return collect();
            }

            $departments = collect();
            foreach ($assignments as $assignment) {
                // Get department from assignment's department_id
                if ($assignment->department_id && $assignment->department) {
                    $departments->push($assignment->department);
                }
            }
            
            return $departments->unique('id');
        } catch (\Exception $e) {
            \Log::error('Error in getAssignmentDepartments: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Get current assignment wings (all wings from ALL active assignments).
     */
    public function getAssignmentWings()
    {
        try {
            $assignments = $this->assignments()->whereNull('unassigned_at')->get();
            
            if ($assignments->isEmpty()) {
                return collect();
            }

            $wings = collect();
            foreach ($assignments as $assignment) {
                // Get wing from assignment's wing_id
                if ($assignment->wing_id && $assignment->wing) {
                    $wings->push($assignment->wing);
                }
            }
            
            return $wings->unique('id');
        } catch (\Exception $e) {
            \Log::error('Error in getAssignmentWings: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Get all assigned wings (active assignments only).
     */
    public function getAssignedWings()
    {
        return $this->getAssignmentWings();
    }

    /**
     * Get all assigned departments (active assignments only).
     */
    public function getAssignedDepartments()
    {
        return $this->getAssignmentDepartments();
    }

    /**
     * Check if user is admin (group_id 1 or 2).
     * Handles cases where group 2 might not exist.
     * NOW: Checks ALL active assignments.
     */
    public function isAdmin(): bool
    {
        try {
            // Get valid admin group IDs (only those that exist)
            $adminGroupIds = $this->getAdminGroupIds();
            
            // Check ALL active assignments for admin group_id
            $activeAssignments = $this->assignments()->whereNull('unassigned_at')->get();
            foreach ($activeAssignments as $assignment) {
                if (in_array($assignment->group_id, $adminGroupIds)) {
                    return true;
                }
            }
            
            // Check employee role_id
            if ($this->employee && $this->employee->role_id && in_array($this->employee->role_id, $adminGroupIds)) {
                return true;
            }
            
            // Check if user has admin role
            if ($this->hasRole('admin')) {
                return true;
            }
            
            return false;
        } catch (\Exception $e) {
            \Log::error('Error in isAdmin: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get valid admin group IDs (1 and/or 2, whichever exist).
     * @return array
     */
    private function getAdminGroupIds(): array
    {
        static $adminGroupIds = null;
        
        if ($adminGroupIds === null) {
            $adminGroupIds = [];
            
            // Check if group 1 exists
            if (\App\Models\Group::where('group_id', '1')->exists()) {
                $adminGroupIds[] = '1';
            }
            
            // Check if group 2 exists
            if (\App\Models\Group::where('group_id', '2')->exists()) {
                $adminGroupIds[] = '2';
            }
            
            // If neither exists, default to '1' to prevent total lockout
            if (empty($adminGroupIds)) {
                $adminGroupIds = ['1'];
                \Log::warning('No admin groups (1 or 2) found in database. Defaulting to group 1.');
            }
        }
        
        return $adminGroupIds;
    }

    /**
     * Get current manager from manager assignments.
     */
    public function getAssignmentManager()
    {
        $managerAssignment = $this->managerAssignments()->whereNull('unassigned_at')->latest()->first();
        if (!$managerAssignment) {
            return null;
        }

        return $managerAssignment->manager;
    }

    /**
     * Get all managers from manager assignments.
     */
    public function getAssignmentManagers()
    {
        $managerAssignments = $this->managerAssignments()->whereNull('unassigned_at');
        if (!$managerAssignments || $managerAssignments->count() == 0) {
            return collect();
        }

        return $managerAssignments->get()->map(function($managerAssignment) {
            return $managerAssignment->manager;
        })->filter()->unique('id');
    }

    /**
     * Get all active assignments for the user.
     */
    public function getActiveAssignments()
    {
        return $this->assignments()->whereNull('unassigned_at')->get();
    }

    /**
     * Get all roles from active assignments.
     */
    public function getAllAssignmentRoles()
    {
        $roles = collect();
        $activeAssignments = $this->getActiveAssignments();
        
        foreach ($activeAssignments as $assignment) {
            // Find role based on group_id (group_manager_id)
            $role = \App\Models\Role::where('group_manager_id', $assignment->group_id)->first();
            if ($role && !$roles->contains('id', $role->id)) {
                $roles->push($role);
            }
        }
        
        return $roles;
    }

    /**
     * Get all roles for the user (both direct assignments and employee-based roles).
     * NOW: Includes ALL active assignments, not just the latest one.
     */
    public function getAllRoles()
    {
        $roles = collect($this->roles);
        
        // Add roles from ALL active assignments
        $assignmentRoles = $this->getAllAssignmentRoles();
        foreach ($assignmentRoles as $assignmentRole) {
            if ($assignmentRole && !$roles->contains('id', $assignmentRole->id)) {
                $roles->push($assignmentRole);
            }
        }
        
        // Add role from employee record if exists (for backward compatibility)
        if ($this->employee && $this->employee->role && !$roles->contains('id', $this->employee->role->id)) {
            $roles->push($this->employee->role);
        }
        
        return $roles->unique('id');
    }

    /**
     * Check if user can access data from specific location.
     */
    public function canAccessLocation(int $locationId): bool
    {
        // Admin can access all locations
        if ($this->hasRole('admin')) {
            return true;
        }

        // HR Manager can access all locations
        if ($this->isHRManager()) {
            return true;
        }

        // Others can only access their own location
        return $this->getCurrentLocationId() === $locationId;
    }

    /**
     * Check if user is pending HR approval
     */
    public function isPendingHR(): bool
    {
        return $this->approval_status === 'pending_hr';
    }

    /**
     * Check if user is pending IT approval
     */
    public function isPendingIT(): bool
    {
        return $this->approval_status === 'pending_it';
    }

    /**
     * Check if user is approved
     */
    public function isApproved(): bool
    {
        return $this->approval_status === 'approved';
    }

    /**
     * Check if user is rejected
     */
    public function isRejected(): bool
    {
        return $this->approval_status === 'rejected';
    }

    /**
     * Check if user is active and can login
     */
    public function isActive(): bool
    {
        return $this->is_active && $this->isApproved();
    }

    /**
     * Get approval status badge class
     */
    public function getApprovalStatusBadgeClass(): string
    {
        return match($this->approval_status) {
            'pending_hr' => 'badge-warning',
            'pending_it' => 'badge-info',
            'approved' => 'badge-success',
            'rejected' => 'badge-danger',
            default => 'badge-secondary'
        };
    }

    /**
     * Get approval status display text
     */
    public function getApprovalStatusText(): string
    {
        return match($this->approval_status) {
            'pending_hr' => 'Pending HR',
            'pending_it' => 'Pending IT',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            default => 'Unknown'
        };
    }

    /**
     * Scope for active users
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('approval_status', 'approved');
    }

    /**
     * Scope for pending users
     */
    public function scopePending($query)
    {
        return $query->whereIn('approval_status', ['pending_hr', 'pending_it']);
    }

    /**
     * Scope for approved users
     */
    public function scopeApproved($query)
    {
        return $query->where('approval_status', 'approved');
    }

    /**
     * Get the URL for the user's profile photo.
     */
    public function getProfilePhotoUrlAttribute(): string
    {
        if ($this->employee && $this->employee->passport_photo) {
            return asset('storage/' . $this->employee->passport_photo);
        }
        return asset('build/assets/img/illustrations/profiles/profile-2.png');
    }

    /**
     * Check if user is a location head for any location.
     */
    public function isLocationHead(): bool
    {
        return \DB::table('location_heads')
            ->where('user_id', $this->id)
            ->exists();
    }

    /**
     * Get the location IDs where user is a location head.
     */
    public function getLocationHeadLocationIds(): array
    {
        return \DB::table('location_heads')
            ->where('user_id', $this->id)
            ->pluck('location_id')
            ->toArray();
    }

    /**
     * Check if user is a location head for a specific location.
     */
    public function isLocationHeadFor(int $locationId): bool
    {
        return \DB::table('location_heads')
            ->where('user_id', $this->id)
            ->where('location_id', $locationId)
            ->exists();
    }

    /**
     * Get purchase request payments made by this user.
     */
    public function purchaseRequestPayments(): HasMany
    {
        return $this->hasMany(PurchaseRequestPayment::class, 'paid_by');
    }
}
