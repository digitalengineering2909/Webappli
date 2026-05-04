<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Group;
use App\Models\CreatePost;
use App\Models\Assignment;
use App\Models\ManagerAssignment;
use App\Models\Location;
use App\Models\User;

class NewHierarchyController extends Controller
{
    public function index()
    {
        // Check if user has permission to access hierarchy
        if (!auth()->user()->hasPermission('hierarchy')) {
            return redirect()->back()->with('error', 'You do not have permission to access new hierarchy.');
        }
        
        // Get all groups with their posts and assignments
        $groups = Group::with(['posts.assignments.employee.employee', 'posts.assignments.location'])
            ->orderBy('id')
            ->get();

        // Get all manager assignments
        $managerAssignments = ManagerAssignment::with([
            'group', 
            'managerGroup', 
            'employee.employee', 
            'manager.employee'
        ])->get();

        // Get all employees with their subordinates (employees they manage) - recursively
        $employeesWithSubordinates = collect();
        
        // Function to recursively get subordinates
        $getSubordinatesRecursively = function($employeeId, $level = 0) use (&$getSubordinatesRecursively) {
            if ($level > 10) return collect(); // Prevent infinite recursion
            
            $subordinates = ManagerAssignment::where('manager_id', $employeeId)
                ->with(['employee.employee', 'group', 'post'])
                ->get();
            
            $subordinatesWithNested = collect();
            foreach ($subordinates as $subordinate) {
                $nestedSubordinates = $getSubordinatesRecursively($subordinate->employee->id, $level + 1);
                $subordinatesWithNested->push([
                    'assignment' => $subordinate,
                    'nested_subordinates' => $nestedSubordinates
                ]);
            }
            
            return $subordinatesWithNested;
        };
        
        // Get all unique employee IDs from all groups and also from manager assignments
        $allEmployeeIds = collect();
        
        // Add employees from group assignments
        foreach ($groups as $group) {
            foreach ($group->posts as $post) {
                foreach ($post->assignments->where('unassigned_at', null) as $assignment) {
                    if ($assignment->employee) {
                        $allEmployeeIds->push($assignment->employee->id);
                    }
                }
            }
        }
        
        // Add all manager IDs from manager assignments (they might not be in group assignments)
        foreach ($managerAssignments as $managerAssignment) {
            if ($managerAssignment->manager_id) {
                $allEmployeeIds->push($managerAssignment->manager_id);
            }
        }
        
        // Remove duplicates
        $allEmployeeIds = $allEmployeeIds->unique();
        
        // Now get subordinates for all employees
        foreach ($allEmployeeIds as $employeeId) {
            $subordinates = $getSubordinatesRecursively($employeeId);
            $employeesWithSubordinates->put($employeeId, [
                'subordinates' => $subordinates
            ]);
        }
        

        // Get statistics
        $stats = [
            'total_groups' => Group::count(),
            'total_posts' => CreatePost::count(),
            'total_assignments' => Assignment::whereNull('unassigned_at')->count(),
            'total_manager_assignments' => ManagerAssignment::count(),
            'total_employees' => User::whereHas('employee')->count(),
            'total_locations' => Location::count(),
        ];

        // Get active assignments for overview
        $activeAssignments = Assignment::with([
            'group', 
            'post', 
            'location', 
            'employee.employee'
        ])
        ->whereNull('unassigned_at')
        ->latest()
        ->limit(10)
        ->get();

        return view('dd_menu.new_hierarchy', compact(
            'groups', 
            'managerAssignments', 
            'stats', 
            'activeAssignments',
            'employeesWithSubordinates'
        ));
    }
}
