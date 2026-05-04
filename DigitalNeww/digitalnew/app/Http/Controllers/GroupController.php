<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Group;
use App\Models\Role;
use App\Models\Permission;

class GroupController extends Controller
{
    public function index()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $groups = Group::latest()->get();
        return view('dd_menu.group_id', compact('groups'));
    }

    public function store(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $request->validate([
            'group_id' => 'required|string|unique:groups,group_id',
            'name' => 'required|string',
            'description' => 'nullable|string',
        ]);

        // Create the group
        $group = Group::create([
            'group_id' => strtoupper($request->group_id),
            'name' => $request->name,
            'description' => $request->description,
        ]);

        // Auto-create corresponding role in roles table
        $role = Role::create([
            'group_manager_id' => $request->group_id,
            'name' => $request->name,
            'display_name' => $request->name,
            'description' => $request->description ?? 'Auto-generated role for group: ' . $request->name,
        ]);

        // Assign default permissions to the new group role
        $this->assignDefaultPermissionsToGroupRole($role);

        return redirect()->route('groups.index')->with('success', 'Group and corresponding role added successfully!');
    }

    public function update(Request $request, $id)
    {
        $group = Group::findOrFail($id);

        $request->validate([
            'group_id' => 'required|string|unique:groups,group_id,' . $id,
            'name' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $group->update([
            'group_id' => strtoupper($request->group_id),
            'name' => $request->name,
            'description' => $request->description,
        ]);

        // Update corresponding role in roles table
        $role = Role::where('group_manager_id', $group->group_id)->first();
        if ($role) {
            $role->update([
                'name' => $request->name,
                'display_name' => $request->name,
                'description' => $request->description ?? 'Auto-generated role for group: ' . $request->name,
            ]);
        }

        return response()->json(true);
    }

    public function destroy($id)
    {
        $group = Group::findOrFail($id);
        
        // Delete corresponding role first
        $role = Role::where('group_manager_id', $group->group_id)->first();
        if ($role) {
            $role->delete();
        }
        
        $group->delete();
        return redirect()->route('groups.index')->with('success', 'Group and corresponding role deleted successfully');
    }

    /**
     * Assign default permissions to a group role.
     */
    private function assignDefaultPermissionsToGroupRole(Role $role)
    {
        $defaultPermissions = [
            'view_dashboard',
            'view_projects',
            'create_quotations',
            'view_quotations',
            'create_invoices',
            'view_invoices',
        ];

        $permissionIds = Permission::whereIn('name', $defaultPermissions)->pluck('id');
        
        if ($permissionIds->isNotEmpty()) {
            $role->syncPermissions($permissionIds->toArray());
        }
    }
}
