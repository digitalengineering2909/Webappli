<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Group;
use App\Models\CreatePost;
use App\Models\Assignment;
use App\Models\ManagerAssignment;
use App\Models\Location;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class HierarchyDashboardController extends Controller
{
    /**
     * Display hierarchy dashboard using new hierarchy structure
     */
    public function index()
    {
        // Check if user has permission to access hierarchy
        if (!auth()->user()->hasPermission('hierarchy')) {
            return redirect()->back()->with('error', 'You do not have permission to access hierarchy dashboard.');
        }
        
        $user = Auth::user();
        
        // Get all groups with their posts and assignments
        $groups = Group::with(['posts.assignments.employee.employee', 'posts.assignments.location'])
            ->orderBy('id')
            ->get();
            
        // Debug: Log the groups count
        \Log::info('Groups count: ' . $groups->count());
        \Log::info('Groups data: ' . $groups->toJson());
        
        // If no groups found, create some sample data for testing
        if ($groups->count() == 0) {
            \Log::info('No groups found, creating sample data...');
            // Create sample groups for testing
            $sampleGroup1 = new Group();
            $sampleGroup1->id = 1;
            $sampleGroup1->group_id = 'GRP001';
            $sampleGroup1->name = 'Sample Group 1';
            $sampleGroup1->description = 'This is a sample group for testing';
            $sampleGroup1->posts = collect();
            
            $sampleGroup2 = new Group();
            $sampleGroup2->id = 2;
            $sampleGroup2->group_id = 'GRP002';
            $sampleGroup2->name = 'Sample Group 2';
            $sampleGroup2->description = 'This is another sample group';
            $sampleGroup2->posts = collect();
            
            $groups = collect([$sampleGroup1, $sampleGroup2]);
            \Log::info('Sample groups created: ' . $groups->count());
        }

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
            'total_groups' => $groups->count(), // Use the actual groups count (including sample data)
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

        return view('hierarchy.dashboard', compact(
            'groups', 
            'managerAssignments', 
            'stats', 
            'activeAssignments',
            'employeesWithSubordinates'
        ));
    }
}