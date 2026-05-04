<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use App\Models\Location;
use App\Models\NewDepartment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Check if user has permission to access IT
        if (!auth()->user()->hasPermission('it')) {
            return redirect()->back()->with('error', 'You do not have permission to access IT functions.');
        }
        
        $users = User::with([
            'roles.permissions', 
            'location', 
            'employee.role.permissions', 
            'assignments.group', 
            'assignments.location', 
            'assignments.departments', 
            'assignments.wings', 
            'managerAssignments.manager',
            'hierarchies.newDepartment'
        ])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('users.index', compact('users'));
    }

    // User creation is handled through HR Employee Management
    // Removed create() and store() methods

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $user->load('roles.permissions');
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $user->load('roles');
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed'
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->password) {
            $userData['password'] = Hash::make($request->password);
        }

        $user->update($userData);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    // User deletion is handled through HR Employee Management
    // Removed destroy() method

    /**
     * Quick role change for users
     */
    public function changeRole(Request $request, User $user)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id'
        ]);

        if (!$user->employee) {
            return redirect()->route('users.index')->with('error', 'User does not have an employee record. Role assignment is handled through HR Employee Management.');
        }

        $role = Role::find($request->role_id);
        $user->employee->update([
            'role_id' => $role->group_manager_id // Use group_manager_id instead of role ID
        ]);

        return redirect()->route('users.index')->with('success', "User role changed to {$role->display_name} successfully.");
    }
}
