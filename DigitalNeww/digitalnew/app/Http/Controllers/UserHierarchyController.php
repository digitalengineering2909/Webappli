<?php

namespace App\Http\Controllers;

use App\Models\UserHierarchy;
use App\Models\User;
use App\Models\Location;
use App\Models\NewDepartment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UserHierarchyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Check if user has permission to access hierarchy
        if (!auth()->user()->hasPermission('hierarchy')) {
            return redirect()->back()->with('error', 'You do not have permission to access hierarchy.');
        }
        
        $user = Auth::user();
        
        // Get all hierarchies with relationships
        $hierarchies = UserHierarchy::with(['user', 'location', 'newDepartment', 'manager'])
            ->active()
            ->orderBy('location_id')
            ->orderBy('position_level')
            ->get();
        
        // Group hierarchies by location (exclude administrators from location grouping)
        $hierarchyByLocation = [];
        $nonAdminHierarchies = $hierarchies->where('position_level', '!=', 'administrator');
        $locations = $nonAdminHierarchies->groupBy('location_id');
        
        foreach ($locations as $locationId => $locationHierarchies) {
            $location = $locationHierarchies->first()->location;
            $hierarchiesByLevel = $locationHierarchies->groupBy('position_level');
            
            $hierarchyByLocation[$locationId] = [
                'location' => $location,
                'project_managers' => $hierarchiesByLevel->get('project_manager', collect()),
                'hr_managers' => $hierarchiesByLevel->get('hr_manager', collect()),
                'assistant_managers' => $hierarchiesByLevel->get('assistant_manager', collect()),
                'engineering_managers' => $hierarchiesByLevel->get('engineering_manager', collect()),
                'employees' => $hierarchiesByLevel->get('employee', collect()),
            ];
        }
        
        return view('hierarchy.index', compact('hierarchies', 'hierarchyByLocation'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Check if user has permission to access hierarchy
        if (!auth()->user()->hasPermission('hierarchy')) {
            return redirect()->back()->with('error', 'You do not have permission to access hierarchy.');
        }
        
        $users = User::with('hierarchies')->get();
        $locations = Location::all();
        $departments = NewDepartment::active()->get();
        $positionLevels = [
            'administrator' => 'Company Administrator',
            'project_manager' => 'Project Manager',
            'assistant_manager' => 'Assistant Manager',
            'engineering_manager' => 'Engineering Manager',
            'hr_manager' => 'HR Manager',
            'employee' => 'Employee'
        ];
        
        return view('hierarchy.create', compact('users', 'locations', 'departments', 'positionLevels'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Check if user has permission to access hierarchy
        if (!auth()->user()->hasPermission('hierarchy')) {
            return redirect()->back()->with('error', 'You do not have permission to access hierarchy.');
        }
        
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'location_id' => 'required|exists:locations,id',
            'new_department_id' => 'nullable|exists:new_departments,id',
            'manager_id' => 'nullable|exists:users,id',
            'position_level' => 'required|in:administrator,project_manager,assistant_manager,engineering_manager,hr_manager,employee'
        ]);

        // Check if user already has hierarchy for this location
        $existingHierarchy = UserHierarchy::where('user_id', $request->user_id)
            ->where('location_id', $request->location_id)
            ->first();

        if ($existingHierarchy) {
            return redirect()->back()->with('error', 'User already has a hierarchy record for this location.');
        }

        // Special validation for Administrator - only one per company
        if ($request->position_level === 'administrator') {
            $existingAdmin = UserHierarchy::where('position_level', 'administrator')
                ->where('is_active', true)
                ->first();

            if ($existingAdmin) {
                return redirect()->back()->with('error', 'Company already has an Administrator. Only one Administrator is allowed per company.');
            }
        }

        // Special validation for Project Manager - only one per location
        if ($request->position_level === 'project_manager') {
            $existingPM = UserHierarchy::where('location_id', $request->location_id)
                ->where('position_level', 'project_manager')
                ->where('is_active', true)
                ->first();

            if ($existingPM) {
                return redirect()->back()->with('error', 'This location already has a Project Manager. Only one Project Manager is allowed per location.');
            }
        }

        // Auto-assign manager based on position level
        $managerId = $request->manager_id;
        
        if ($request->position_level === 'administrator') {
            // Administrator has no manager
            $managerId = null;
        } elseif ($request->position_level === 'project_manager') {
            // Project Manager reports to Administrator
            $admin = UserHierarchy::where('position_level', 'administrator')
                ->where('is_active', true)
                ->first();
            if ($admin) {
                $managerId = $admin->user_id;
            }
        } elseif ($request->position_level === 'hr_manager') {
            // HR Manager has no specific manager (can be null or assigned manually)
            // Keep the manually assigned manager if provided
            $managerId = $request->manager_id;
        } else {
            // All other positions (employee, assistant_manager, engineering_manager) report to Project Manager of their location
            if (!$managerId) {
                $projectManager = UserHierarchy::where('location_id', $request->location_id)
                    ->where('position_level', 'project_manager')
                    ->where('is_active', true)
                    ->first();
                
                if ($projectManager) {
                    $managerId = $projectManager->user_id;
                }
            }
        }

        // Administrator should not have any department
        $departmentId = ($request->position_level === 'administrator') ? null : $request->new_department_id;

        $hierarchy = UserHierarchy::create([
            'user_id' => $request->user_id,
            'location_id' => $request->location_id,
            'new_department_id' => $departmentId,
            'manager_id' => $managerId,
            'position_level' => $request->position_level,
            'is_active' => true
        ]);

        // Log the hierarchy creation for debugging
        Log::info("UserHierarchyController: Created hierarchy", [
            'user_id' => $request->user_id,
            'location_id' => $request->location_id,
            'position_level' => $request->position_level,
            'manager_id' => $managerId,
            'request_manager_id' => $request->manager_id,
            'hierarchy_id' => $hierarchy->id
        ]);

        $message = 'User hierarchy created successfully.';
        if ($managerId && !$request->manager_id && $request->position_level !== 'project_manager' && $request->position_level !== 'hr_manager') {
            $message .= ' Automatically assigned to the Project Manager of this location.';
        }

        return redirect()->route('hierarchy.index')->with('success', $message);
    }

    /**
     * Display the specified resource.
     */
    public function show(UserHierarchy $hierarchy)
    {
        // Check if user has permission to access hierarchy
        if (!auth()->user()->hasPermission('hierarchy')) {
            return redirect()->back()->with('error', 'You do not have permission to view hierarchy.');
        }
        
        $hierarchy->load(['user', 'location', 'newDepartment', 'manager', 'subordinates.user']);
        return view('hierarchy.show', compact('hierarchy'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(UserHierarchy $hierarchy)
    {
        // Check if user has permission to access hierarchy
        if (!auth()->user()->hasPermission('hierarchy')) {
            return redirect()->back()->with('error', 'You do not have permission to edit hierarchy.');
        }
        
        $users = User::with('hierarchies')->get();
        $locations = Location::all();
        $departments = NewDepartment::active()->get();
        $positionLevels = [
            'administrator' => 'Company Administrator',
            'project_manager' => 'Project Manager',
            'assistant_manager' => 'Assistant Manager',
            'engineering_manager' => 'Engineering Manager',
            'hr_manager' => 'HR Manager',
            'employee' => 'Employee'
        ];
        
        return view('hierarchy.edit', compact('hierarchy', 'users', 'locations', 'departments', 'positionLevels'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, UserHierarchy $hierarchy)
    {
        // Check if user has permission to access hierarchy
        if (!auth()->user()->hasPermission('hierarchy')) {
            return redirect()->back()->with('error', 'You do not have permission to update hierarchy.');
        }
        
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'location_id' => 'required|exists:locations,id',
            'new_department_id' => 'nullable|exists:new_departments,id',
            'manager_id' => 'nullable|exists:users,id',
            'position_level' => 'required|in:administrator,project_manager,assistant_manager,engineering_manager,hr_manager,employee'
        ]);

        // Special validation for Administrator - only one per company
        if ($request->position_level === 'administrator') {
            $existingAdmin = UserHierarchy::where('position_level', 'administrator')
                ->where('is_active', true)
                ->where('id', '!=', $hierarchy->id)
                ->first();

            if ($existingAdmin) {
                return redirect()->back()->with('error', 'Company already has an Administrator. Only one Administrator is allowed per company.');
            }
        }

        // Special validation for Project Manager - only one per location
        if ($request->position_level === 'project_manager') {
            $existingPM = UserHierarchy::where('location_id', $request->location_id)
                ->where('position_level', 'project_manager')
                ->where('is_active', true)
                ->where('id', '!=', $hierarchy->id)
                ->first();

            if ($existingPM) {
                return redirect()->back()->with('error', 'This location already has a Project Manager. Only one Project Manager is allowed per location.');
            }
        }

        // Auto-assign manager based on position level
        $managerId = $request->manager_id;
        
        if ($request->position_level === 'administrator') {
            // Administrator has no manager
            $managerId = null;
        } elseif ($request->position_level === 'project_manager') {
            // Project Manager reports to Administrator
            $admin = UserHierarchy::where('position_level', 'administrator')
                ->where('is_active', true)
                ->first();
            if ($admin) {
                $managerId = $admin->user_id;
            }
        } elseif ($request->position_level === 'hr_manager') {
            // HR Manager has no specific manager (can be null or assigned manually)
            // Keep the manually assigned manager if provided
            $managerId = $request->manager_id;
        } else {
            // All other positions (employee, assistant_manager, engineering_manager) report to Project Manager of their location
            if (!$managerId) {
                $projectManager = UserHierarchy::where('location_id', $request->location_id)
                    ->where('position_level', 'project_manager')
                    ->where('is_active', true)
                    ->first();
                
                if ($projectManager) {
                    $managerId = $projectManager->user_id;
                }
            }
        }

        // Administrator should not have any department
        $departmentId = ($request->position_level === 'administrator') ? null : $request->new_department_id;

        $hierarchy->update([
            'user_id' => $request->user_id,
            'location_id' => $request->location_id,
            'new_department_id' => $departmentId,
            'manager_id' => $managerId,
            'position_level' => $request->position_level,
        ]);

        $message = 'User hierarchy updated successfully.';
        if ($managerId && !$request->manager_id && $request->position_level !== 'project_manager' && $request->position_level !== 'hr_manager') {
            $message .= ' Automatically assigned to the Project Manager of this location.';
        }

        return redirect()->route('hierarchy.index')->with('success', $message);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UserHierarchy $hierarchy)
    {
        // Check if user has permission to access hierarchy
        if (!auth()->user()->hasPermission('hierarchy')) {
            return redirect()->back()->with('error', 'You do not have permission to delete hierarchy.');
        }
        
        $hierarchy->delete();
        return redirect()->route('hierarchy.index')->with('success', 'User hierarchy deleted successfully.');
    }

    /**
     * Get users by location for dropdown
     */
    public function getUsersByLocation(Request $request)
    {
        $locationId = $request->location_id;
        $users = User::whereHas('hierarchies', function($query) use ($locationId) {
            $query->where('location_id', $locationId);
        })->with('roles')->get();
        
        $users = $users->map(function($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'primary_role' => $user->getPrimaryRole()
            ];
        });
        
        return response()->json($users);
    }

    /**
     * Get Project Manager for a specific location
     */
    public function getProjectManagerByLocation(Request $request)
    {
        $locationId = $request->location_id;
        
        $projectManager = UserHierarchy::where('location_id', $locationId)
            ->where('position_level', 'project_manager')
            ->where('is_active', true)
            ->with('user')
            ->first();
        
        if ($projectManager) {
            return response()->json([
                'success' => true,
                'project_manager' => [
                    'id' => $projectManager->user_id,
                    'name' => $projectManager->user->name,
                    'email' => $projectManager->user->email,
                    'location' => $projectManager->location->name
                ]
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'No Project Manager found for this location'
        ]);
    }

    /**
     * Check if user can be Project Manager for multiple locations
     */
    public function checkMultipleLocationPM(Request $request)
    {
        $userId = $request->user_id;
        $locationId = $request->location_id;
        
        // Get all locations where this user is already Project Manager
        $existingPMLocations = UserHierarchy::where('user_id', $userId)
            ->where('position_level', 'project_manager')
            ->where('is_active', true)
            ->with('location')
            ->get();
        
        return response()->json([
            'can_be_pm' => true,
            'existing_locations' => $existingPMLocations->map(function($hierarchy) {
                return [
                    'location_id' => $hierarchy->location_id,
                    'location_name' => $hierarchy->location->name
                ];
            }),
            'total_pm_locations' => $existingPMLocations->count()
        ]);
    }

    /**
     * Check if location has Project Manager and get PM details
     */
    public function checkLocationPMStatus(Request $request)
    {
        $locationId = $request->location_id;
        
        // Check if location already has a Project Manager
        $existingPM = UserHierarchy::where('location_id', $locationId)
            ->where('position_level', 'project_manager')
            ->where('is_active', true)
            ->with('user')
            ->first();
        
        if ($existingPM) {
            return response()->json([
                'has_pm' => true,
                'pm_details' => [
                    'id' => $existingPM->user_id,
                    'name' => $existingPM->user->name,
                    'email' => $existingPM->user->email
                ],
                'message' => 'This location already has a Project Manager: ' . $existingPM->user->name
            ]);
        }
        
        return response()->json([
            'has_pm' => false,
            'message' => 'No Project Manager assigned to this location yet'
        ]);
    }
}
