<?php

namespace App\Http\Controllers;

use App\Models\LeaveApplication;
use App\Models\EmployeeEmergencyLeave;
use App\Models\ManagerAssignment;
use App\Models\Assignment;
use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LeaveApprovalController extends Controller
{
    public function index(Request $request)
    {
        $currentUser = Auth::user();
        $currentUserId = $currentUser->id;
        $isAdmin = $currentUser->isAdmin();
        $isHR = $currentUser->hasPermission('hr');
        
        // Check if user is a manager
        $isManager = ManagerAssignment::where('manager_id', $currentUserId)
            ->whereNull('unassigned_at')
            ->exists();
        
        // Allow access if user is Admin, HR, or Manager
        if (!$isAdmin && !$isHR && !$isManager) {
            abort(403, 'You do not have permission to access this page. Only managers, HR, and Admin can access.');
        }
        
        // Get employee IDs that the current user manages (if manager, not Admin/HR)
        $managedEmployeeIds = collect();
        if (!$isAdmin && !$isHR && $isManager) {
            // Get all user IDs of employees managed by this user
            // Note: ManagerAssignment.employee_id is user_id (not employee table id)
            $managedUserIds = ManagerAssignment::where('manager_id', $currentUserId)
                ->whereNull('unassigned_at')
                ->pluck('employee_id') // This is actually user_id in ManagerAssignment
                ->unique();
            
            // Get employee IDs from user IDs (employees.user_id -> employees.id)
            $managedEmployeeIds = DB::table('employees')
                ->whereIn('user_id', $managedUserIds)
                ->pluck('id');
        }
        
        // Get status filter from request (default: all)
        $statusFilter = $request->get('status', 'all');
        
        // Get all leave applications with leave types from pivot table
        $leaveApplicationsQuery = LeaveApplication::with([
            'employee', 
            'recommendationBy', 
            'locationHeadForwardedBy', 
            'hrApprovedBy',
            'parentLeave'
        ]);
        
        // Apply status filter if not 'all'
        if ($statusFilter !== 'all') {
            $leaveApplicationsQuery->where('status', $statusFilter);
        }
        
        // Filter by managed employees if manager (not Admin/HR)
        if (!$isAdmin && !$isHR && $isManager && $managedEmployeeIds->isNotEmpty()) {
            $leaveApplicationsQuery->whereIn('employee_id', $managedEmployeeIds);
        }
        
        $allLeaves = $leaveApplicationsQuery->orderByDesc('created_at')->get();
        
        // Load leave types for each application from pivot table
        foreach ($allLeaves as $leave) {
            $leaveTypeData = DB::table('leave_application_leave_types')
                ->join('leave_types', 'leave_application_leave_types.leave_type_id', '=', 'leave_types.id')
                ->where('leave_application_leave_types.leave_application_id', $leave->id)
                ->select('leave_types.id', 'leave_types.short_name', 'leave_types.full_name', 'leave_application_leave_types.days')
                ->get();
            $leave->leaveTypesData = $leaveTypeData;
        }
        
        // Get emergency leaves with status filter
        $emergencyLeavesQuery = EmployeeEmergencyLeave::with(['employee', 'approver']);
        
        // Apply status filter if not 'all'
        if ($statusFilter !== 'all') {
            $emergencyLeavesQuery->where('status', $statusFilter);
        }
        
        // Filter by managed employees if manager (not Admin/HR)
        if (!$isAdmin && !$isHR && $isManager && $managedEmployeeIds->isNotEmpty()) {
            $emergencyLeavesQuery->whereIn('employee_id', $managedEmployeeIds);
        }
        
        $allEmergencyLeaves = $emergencyLeavesQuery->orderByDesc('created_at')->get();
        
        // Get location head info for each leave
        $locationHeadIds = DB::table('location_heads')
            ->where('user_id', $currentUserId)
            ->pluck('location_id');
        
        // Check if current user is a location head for any employee
        $isLocationHead = $locationHeadIds->isNotEmpty();
        
        // Process each leave to check if current user is manager or location head
        foreach ($allLeaves as $leave) {
            $employee = $leave->employee;
            $leave->isCurrentUserManager = false;
            $leave->isCurrentUserLocationHead = false;
            
            if ($employee && $employee->user_id) {
                // Check if current user is manager for this employee
                $isManagerForEmployee = ManagerAssignment::where('employee_id', $employee->user_id)
                    ->where('manager_id', $currentUserId)
                    ->whereNull('unassigned_at')
                    ->exists();
                
                $leave->isCurrentUserManager = $isManagerForEmployee;
                
                // Check if current user is location head for this employee's location
                $assignment = Assignment::where('employee_id', $employee->user_id)
                    ->whereNull('unassigned_at')
                    ->first();
                
                if ($assignment && $assignment->location_id) {
                    $leave->isCurrentUserLocationHead = $locationHeadIds->contains($assignment->location_id);
                }
            }
        }
        
        // Get leave types for display
        $leaveTypes = \App\Models\LeaveType::orderBy('full_name')->get();
        $leaveTypesMap = $leaveTypes->pluck('full_name', 'short_name')->toArray();
        
        return view('hr.leave.approval', compact(
            'allLeaves',
            'allEmergencyLeaves',
            'statusFilter',
            'isHR',
            'isAdmin',
            'isManager',
            'isLocationHead',
            'leaveTypesMap',
            'leaveTypes'
        ));
    }
}
