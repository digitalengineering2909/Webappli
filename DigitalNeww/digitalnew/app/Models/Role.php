<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Role extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'description',
        'group_manager_id',
    ];

    /**
     * The permissions that belong to the role.
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permissions', 'role_id', 'permission_id');
    }

    /**
     * The users that belong to the role.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_roles');
    }

    /**
     * Get all users assigned to this role (both through user_roles and employee.role_id).
     */
    public function getAllUsers()
    {
        // Get users from user_roles table
        $usersFromUserRoles = $this->users;
        
        // Get users from employee.role_id where role_id matches this role's group_manager_id
        $usersFromEmployee = User::whereHas('employee', function($query) {
            $query->where('role_id', $this->group_manager_id);
        })->get();
        
        // Merge and remove duplicates
        return $usersFromUserRoles->merge($usersFromEmployee)->unique('id');
    }

    /**
     * Get count of all users assigned to this role.
     */
    public function getAllUsersCount(): int
    {
        return $this->getAllUsers()->count();
    }

    /**
     * Check if role has a specific permission.
     */
    public function hasPermission(string $permission): bool
    {
        try {
            // Get valid admin group IDs
            $adminGroupIds = $this->getAdminGroupIds();
            
            // Super admin groups have all permissions
            if (in_array($this->group_manager_id, $adminGroupIds)) {
                return true;
            }
            
            return $this->permissions()->where('name', $permission)->exists();
        } catch (\Exception $e) {
            \Log::error('Error in Role::hasPermission: ' . $e->getMessage());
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
            if (Group::where('group_id', '1')->exists()) {
                $adminGroupIds[] = '1';
            }
            
            // Check if group 2 exists
            if (Group::where('group_id', '2')->exists()) {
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
     * Assign permission to role (using role_id).
     */
    public function givePermissionTo(Permission $permission): void
    {
        DB::table('role_permissions')->updateOrInsert(
            ['role_id' => $this->id, 'permission_id' => $permission->id],
            ['created_at' => now(), 'updated_at' => now()]
        );
    }

    /**
     * Remove permission from role (using role_id).
     */
    public function revokePermissionTo(Permission $permission): void
    {
        DB::table('role_permissions')
            ->where('role_id', $this->id)
            ->where('permission_id', $permission->id)
            ->delete();
    }

    /**
     * Sync permissions for this role (using role_id).
     */
    public function syncPermissions(array $permissionIds = []): void
    {
        try {
            // Use Laravel's built-in sync method which handles duplicates properly
            $this->permissions()->sync($permissionIds);
        } catch (\Exception $e) {
            // If sync fails due to constraint issues, manually handle it
            Log::error('Permission sync failed: ' . $e->getMessage());
            
            // Clear existing permissions first
            DB::table('role_permissions')->where('role_id', $this->id)->delete();
            
            // Insert new permissions one by one to avoid duplicates
            foreach ($permissionIds as $permissionId) {
                DB::table('role_permissions')->updateOrInsert(
                    [
                        'role_id' => $this->id,
                        'permission_id' => $permissionId
                    ],
                    [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}
