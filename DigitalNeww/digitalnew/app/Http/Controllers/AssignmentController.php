<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assignment;
use App\Models\Group;
use App\Models\CreatePost;
use App\Models\Location;
use App\Models\NewDepartment;
use App\Models\Wing;
use App\Models\User;
use App\Models\Employee;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AssignmentController extends Controller
{
    public function index()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        // Get active assignments (not unassigned)
        $assignments = Assignment::with(['group', 'post.wing', 'post.department', 'location', 'employee.employee', 'creator', 'unassignedBy'])
            ->whereNull('unassigned_at')
            ->latest()
            ->get();
            
        $groups = Group::all();
        $locations = Location::all();
        $users = User::whereHas('employee')->get();
        
        return view('dd_menu.assignment', compact('assignments', 'groups', 'locations', 'users'));
    }

    public function history(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        // Get filter parameters
        $filters = [
            'group_id' => $request->get('group_id'),
            'post_id' => $request->get('post_id'),
            'location_id' => $request->get('location_id'),
            'employee_id' => $request->get('employee_id'),
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to'),
            'search' => $request->get('search'),
        ];

        // Build query for historical assignments
        $query = Assignment::with([
            'group', 
            'post', 
            'location', 
            'department', 
            'employee.employee', 
            'creator', 
            'unassignedBy',
            'managerAssignments.manager.employee',
            'managerAssignments.managerGroup'
        ])
            ->whereNotNull('unassigned_at');

        // Apply filters
        if ($filters['group_id']) {
            $query->where('group_id', $filters['group_id']);
        }

        if ($filters['post_id']) {
            $query->where('post_id', $filters['post_id']);
        }

        if ($filters['location_id']) {
            $query->where('location_id', $filters['location_id']);
        }

        if ($filters['employee_id']) {
            $query->where('employee_id', $filters['employee_id']);
        }

        if ($filters['date_from']) {
            $query->whereDate('unassigned_at', '>=', $filters['date_from']);
        }

        if ($filters['date_to']) {
            $query->whereDate('unassigned_at', '<=', $filters['date_to']);
        }

        if ($filters['search']) {
            $query->whereHas('employee', function($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%');
            })->orWhereHas('post', function($q) use ($filters) {
                $q->where('user', 'like', '%' . $filters['search'] . '%');
            })->orWhereHas('location', function($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%');
            });
        }

        $historicalAssignments = $query->latest('unassigned_at')->paginate(20);

        // Get filter options
        $groups = Group::all();
        $locations = Location::all();
        $users = User::whereHas('employee')->get();
        $posts = \App\Models\CreatePost::all();

        return view('dd_menu.assignment_history', compact('historicalAssignments', 'groups', 'locations', 'users', 'posts', 'filters'));
    }

    public function store(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $request->validate([
            'group_id' => 'required|string|exists:groups,group_id',
            'post_id' => 'required|integer|exists:user_post,id',
            'location_id' => 'required|integer|exists:locations,id',
            'employee_id' => 'required|integer|exists:users,id',
            'description' => 'nullable|string',
        ]);

        // IMPORTANT: Check if this post is already assigned at THIS location
        // One post can only be assigned to ONE employee PER LOCATION
        // But the same post CAN be assigned to different employees at different locations
        $existingAssignment = Assignment::where('post_id', $request->post_id)
            ->where('location_id', $request->location_id) // NEW: Check location too
            ->whereNull('unassigned_at')
            ->first();
        
        if ($existingAssignment) {
            $employeeName = $existingAssignment->employee ? $existingAssignment->employee->name : 'Unknown';
            $locationName = $existingAssignment->location ? $existingAssignment->location->name : 'this location';
            return redirect()->back()
                ->with('error', 'This post is already assigned to ' . $employeeName . ' at ' . $locationName . '. A post cannot be shared by multiple employees at the same location.')
                ->withInput();
        }

        // Get the post to retrieve wing_id and department_id
        $post = CreatePost::findOrFail($request->post_id);

        // Create the assignment with wing_id and department_id from the post
        $assignment = Assignment::create([
            'group_id' => $request->group_id,
            'post_id' => $request->post_id,
            'location_id' => $request->location_id,
            'wing_id' => $post->wing_id,
            'department_id' => $post->department_id,
            'employee_id' => $request->employee_id,
            'description' => $request->description,
            'created_by' => Auth::id(),
        ]);

        // Update employee table with location_id, department_id and role_id
        $user = User::find($request->employee_id);
        if ($user && $user->employee) {
            // Find the role created for this group
            $role = Role::where('group_manager_id', $request->group_id)->first();
            
            if ($role) {
                $user->employee->update([
                    'location_id' => $request->location_id,
                    'department_id' => $post->department_id, // Use department_id from post
                    'role_id' => $role->group_manager_id, // Use group_manager_id instead of role ID
                ]);
            }
        }

        return redirect()->route('assignment.index')->with('success', 'Assignment created successfully!');
    }

    public function update(Request $request, $id)
    {
        $assignment = Assignment::with(['group', 'post', 'location', 'employee'])->findOrFail($id);

        $request->validate([
            'group_id' => 'required|string|exists:groups,group_id',
            'post_id' => 'required|integer|exists:user_post,id',
            'location_id' => 'required|integer|exists:locations,id',
            'employee_id' => 'required|integer|exists:users,id',
            'description' => 'nullable|string',
            'edit_reason' => 'nullable|string',
        ]);

        // IMPORTANT: Check if this post is already assigned to a DIFFERENT employee at THIS location
        // One post can only be assigned to ONE employee PER LOCATION
        // But the same post CAN be assigned to different employees at different locations
        $existingAssignment = Assignment::where('post_id', $request->post_id)
            ->where('location_id', $request->location_id) // NEW: Check location too
            ->where('id', '!=', $id) // Exclude current assignment
            ->whereNull('unassigned_at')
            ->first();
        
        if ($existingAssignment) {
            $employeeName = $existingAssignment->employee ? $existingAssignment->employee->name : 'Unknown';
            $locationName = $existingAssignment->location ? $existingAssignment->location->name : 'this location';
            return response()->json([
                'success' => false,
                'message' => 'This post is already assigned to ' . $employeeName . ' at ' . $locationName . '. A post cannot be shared by multiple employees at the same location.'
            ], 422);
        }

        // Get the post to retrieve wing_id and department_id
        $post = CreatePost::findOrFail($request->post_id);

        // Store old values for history tracking
        $oldValues = [
            'group_id' => $assignment->group_id,
            'post_id' => $assignment->post_id,
            'location_id' => $assignment->location_id,
            'wing_id' => $assignment->wing_id,
            'department_id' => $assignment->department_id,
            'employee_id' => $assignment->employee_id,
            'description' => $assignment->description,
        ];

        // Track changes and save to history
        $this->trackAssignmentChanges($assignment, [
            'group_id' => $request->group_id,
            'post_id' => $request->post_id,
            'location_id' => $request->location_id,
            'wing_id' => $post->wing_id,
            'department_id' => $post->department_id,
            'employee_id' => $request->employee_id,
            'description' => $request->description,
        ], $oldValues, $request->edit_reason);

        // Update assignment with wing_id and department_id from the post
        $assignment->update([
            'group_id' => $request->group_id,
            'post_id' => $request->post_id,
            'location_id' => $request->location_id,
            'wing_id' => $post->wing_id,
            'department_id' => $post->department_id,
            'employee_id' => $request->employee_id,
            'description' => $request->description,
        ]);

        // Update employee table with location_id, department_id and role_id
        $user = User::find($request->employee_id);
        if ($user && $user->employee) {
            // Find the role created for this group
            $role = Role::where('group_manager_id', $request->group_id)->first();
            
            if ($role) {
                $user->employee->update([
                    'location_id' => $request->location_id,
                    'department_id' => $post->department_id, // Use department_id from post
                    'role_id' => $role->group_manager_id, // Use group_manager_id instead of role ID
                ]);
            }
        }

        return response()->json(true);
    }

    /**
     * Track assignment changes and save to history.
     */
    private function trackAssignmentChanges($assignment, $newValues, $oldValues, $editReason = null)
    {
        $fieldsToTrack = [
            'group_id' => 'Group',
            'post_id' => 'Post',
            'location_id' => 'Location',
            'wing_id' => 'Wing',
            'department_id' => 'Department',
            'employee_id' => 'Employee',
            'description' => 'Description',
        ];

        foreach ($fieldsToTrack as $field => $fieldName) {
            $oldValue = $oldValues[$field] ?? null;
            $newValue = $newValues[$field] ?? null;

                // For simple fields
                if ($oldValue != $newValue) {
                    \App\Models\AssignmentEditHistory::create([
                        'assignment_id' => $assignment->id,
                        'field_name' => $fieldName,
                        'old_value' => $this->formatFieldValue($field, $oldValue),
                        'new_value' => $this->formatFieldValue($field, $newValue),
                        'edited_by' => Auth::id(),
                        'edited_at' => now(),
                        'edit_reason' => $editReason,
                    ]);
            }
        }
    }

    /**
     * Format field value for display.
     */
    private function formatFieldValue($field, $value)
    {
        if ($value === null) {
            return 'N/A';
        }

        switch ($field) {
            case 'group_id':
                $group = \App\Models\Group::find($value);
                return $group ? $group->name : $value;
            case 'post_id':
                $post = \App\Models\CreatePost::find($value);
                return $post ? $post->user : $value;
            case 'location_id':
                $location = \App\Models\Location::find($value);
                return $location ? $location->name : $value;
            case 'wing_id':
                $wing = \App\Models\Wing::find($value);
                return $wing ? $wing->name : $value;
            case 'department_id':
                $department = \App\Models\NewDepartment::find($value);
                return $department ? $department->name : $value;
            case 'employee_id':
                $employee = User::find($value);
                return $employee ? $employee->name . ' (' . ($employee->employee ? $employee->employee->employee_id : 'N/A') . ')' : $value;
            default:
                return $value;
        }
    }

    /**
     * Get all active assignments for an employee (for unassign modal).
     */
    public function getEmployeeAssignments(Request $request)
    {
        $employeeId = $request->get('employee_id');
        
        $assignments = Assignment::with(['group', 'post.wing', 'post.department', 'location'])
            ->where('employee_id', $employeeId)
            ->whereNull('unassigned_at')
            ->get();
        
        $assignmentsData = $assignments->map(function($assignment) {
            return [
                'id' => $assignment->id,
                'post_name' => $assignment->post->user ?? 'N/A',
                'group_name' => $assignment->group->name ?? 'N/A',
                'location_name' => $assignment->location->name ?? 'N/A',
                'wing_name' => $assignment->post->wing->name ?? 'N/A',
                'department_name' => $assignment->post->department->name ?? 'N/A',
            ];
        });
        
        return response()->json([
            'success' => true,
            'assignments' => $assignmentsData
        ]);
    }

    /**
     * Unassign employee from multiple posts.
     */
    public function unassignMultiple(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }

        $request->validate([
            'assignment_ids' => 'required|array',
            'assignment_ids.*' => 'exists:assignments,id',
            'unassign_reason' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();
        
        try {
            $unassignedCount = 0;
            $employeeName = null;

            foreach ($request->assignment_ids as $assignmentId) {
                $assignment = Assignment::findOrFail($assignmentId);
                
                if (!$employeeName) {
                    $employeeName = $assignment->employee ? $assignment->employee->name : 'Employee';
                }
                
                // Unassign the assignment
                $assignment->update([
                    'unassigned_at' => now(),
                    'unassigned_by' => Auth::id(),
                    'unassign_reason' => $request->unassign_reason,
                ]);

                // NOTE: We do NOT cascade to manager assignments anymore
                // Manager assignments are POST-based, not employee-based
                // When employee changes, only the "current holder" updates (shown dynamically)
                // The manager assignment relationship (post → post) remains intact

                $unassignedCount++;
            }

            // Check if employee still has any active assignments
            $remainingAssignments = Assignment::where('employee_id', $assignment->employee_id)
                ->whereNull('unassigned_at')
                ->latest()
                ->get();

            $user = User::find($assignment->employee_id);
            
            if ($remainingAssignments->count() == 0) {
                // No remaining assignments - clear role_id
                if ($user && $user->employee) {
                    $user->employee->update([
                        'role_id' => null,
                    ]);
                }
            } else {
                // Still has remaining assignments - update role_id to latest assignment's role
                $latestAssignment = $remainingAssignments->first();
                if ($user && $user->employee && $latestAssignment) {
                    $user->employee->update([
                        'role_id' => $latestAssignment->group_id,
                    ]);
                }
            }

            // Clear user's permission cache (if any exists)
            if ($user) {
                // Force refresh user instance to clear any cached relationships
                $user->refresh();
                $user->load('roles', 'employee', 'assignments');
            }

            DB::commit();

            $message = $employeeName . ' has been unassigned from ' . $unassignedCount . ' post(s) successfully!';
            
            // Add info about remaining assignments
            if ($remainingAssignments->count() > 0) {
                $message .= ' They still have ' . $remainingAssignments->count() . ' active assignment(s).';
            }

            return redirect()->route('assignment.index')->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Failed to unassign: ' . $e->getMessage());
        }
    }

    public function unassign(Request $request, $id)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }

        // Debug: Log the request
        \Log::info('Unassign method called', [
            'id' => $id,
            'request_data' => $request->all(),
            'user_id' => Auth::id()
        ]);

        $request->validate([
            'unassign_reason' => 'nullable|string|max:500',
        ]);

        $assignment = Assignment::findOrFail($id);
        
        DB::beginTransaction();
        
        try {
            // Unassign the assignment
            $assignment->update([
                'unassigned_at' => now(),
                'unassigned_by' => Auth::id(),
                'unassign_reason' => $request->unassign_reason,
            ]);

            // NOTE: We do NOT cascade to manager assignments anymore
            // Manager assignments are POST-based, not employee-based
            // When employee changes, only the "current holder" updates (shown dynamically)
            // The manager assignment relationship (post → post) remains intact

            // Check if employee still has other active assignments
            $remainingAssignments = Assignment::where('employee_id', $assignment->employee_id)
                ->whereNull('unassigned_at')
                ->latest()
                ->get();

            $user = User::find($assignment->employee_id);
            
            if ($remainingAssignments->count() == 0) {
                // No remaining assignments - clear role_id
            if ($user && $user->employee) {
                $user->employee->update([
                        'role_id' => null,
                    ]);
                }
            } else {
                // Still has remaining assignments - update role_id to latest assignment's role
                $latestAssignment = $remainingAssignments->first();
                if ($user && $user->employee && $latestAssignment) {
                    $user->employee->update([
                        'role_id' => $latestAssignment->group_id,
                    ]);
                }
            }

            // Clear user's cached data
            if ($user) {
                $user->refresh();
                $user->load('roles', 'employee', 'assignments');
            }

            DB::commit();

            $message = 'Employee unassigned successfully!';
            if ($remainingAssignments->count() > 0) {
                $message .= ' They still have ' . $remainingAssignments->count() . ' active assignment(s).';
            }

            return redirect()->route('assignment.index')->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Failed to unassign employee: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }

        $assignment = Assignment::findOrFail($id);
        
        DB::beginTransaction();
        
        try {
            // NOTE: We do NOT cascade to manager assignments anymore
            // Manager assignments are POST-based, not employee-based
            // When employee is removed/deleted, the manager assignment remains
            // The post relationship stays intact, only current holder changes

            // Clear the employee's role_id before deleting the assignment
            $user = User::find($assignment->employee_id);
            if ($user && $user->employee) {
                $user->employee->update([
                    'role_id' => null, // Clear the role assignment
                ]);
            }
            
            $assignment->forceDelete(); // Permanently delete
            
            DB::commit();

            $message = 'Assignment permanently deleted';

            return redirect()->route('assignment.index')->with('success', $message);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Failed to delete assignment: ' . $e->getMessage());
        }
    }

    // AJAX method to get posts by group and location
    // IMPORTANT: One post can only be assigned to ONE employee per location
    // But the same post can be assigned to different employees at different locations
    // One employee CAN have multiple posts
    public function getPostsByGroup(Request $request)
    {
        $group_id = $request->group_id;
        $location_id = $request->location_id; // NEW: Get location for filtering
        $currentAssignmentId = $request->get('current_assignment_id'); // For edit mode
        
        // Get all posts for the group
        $allPosts = CreatePost::where('group_id', $group_id)->get();
        
        // Get already assigned post IDs for this group AND location combination
        // This allows the same post to be used at different locations
        $query = Assignment::where('group_id', $group_id)
            ->whereNull('unassigned_at'); // Only active assignments
        
        // NEW: Filter by location if provided - posts are only unavailable for the SAME location
        if ($location_id) {
            $query->where('location_id', $location_id);
        }
        
        // In edit mode, exclude current assignment from the check
        if ($currentAssignmentId) {
            $query->where('id', '!=', $currentAssignmentId);
        }
        
        $assignedPostIds = $query->pluck('post_id')->toArray();
        
        // Filter out posts assigned to THIS specific location only
        // Posts assigned to other locations will still be available
        $availablePosts = $allPosts->reject(function ($post) use ($assignedPostIds) {
            return in_array($post->id, $assignedPostIds);
        });
        
        return response()->json($availablePosts->values());
    }
    
        
    // AJAX method to get available employees (NOW: All employees can have multiple assignments)
    public function getAvailableEmployees(Request $request)
    {
        // Get only APPROVED and ACTIVE employees from the system
        // NOTE: Employees can now have multiple assignments, so we return all available employees
        $allEmployees = User::whereHas('employee')->with('employee')
            ->where('approval_status', 'approved')
            ->where('is_active', true)
            ->get();
            
        // Map employees with their active assignments count
        $employeesWithCount = $allEmployees->map(function($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'approval_status' => $user->approval_status,
                    'is_active' => $user->is_active,
                'employee' => $user->employee ? [
                    'employee_id' => $user->employee->employee_id,
                    'id' => $user->employee->id
                ] : null,
                'active_assignments_count' => $user->assignments()->whereNull('unassigned_at')->count()
            ];
        });
        
        // Debug: Log what employees we found
        Log::info('Found employees for assignment (multiple assignments allowed)', [
            'total_employees' => $employeesWithCount->count(),
            'sample_employee' => $employeesWithCount->first()
        ]);
        
        // Return all employees with their assignment counts
        return response()->json($employeesWithCount->values());
    }

    /**
     * Get assignment data for editing.
     */
    public function getAssignmentData($id)
    {
        try {
            $assignment = Assignment::findOrFail($id);
            
            $data = [
                'group_id' => $assignment->group_id,
                'post_id' => $assignment->post_id,
                'location_id' => $assignment->location_id,
                'employee_id' => $assignment->employee_id,
                'description' => $assignment->description,
            ];
            
            return response()->json([
                'success' => true,
                'data' => $data
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Assignment not found: ' . $e->getMessage()
            ], 404);
        }
    }

    /**
     * Show assignment edit history.
     */
    public function editHistory()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }

        $editHistory = \App\Models\AssignmentEditHistory::with(['assignment.group', 'assignment.post', 'assignment.employee', 'editor'])
            ->orderBy('edited_at', 'desc')
            ->paginate(50);

        return view('dd_menu.assignment_edit_history', compact('editHistory'));
    }

    /**
     * Show edit history for a specific assignment.
     */
    public function assignmentEditHistory($assignmentId)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }

        $assignment = Assignment::with(['group', 'post', 'employee'])->findOrFail($assignmentId);
        
        $editHistory = \App\Models\AssignmentEditHistory::with(['editor'])
            ->where('assignment_id', $assignmentId)
            ->orderBy('edited_at', 'desc')
            ->get();

        return view('dd_menu.assignment_specific_edit_history', compact('assignment', 'editHistory'));
    }
}
