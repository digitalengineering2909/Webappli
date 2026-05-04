<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ManagerAssignment;
use App\Models\Group;
use App\Models\CreatePost;
use App\Models\User;
use App\Models\Assignment;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;

class ManagerAssignmentController extends Controller
{
    public function index()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $managerAssignments = ManagerAssignment::with([
            'group', 'managerGroup', 'post', 
            'employee.employee', 'manager.employee', 'creator', 
            'employeePost', 'employeeWing', 'employeeDepartment',
            'managerPost', 'managerWing', 'managerDepartment'
        ])
            ->whereNull('unassigned_at') // Only show active (non-unassigned) manager assignments
            ->latest()
            ->get();
        
        // For each manager assignment, get the CURRENT holder of the employee post
        foreach ($managerAssignments as $assignment) {
            // Use assignment_id if available (location-specific), otherwise fall back to post_id
            if ($assignment->employee_assignment_id) {
                // Direct lookup by assignment ID - this is location-specific
                $currentEmployeeAssignment = Assignment::where('id', $assignment->employee_assignment_id)
                    ->whereNull('unassigned_at')
                    ->with('employee.employee', 'location')
                    ->first();
                
                $assignment->currentEmployeeHolder = $currentEmployeeAssignment ? $currentEmployeeAssignment->employee : null;
            } elseif ($assignment->employee_post_id) {
                // Fallback: Find ANY current assignment for this post (legacy behavior)
                $currentEmployeeAssignment = Assignment::where('post_id', $assignment->employee_post_id)
                    ->whereNull('unassigned_at')
                    ->with('employee.employee')
                    ->first();
                
                $assignment->currentEmployeeHolder = $currentEmployeeAssignment ? $currentEmployeeAssignment->employee : null;
            } else {
                $assignment->currentEmployeeHolder = null;
            }
            
            // Same for manager
            if ($assignment->manager_assignment_id) {
                // Direct lookup by assignment ID - this is location-specific
                $currentManagerAssignment = Assignment::where('id', $assignment->manager_assignment_id)
                    ->whereNull('unassigned_at')
                    ->with('employee.employee', 'location')
                    ->first();
                
                $assignment->currentManagerHolder = $currentManagerAssignment ? $currentManagerAssignment->employee : null;
            } elseif ($assignment->manager_post_id) {
                // Fallback: Find ANY current assignment for this post (legacy behavior)
                $currentManagerAssignment = Assignment::where('post_id', $assignment->manager_post_id)
                    ->whereNull('unassigned_at')
                    ->with('employee.employee')
                    ->first();
                
                $assignment->currentManagerHolder = $currentManagerAssignment ? $currentManagerAssignment->employee : null;
            } else {
                $assignment->currentManagerHolder = null;
            }
        }
        
        $groups = Group::all();
        return view('dd_menu.manager_assignment', compact('managerAssignments', 'groups'));
    }

    public function store(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $request->validate([
            'group_id' => 'required|string|exists:groups,group_id',
            'employee_id' => 'required|integer|exists:users,id',
            'manager_group_id' => 'required|string|exists:groups,group_id',
            'manager_id' => 'required|integer|exists:users,id',
            'description' => 'nullable|string',
        ]);

        // Check if employee is assigned to the selected group (only active assignments)
        $employeeAssignment = Assignment::where('group_id', $request->group_id)
            ->where('employee_id', $request->employee_id)
            ->whereNull('unassigned_at') // Only check active assignments
            ->first();

        if (!$employeeAssignment) {
            return redirect()->back()->with('error', 'Employee is not assigned to this group.');
        }

        // Check if manager is assigned to the manager group (only active assignments)
        $managerAssignment = Assignment::where('group_id', $request->manager_group_id)
            ->where('employee_id', $request->manager_id)
            ->whereNull('unassigned_at') // Only check active assignments
            ->first();

        if (!$managerAssignment) {
            return redirect()->back()->with('error', 'Manager is not assigned to the selected manager group.');
        }

        // Check if trying to assign employee as their own manager
        if ($request->employee_id == $request->manager_id) {
            return redirect()->back()->with('error', 'Employee cannot be their own manager.');
        }

        // Get employee's post from their active assignment
        $employeeAssignment = Assignment::where('group_id', $request->group_id)
            ->where('employee_id', $request->employee_id)
            ->whereNull('unassigned_at')
            ->first();

        // Get manager's post from their active assignment  
        $managerAssignmentCheck = Assignment::where('group_id', $request->manager_group_id)
            ->where('employee_id', $request->manager_id)
            ->whereNull('unassigned_at')
            ->first();

        // USE DIRECT POST IDs FROM FORM (not from first assignment)
        // Form sends the EXACT post selected via hidden inputs
        $employeePostId = $request->employee_post_id ?: ($employeeAssignment ? $employeeAssignment->post_id : null);
        $managerPostId = $request->manager_post_id ?: ($managerAssignmentCheck ? $managerAssignmentCheck->post_id : null);

        // IMPORTANT: Check for duplicate EMPLOYEE_POST + MANAGER_POST combination
        // This is a POST to POST relationship, independent of who currently holds the posts
        // Same employee POST + Same manager POST = Duplicate (blocked)
        // Same employee POST + Different manager POST = Allowed (even if same manager person holds both posts)
        if ($employeePostId && $managerPostId) {
            // Get post models for names
            $employeePost = CreatePost::find($employeePostId);
            $managerPost = CreatePost::find($managerPostId);
            
            // Debug logging
            \Log::info('Manager Assignment Duplicate Check', [
                'employee_post_id' => $employeePostId,
                'employee_post_name' => $employeePost ? $employeePost->user : 'N/A',
                'manager_post_id' => $managerPostId,
                'manager_post_name' => $managerPost ? $managerPost->user : 'N/A',
            ]);
            
            $existingAssignment = ManagerAssignment::where('employee_post_id', $employeePostId)
                ->where('manager_post_id', $managerPostId) // Check manager POST, not manager person
                ->whereNull('unassigned_at') // Only check active assignments
                ->first();

            if ($existingAssignment) {
                $employeePostName = $employeePost ? $employeePost->user : 'N/A';
                $managerPostName = $managerPost ? $managerPost->user : 'N/A';
                
                \Log::warning('Duplicate POST-to-POST combination found', [
                    'existing_assignment_id' => $existingAssignment->id,
                    'employee_post' => $employeePostName,
                    'manager_post' => $managerPostName,
                ]);
                
                return redirect()->back()
                    ->with('error', 'Cannot assign! The employee post "' . $employeePostName . '" (ID: ' . $employeePostId . ') is already assigned to manager post "' . $managerPostName . '" (ID: ' . $managerPostId . '). This is a duplicate POST-to-POST relationship. Please select a DIFFERENT manager post.')
                    ->withInput();
            } else {
                \Log::info('No duplicate found, proceeding with creation');
            }
        }

        $newManagerAssignment = ManagerAssignment::create([
            'group_id' => $request->group_id,
            'post_id' => null, // No post dependency
            'employee_id' => $request->employee_id,
            'employee_post_id' => $employeePostId, // Use the selected post ID directly
            'employee_assignment_id' => $request->employee_assignment_id, // NEW: Track specific assignment (location)
            'employee_wing_id' => $employeeAssignment ? $employeeAssignment->wing_id : null,
            'employee_department_id' => $employeeAssignment ? $employeeAssignment->department_id : null,
            'manager_group_id' => $request->manager_group_id,
            'manager_id' => $request->manager_id,
            'manager_post_id' => $managerPostId, // Use the selected post ID directly
            'manager_assignment_id' => $request->manager_assignment_id, // NEW: Track specific assignment (location)
            'manager_wing_id' => $managerAssignmentCheck ? $managerAssignmentCheck->wing_id : null,
            'manager_department_id' => $managerAssignmentCheck ? $managerAssignmentCheck->department_id : null,
            'description' => $request->description,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('manager_assignment.index')->with('success', 'Manager assigned successfully!');
    }

    public function update(Request $request, $id)
    {
        $managerAssignment = ManagerAssignment::findOrFail($id);

        $request->validate([
            'group_id' => 'required|string|exists:groups,group_id',
            'employee_id' => 'required|integer|exists:users,id',
            'manager_group_id' => 'required|string|exists:groups,group_id',
            'manager_id' => 'required|integer|exists:users,id',
            'description' => 'nullable|string',
        ]);

        // Similar validation logic as in store method
        if ($request->employee_id == $request->manager_id) {
            return response()->json(['error' => 'Employee cannot be their own manager.'], 400);
        }

        // Get employee's post from their active assignment
        $employeeAssignment = Assignment::where('group_id', $request->group_id)
            ->where('employee_id', $request->employee_id)
            ->whereNull('unassigned_at')
            ->first();

        // Get manager's post from their active assignment
        $managerAssignmentCheck = Assignment::where('group_id', $request->manager_group_id)
            ->where('employee_id', $request->manager_id)
            ->whereNull('unassigned_at')
            ->first();

        // USE DIRECT POST IDs FROM FORM (if provided via AJAX update)
        $employeePostId = $request->employee_post_id ?: ($employeeAssignment ? $employeeAssignment->post_id : null);
        $managerPostId = $request->manager_post_id ?: ($managerAssignmentCheck ? $managerAssignmentCheck->post_id : null);

        // Check for duplicate EMPLOYEE_POST + MANAGER_POST combination (excluding current assignment)
        if ($employeePostId && $managerPostId) {
            $employeePost = CreatePost::find($employeePostId);
            $managerPost = CreatePost::find($managerPostId);
            
            $duplicateCheck = ManagerAssignment::where('employee_post_id', $employeePostId)
                ->where('manager_post_id', $managerPostId) // Check manager POST, not manager person
                ->where('id', '!=', $id) // Exclude current assignment
                ->whereNull('unassigned_at')
                ->first();

            if ($duplicateCheck) {
                $employeePostName = $employeePost ? $employeePost->user : 'N/A';
                $managerPostName = $managerPost ? $managerPost->user : 'N/A';
                
                return response()->json([
                    'error' => 'Cannot update! The employee post "' . $employeePostName . '" is already assigned to manager post "' . $managerPostName . '". This is a duplicate POST-to-POST relationship. Please select a DIFFERENT manager post.'
                ], 400);
            }
        }

        $managerAssignment->update([
            'group_id' => $request->group_id,
            'post_id' => null,
            'employee_id' => $request->employee_id,
            'employee_post_id' => $employeePostId, // Use the selected post ID directly
            'employee_assignment_id' => $request->employee_assignment_id, // NEW: Track specific assignment (location)
            'employee_wing_id' => $employeeAssignment ? $employeeAssignment->wing_id : null,
            'employee_department_id' => $employeeAssignment ? $employeeAssignment->department_id : null,
            'manager_group_id' => $request->manager_group_id,
            'manager_id' => $request->manager_id,
            'manager_post_id' => $managerPostId, // Use the selected post ID directly
            'manager_assignment_id' => $request->manager_assignment_id, // NEW: Track specific assignment (location)
            'manager_wing_id' => $managerAssignmentCheck ? $managerAssignmentCheck->wing_id : null,
            'manager_department_id' => $managerAssignmentCheck ? $managerAssignmentCheck->department_id : null,
            'description' => $request->description,
        ]);

        return response()->json(true);
    }

    /**
     * Unassign manager (mark as unassigned, not delete).
     */
    public function unassign(Request $request, $id)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }

        $request->validate([
            'unassign_reason' => 'nullable|string|max:500',
        ]);

        $managerAssignment = ManagerAssignment::findOrFail($id);
        
        // Mark as unassigned
        $managerAssignment->update([
            'unassigned_at' => now(),
            'unassigned_by' => Auth::id(),
            'unassign_reason' => $request->unassign_reason,
        ]);

        return redirect()->route('manager_assignment.index')
            ->with('success', 'Manager unassigned successfully! The post relationship is preserved and you can assign a new manager anytime.');
    }

    /**
     * Show manager assignment history.
     */
    public function history(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        // Get filter parameters
        $filters = [
            'group_id' => $request->get('group_id'),
            'employee_post' => $request->get('employee_post'),
            'manager_group_id' => $request->get('manager_group_id'),
            'manager_post' => $request->get('manager_post'),
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to'),
            'search' => $request->get('search'),
        ];

        // Build query for historical manager assignments
        $query = ManagerAssignment::with([
            'group', 'managerGroup', 
            'employee.employee', 'manager.employee', 
            'creator', 'unassignedBy',
            'employeePost', 'employeeWing', 'employeeDepartment',
            'managerPost', 'managerWing', 'managerDepartment'
        ])
            ->whereNotNull('unassigned_at');

        // Apply filters
        if ($filters['group_id']) {
            $query->where('group_id', $filters['group_id']);
        }

        if ($filters['employee_post']) {
            $query->where('employee_post_id', $filters['employee_post']);
        }

        if ($filters['manager_group_id']) {
            $query->where('manager_group_id', $filters['manager_group_id']);
        }

        if ($filters['manager_post']) {
            $query->where('manager_post_id', $filters['manager_post']);
        }

        if ($filters['date_from']) {
            $query->whereDate('unassigned_at', '>=', $filters['date_from']);
        }

        if ($filters['date_to']) {
            $query->whereDate('unassigned_at', '<=', $filters['date_to']);
        }

        if ($filters['search']) {
            $query->where(function($q) use ($filters) {
                $q->whereHas('employeePost', function($postQuery) use ($filters) {
                    $postQuery->where('user', 'like', '%' . $filters['search'] . '%');
                })->orWhereHas('managerPost', function($postQuery) use ($filters) {
                    $postQuery->where('user', 'like', '%' . $filters['search'] . '%');
                })->orWhereHas('employee', function($empQuery) use ($filters) {
                    $empQuery->where('name', 'like', '%' . $filters['search'] . '%');
                })->orWhereHas('manager', function($mgrQuery) use ($filters) {
                    $mgrQuery->where('name', 'like', '%' . $filters['search'] . '%');
                });
            });
        }

        $historicalManagerAssignments = $query->latest('unassigned_at')->paginate(20);

        // Get filter options
        $groups = Group::all();
        $employeePosts = CreatePost::all();
        $managerPosts = CreatePost::all();

        return view('dd_menu.manager_assignment_history', compact(
            'historicalManagerAssignments', 
            'groups', 
            'employeePosts',
            'managerPosts',
            'filters'
        ));
    }

    public function destroy($id)
    {
        $managerAssignment = ManagerAssignment::findOrFail($id);
        $managerAssignment->delete();
        return redirect()->route('manager_assignment.index')->with('success', 'Manager assignment deleted successfully');
    }

    // AJAX method to get employees by group (allowing multiple manager assignments)
    public function getEmployeesByGroup(Request $request)
    {
        $group_id = $request->group_id;
        
        // Get all employees assigned to this group (only active assignments)
        $assignments = Assignment::where('group_id', $group_id)
            ->whereNull('unassigned_at') // Only active assignments
            ->with(['employee.employee', 'post.wing', 'post.department', 'wing', 'department', 'location', 'employee' => function($query) {
                $query->where('approval_status', 'approved')
                      ->where('is_active', true);
            }])
            ->get()
            ->filter(function($assignment) {
                return $assignment->employee; // Only keep assignments with valid employee
            });
        
        // Map to include post, wing, department, and location information
        $employeesWithPosts = $assignments->map(function($assignment) {
            $wingName = $assignment->wing ? $assignment->wing->name : ($assignment->post && $assignment->post->wing ? $assignment->post->wing->name : 'N/A');
            $deptName = $assignment->department ? $assignment->department->name : ($assignment->post && $assignment->post->department ? $assignment->post->department->name : 'N/A');
            
            return [
                'id' => $assignment->employee->id,
                'name' => $assignment->employee->name,
                'employee_id' => $assignment->employee->employee ? $assignment->employee->employee->employee_id : 'N/A',
                'post_id' => $assignment->post_id,
                'post_name' => $assignment->post ? $assignment->post->user : 'No Post',
                'wing_name' => $wingName,
                'department_name' => $deptName,
                'location_name' => $assignment->location ? $assignment->location->name : 'N/A', // NEW
                'assignment_id' => $assignment->id,
            ];
        })->values();
        
        // Return all employees with their posts (allowing multiple manager assignments)
        return response()->json($employeesWithPosts);
    }

    // AJAX method to get potential managers by group
    public function getManagersByGroup(Request $request)
    {
        $group_id = $request->group_id;
        
        $assignments = Assignment::where('group_id', $group_id)
            ->whereNull('unassigned_at') // Only active assignments
            ->with(['employee.employee', 'post.wing', 'post.department', 'wing', 'department', 'location', 'employee' => function($query) {
                $query->where('approval_status', 'approved')
                      ->where('is_active', true);
            }])
            ->get()
            ->filter(function($assignment) {
                return $assignment->employee; // Only keep assignments with valid employee
            });
        
        // Map to include post, wing, department, and location information
        $managersWithPosts = $assignments->map(function($assignment) {
            $wingName = $assignment->wing ? $assignment->wing->name : ($assignment->post && $assignment->post->wing ? $assignment->post->wing->name : 'N/A');
            $deptName = $assignment->department ? $assignment->department->name : ($assignment->post && $assignment->post->department ? $assignment->post->department->name : 'N/A');
            
            return [
                'id' => $assignment->employee->id,
                'name' => $assignment->employee->name,
                'employee_id' => $assignment->employee->employee ? $assignment->employee->employee->employee_id : 'N/A',
                'post_id' => $assignment->post_id,
                'post_name' => $assignment->post ? $assignment->post->user : 'No Post',
                'wing_name' => $wingName,
                'department_name' => $deptName,
                'location_name' => $assignment->location ? $assignment->location->name : 'N/A', // NEW
                'assignment_id' => $assignment->id,
            ];
        })->values();
        
        return response()->json($managersWithPosts);
    }

    // AJAX method to get parent group for manager group dropdown
    public function getParentGroup(Request $request)
    {
        $employee_group_id = $request->employee_group_id;
        
        // Convert group_id to integer for proper numeric comparison
        $employee_group_id_int = (int) $employee_group_id;
        
        // Get all groups with group_id less than the selected group's group_id
        // This will show only higher-level groups (lower group_id values)
        $parentGroups = Group::whereRaw('CAST(group_id AS UNSIGNED) < ?', [$employee_group_id_int])
            ->orderByRaw('CAST(group_id AS UNSIGNED) ASC') // Show highest level first (lowest group_id)
            ->get();
        
        return response()->json($parentGroups);
    }
}
