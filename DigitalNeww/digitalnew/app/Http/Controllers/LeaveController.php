<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveApplication;
use App\Models\EmployeeDailyAttendance;
use App\Models\EmployeeEmergencyLeave;
use App\Models\Location;
use App\Models\ManagerAssignment;
use App\Models\Role;
use App\Models\LeaveType;
use App\Models\LeaveAssignment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Assignment;
use App\Models\User;

class LeaveController extends Controller
{
    public function apply(Request $request)
    {
        $user = Auth::user();
        $isAdminOrHR = $user->isAdmin() || $user->hasPermission('hr');

        // Get current employee
        $currentEmployee = Employee::where('user_id', Auth::id())->first();

        // Get all employees for dropdown (if admin/HR)
        $employees = collect();
        if ($isAdminOrHR) {
            $employees = Employee::orderBy('name')->get();
        }

        // Get selected employee ID from request or use current employee
        $selectedEmployeeId = $request->get('employee_id', $currentEmployee ? $currentEmployee->id : null);
        $selectedEmployee = $selectedEmployeeId ?Employee::find($selectedEmployeeId) : $currentEmployee;

        if (!$selectedEmployee) {
            abort(404, 'Employee record not found.');
        }

        // Check if employee has an approved leave that hasn't ended yet
        // Once approved, employee can only apply for extension/early return until the leave ends
        $today = Carbon::today('Asia/Kolkata');

        // First, find the base approved leave (regular)
        $baseLeave = LeaveApplication::where('employee_id', $selectedEmployee->id)
            ->where('status', 'approved')
            ->where(function ($query) {
            $query->where('leave_category', 'regular')
                ->orWhereNull('leave_category'); // Include old leaves without category
        })
            ->where('end_date', '>=', $today) // Leave hasn't ended yet
            ->with('leaveTypes')
            ->orderBy('start_date', 'desc')
            ->first();

        $activeLeave = $baseLeave;

        // If base leave exists, check for approved extensions and early returns to get effective end date
        if ($baseLeave) {
            // Find the latest approved extension for this base leave
            $latestExtension = LeaveApplication::where('employee_id', $selectedEmployee->id)
                ->where('status', 'approved')
                ->where('leave_category', 'extension')
                ->where('parent_leave_id', $baseLeave->id)
                ->where('end_date', '>=', $today)
                ->orderBy('end_date', 'desc')
                ->first();

            // Find the latest approved early return for this base leave
            // Note: Early returns always have parent_leave_id = base leave ID
            // and their end_date is the new effective end date after reduction
            $latestEarlyReturn = LeaveApplication::where('employee_id', $selectedEmployee->id)
                ->where('status', 'approved')
                ->where('leave_category', 'early_return')
                ->where('parent_leave_id', $baseLeave->id)
                ->where('end_date', '>=', $today)
                ->orderBy('end_date', 'desc')
                ->first();

            // Calculate effective end date: 
            // 1. If early return exists, use early return's end date (new effective end date)
            // 2. Else if extension exists, use extension's end date
            // 3. Else use base leave's end date
            if ($latestEarlyReturn) {
                // Update the end_date to show the early return's end date (new effective end date)
                $baseLeave->end_date = $latestEarlyReturn->end_date;
            }
            elseif ($latestExtension) {
                // Update the end_date to show the extended date
                $baseLeave->end_date = $latestExtension->end_date;
            }

            // Load leave types for early return functionality
            $baseLeave->load('leaveTypes');
        }

        // Get leave assignments for selected employee
        $leaveAssignments = LeaveAssignment::where('employee_id', $selectedEmployee->id)
            ->with('leaveType')
            ->get();

        // Get only assigned leave types (filtered by leave assignments)
        $assignedLeaveTypeIds = $leaveAssignments->pluck('leave_type_id')->toArray();
        $leaveTypes = LeaveType::whereIn('id', $assignedLeaveTypeIds)
            ->orderBy('full_name')
            ->get();

        // Calculate leave balance for each leave type
        $leaveBalances = [];
        foreach ($leaveAssignments as $assignment) {
            $leaveTypeId = $assignment->leave_type_id;
            $assignedDays = $assignment->days;

            // Get used days from approved leaves using pivot table
            // For early return: calculate net used days = (parent leave days - early return days) + other leaves
            // Step 1: Get all approved leaves excluding parent leave/extensions AND early returns (if early return exists)
            $usedDaysExcludingParent = DB::table('leave_application_leave_types')
                ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
                ->leftJoin('leave_applications as base_leave', function ($join) {
                // Get base leave: either this is the base leave, or this is an extension and we get its parent
                $join->on(function ($q) {
                        $q->whereColumn('base_leave.id', 'leave_applications.id')
                            ->where(function ($q2) {
                        $q2->where('base_leave.leave_category', '=', 'regular')
                            ->orWhereNull('base_leave.leave_category');
                    }
                    );
                }
                )->orOn(function ($q) {
                        $q->whereColumn('base_leave.id', 'leave_applications.parent_leave_id')
                            ->where('leave_applications.leave_category', '=', 'extension');
                    }
                    );
                })
                ->leftJoin('leave_applications as early_returns', function ($join) {
                $join->on('early_returns.parent_leave_id', '=', 'base_leave.id')
                    ->where('early_returns.leave_category', '=', 'early_return')
                    ->where('early_returns.status', '=', 'approved');
            })
                ->leftJoin('leave_application_leave_types as early_return_types', function ($join) use ($leaveTypeId) {
                $join->on('early_return_types.leave_application_id', '=', 'early_returns.id')
                    ->where('early_return_types.leave_type_id', '=', $leaveTypeId);
            })
                ->where('leave_applications.employee_id', $selectedEmployee->id)
                ->where('leave_applications.status', 'approved')
                ->where('leave_application_leave_types.leave_type_id', $leaveTypeId)
                ->where(function ($query) {
                // Include leave if: 
                // - (not a base leave/extension) OR (no early return) OR (early return exists but doesn't have this leave type)
                // AND
                // - (not an early return leave)
                // Exclude leave if: (base leave/extension AND early return exists AND has this leave type) OR (this is an early return)
                $query->where(function ($q) {
                        $q->whereNull('base_leave.id')
                            ->orWhereNull('early_returns.id')
                            ->orWhereNull('early_return_types.leave_application_id');
                    }
                    )
                        ->where(function ($q) {
                    $q->where('leave_applications.leave_category', '!=', 'early_return')
                        ->orWhereNull('leave_applications.leave_category');
                }
                );
            })
                ->sum('leave_application_leave_types.days');

            // Step 2: Get parent leave days (base + extensions) for this leave type
            $parentLeaveDays = DB::table('leave_application_leave_types')
                ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
                ->leftJoin('leave_applications as base_leave', function ($join) {
                $join->on(function ($q) {
                        $q->whereColumn('base_leave.id', 'leave_applications.id')
                            ->where(function ($q2) {
                        $q2->where('base_leave.leave_category', '=', 'regular')
                            ->orWhereNull('base_leave.leave_category');
                    }
                    );
                }
                )->orOn(function ($q) {
                        $q->whereColumn('base_leave.id', 'leave_applications.parent_leave_id')
                            ->where('leave_applications.leave_category', '=', 'extension');
                    }
                    );
                })
                ->leftJoin('leave_applications as early_returns', function ($join) {
                $join->on('early_returns.parent_leave_id', '=', 'base_leave.id')
                    ->where('early_returns.leave_category', '=', 'early_return')
                    ->where('early_returns.status', '=', 'approved');
            })
                ->leftJoin('leave_application_leave_types as early_return_types', function ($join) use ($leaveTypeId) {
                $join->on('early_return_types.leave_application_id', '=', 'early_returns.id')
                    ->where('early_return_types.leave_type_id', '=', $leaveTypeId);
            })
                ->where('leave_applications.employee_id', $selectedEmployee->id)
                ->where('leave_applications.status', 'approved')
                ->where('leave_application_leave_types.leave_type_id', $leaveTypeId)
                ->whereNotNull('base_leave.id')
                ->whereNotNull('early_returns.id')
                ->whereNotNull('early_return_types.leave_application_id')
                ->sum('leave_application_leave_types.days');

            // Step 3: Get early return days (reduction amount)
            $earlyReturnDays = DB::table('leave_application_leave_types')
                ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
                ->where('leave_applications.employee_id', $selectedEmployee->id)
                ->where('leave_applications.status', 'approved')
                ->where('leave_applications.leave_category', '=', 'early_return')
                ->where('leave_application_leave_types.leave_type_id', $leaveTypeId)
                ->sum('leave_application_leave_types.days');

            // Step 4: Calculate net used days
            // If early return exists: usedDays = (other leaves) + (parent leave days - early return days)
            // Otherwise: usedDays = all approved leaves
            if ($parentLeaveDays > 0 && $earlyReturnDays > 0) {
                $usedDays = $usedDaysExcludingParent + ($parentLeaveDays - $earlyReturnDays);
            }
            else {
                $usedDays = $usedDaysExcludingParent + $parentLeaveDays;
            }

            // Step 5: Add approved emergency/temporary leave days for this leave type
            $emergencyLeaveDays = EmployeeEmergencyLeave::where('employee_id', $selectedEmployee->id)
                ->where('status', 'approved')
                ->where('leave_type', $assignment->leaveType->short_name)
                ->count(); // Each emergency leave is 1 day

            // Add emergency leave days to used days
            $usedDays += $emergencyLeaveDays;

            // Step 6: Add manual leave entries from daily attendance
            // These are leaves marked directly in daily attendance (not through leave applications)
            // IMPORTANT: We need to exclude manual leaves that were created from approved leave applications
            // (because those are already counted in the pivot table above)

            // Get all dates that are covered by approved leave applications for this leave type
            $approvedLeaveDates = DB::table('leave_application_leave_types')
                ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
                ->where('leave_applications.employee_id', $selectedEmployee->id)
                ->where('leave_applications.status', 'approved')
                ->where('leave_application_leave_types.leave_type_id', $leaveTypeId)
                ->select('leave_applications.start_date', 'leave_applications.end_date')
                ->get();

            // Build array of all dates covered by approved leave applications
            $coveredDates = [];
            foreach ($approvedLeaveDates as $leave) {
                $startDate = Carbon::parse($leave->start_date);
                $endDate = Carbon::parse($leave->end_date);
                $currentDate = $startDate->copy();
                while ($currentDate->lte($endDate)) {
                    $coveredDates[] = $currentDate->format('Y-m-d');
                    $currentDate->addDay();
                }
            }

            // Count only manual leaves that are NOT covered by approved leave applications
            // Get all manual leave entries first
            $allManualLeaves = EmployeeDailyAttendance::where('employee_id', $selectedEmployee->id)
                ->where('is_leave', true)
                ->where('leave_type', $assignment->leaveType->short_name)
                ->where('status', 'approved')
                ->get();

            // Filter out leaves that are already covered by approved leave applications
            $manualLeaveDays = 0;
            foreach ($allManualLeaves as $manualLeave) {
                $leaveDate = Carbon::parse($manualLeave->date)->format('Y-m-d');
                if (!in_array($leaveDate, $coveredDates)) {
                    $manualLeaveDays++;
                }
            }

            // Add manual leave days to used days
            $usedDays += $manualLeaveDays;

            // Get pending days from pending leaves using pivot table
            $pendingDays = DB::table('leave_application_leave_types')
                ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
                ->where('leave_applications.employee_id', $selectedEmployee->id)
                ->where('leave_applications.status', 'pending')
                ->where('leave_application_leave_types.leave_type_id', $leaveTypeId)
                ->sum('leave_application_leave_types.days');

            // Also count pending emergency leaves for this leave type
            $pendingEmergencyLeaveDays = EmployeeEmergencyLeave::where('employee_id', $selectedEmployee->id)
                ->where('status', 'pending')
                ->where('leave_type', $assignment->leaveType->short_name)
                ->count();

            // Add pending emergency leave days to pending days
            $pendingDays += $pendingEmergencyLeaveDays;

            // Calculate available days (assigned - used - pending)
            $availableDays = max(0, $assignedDays - $usedDays - $pendingDays);

            $leaveBalances[$leaveTypeId] = [
                'assigned' => $assignedDays,
                'used' => $usedDays,
                'pending' => $pendingDays,
                'available' => $availableDays,
                'leave_type' => $assignment->leaveType,
            ];
        }

        // Get user's regular leave applications with status information (for selected employee)
        $myLeaves = LeaveApplication::where('employee_id', $selectedEmployee->id)
            ->with(['recommendationBy', 'locationHeadForwardedBy', 'hrApprovedBy', 'parentLeave', 'leaveTypes'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        // Calculate entered days for early return leaves (sum from pivot table)
        $myLeaves->each(function ($leave) {
            if ($leave->leave_category === 'early_return') {
                // Sum days from pivot table for early return
                $enteredDays = $leave->leaveTypes->sum(function ($lt) {
                            return $lt->pivot->days ?? 0;
                        }
                        );
                        $leave->entered_days = $enteredDays;
                    }
                    else {
                        // For regular/extension, use total_days
                        $leave->entered_days = $leave->total_days;
                    }
                });

        // Get user's temporary/emergency leave applications (for selected employee)
        $myTemporaryLeaves = EmployeeEmergencyLeave::where('employee_id', $selectedEmployee->id)
            ->with(['approver'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        // Get employee's user_id for manager and location head lookup
        $employeeUserId = $selectedEmployee->user_id;

        // For each regular leave, get manager and location head information
        $myLeaves->each(function ($leave) use ($employeeUserId) {
            // Get manager information
            if ($employeeUserId) {
                $managerAssignment = ManagerAssignment::where('employee_id', $employeeUserId)
                    ->whereNull('unassigned_at')
                    ->with(['manager.employee'])
                    ->first();

                if ($managerAssignment && $managerAssignment->manager) {
                    $managerUser = $managerAssignment->manager;
                    $managerEmployee = $managerUser->employee ?? null;
                    $leave->managerName = $managerEmployee ? $managerEmployee->name : $managerUser->name;
                }
                else {
                    $leave->managerName = null;
                }
            }
            else {
                $leave->managerName = null;
            }

            // Get location head information
            if ($employeeUserId) {
                $assignment = Assignment::where('employee_id', $employeeUserId)
                    ->whereNull('unassigned_at')
                    ->first();

                if ($assignment && $assignment->location_id) {
                    $locationHead = DB::table('location_heads')
                        ->join('employees', 'location_heads.employee_id', '=', 'employees.id')
                        ->where('location_heads.location_id', $assignment->location_id)
                        ->select('employees.name as location_head_name')
                        ->first();

                    $leave->locationHeadName = $locationHead ? $locationHead->location_head_name : null;
                }
                else {
                    $leave->locationHeadName = null;
                }
            }
            else {
                $leave->locationHeadName = null;
            }

            // Get HR information
            $hrRole = Role::where('name', 'HR')->orWhere('name', 'hr')->first();
            if ($hrRole && $hrRole->group_manager_id) {
                $hrAssignments = Assignment::where('group_id', $hrRole->group_manager_id)
                    ->whereNull('unassigned_at')
                    ->with(['employee.employee'])
                    ->get();

                $hrNames = $hrAssignments->map(function ($hrAssignment) {
                            $user = $hrAssignment->employee;
                            $hrEmployee = $user ? $user->employee : null;
                            return $hrEmployee ? $hrEmployee->name : ($user ? $user->name : null);
                        }
                        )->filter()->unique()->values();

                        $leave->hrNames = $hrNames->isNotEmpty() ? $hrNames->implode(', ') : null;
                    }
                    else {
                        $leave->hrNames = null;
                    }
                });

        // Get parent leave's leave types for early return with remaining days calculation
        $parentLeaveTypes = collect();
        $parentLeaveRemainingDays = [];
        $effectiveEndDate = null;
        $effectiveTotalDays = null;

        if ($activeLeave) {
            $activeLeave->load('leaveTypes');

            // Get all approved extensions for this base leave
            $approvedExtensions = LeaveApplication::where('employee_id', $selectedEmployee->id)
                ->where('status', 'approved')
                ->where('leave_category', 'extension')
                ->where('parent_leave_id', $activeLeave->id)
                ->with('leaveTypes')
                ->orderBy('end_date', 'asc')
                ->get();

            // Calculate effective end date (including extensions)
            $latestExtension = $approvedExtensions->last();
            $effectiveEndDate = $latestExtension ? $latestExtension->end_date : $activeLeave->end_date;
            $effectiveTotalDays = $activeLeave->start_date->diffInDays($effectiveEndDate) + 1;

            // Merge leave types from base leave and all extensions
            $parentLeaveTypesMap = [];

            // Add base leave's leave types
            foreach ($activeLeave->leaveTypes as $leaveType) {
                $parentLeaveTypesMap[$leaveType->id] = [
                    'leaveType' => $leaveType,
                    'totalDays' => $leaveType->pivot->days ?? 0
                ];
            }

            // Add extension leave types (sum days if same leave type appears in multiple extensions)
            foreach ($approvedExtensions as $extension) {
                foreach ($extension->leaveTypes as $leaveType) {
                    $leaveTypeId = $leaveType->id;
                    if (isset($parentLeaveTypesMap[$leaveTypeId])) {
                        // Add days to existing leave type
                        $parentLeaveTypesMap[$leaveTypeId]['totalDays'] += ($leaveType->pivot->days ?? 0);
                    }
                    else {
                        // Add new leave type from extension
                        $parentLeaveTypesMap[$leaveTypeId] = [
                            'leaveType' => $leaveType,
                            'totalDays' => $leaveType->pivot->days ?? 0
                        ];
                    }
                }
            }

            // Convert map to collection with proper structure
            $parentLeaveTypes = collect($parentLeaveTypesMap)->map(function ($item) {
                $leaveType = $item['leaveType'];
                // Create a mock pivot object with total days
                $leaveType->setRelation('pivot', (object)['days' => $item['totalDays']]);
                return $leaveType;
            })->values(); // Ensure it's a collection with numeric keys

            // Calculate remaining days for early return (total days from base + all extensions)
            foreach ($parentLeaveTypes as $leaveType) {
                $totalDays = $leaveType->pivot->days ?? 0;
                $parentLeaveRemainingDays[$leaveType->id] = $totalDays;
            }
        }
        else {
            // If no active leave, ensure parentLeaveTypes is an empty collection
            $parentLeaveTypes = collect();
        }

        return view('hr.leave.apply', compact(
            'selectedEmployee',
            'currentEmployee',
            'employees',
            'isAdminOrHR',
            'leaveTypes',
            'leaveBalances',
            'myLeaves',
            'myTemporaryLeaves',
            'activeLeave',
            'parentLeaveTypes',
            'parentLeaveRemainingDays',
            'effectiveEndDate',
            'effectiveTotalDays'
        ));
    }

    /**
     * Show the form for temporary leave application
     */
    public function applyTemporary(Request $request)
    {
        $user = Auth::user();
        $isAdminOrHR = $user->isAdmin() || $user->hasPermission('hr');

        // Get current employee
        $currentEmployee = Employee::where('user_id', Auth::id())->first();

        // Get all employees for dropdown (if admin/HR)
        $employees = collect();
        if ($isAdminOrHR) {
            $employees = Employee::orderBy('name')->get();
        }

        // Get selected employee ID from request or use current employee
        $selectedEmployeeId = $request->get('employee_id', $currentEmployee ? $currentEmployee->id : null);
        $selectedEmployee = $selectedEmployeeId ?Employee::find($selectedEmployeeId) : $currentEmployee;

        if (!$selectedEmployee) {
            abort(404, 'Employee record not found.');
        }

        // Get leave assignments for selected employee
        $leaveAssignments = LeaveAssignment::where('employee_id', $selectedEmployee->id)
            ->with('leaveType')
            ->get();

        // Get only assigned leave types (filtered by leave assignments) - all types, not just non-payable
        $assignedLeaveTypeIds = $leaveAssignments->pluck('leave_type_id')->toArray();
        $leaveTypes = LeaveType::whereIn('id', $assignedLeaveTypeIds)
            ->orderBy('short_name')
            ->get();

        // Get recent temporary leaves for sidebar
        $myTemporaryLeaves = EmployeeEmergencyLeave::where('employee_id', $selectedEmployee->id)
            ->orderBy('leave_date', 'desc')
            ->get();

        return view('hr.leave.temporary', compact(
            'selectedEmployee',
            'currentEmployee',
            'employees',
            'isAdminOrHR',
            'leaveTypes',
            'myTemporaryLeaves'
        ));
    }

    /**
     * Show the form for editing a rejected leave application
     */
    public function edit(LeaveApplication $leaveApplication)
    {
        $currentUser = Auth::user();
        $isAdminOrHR = $currentUser->isAdmin() || $currentUser->hasPermission('hr');

        // Get current employee
        $currentEmployee = Employee::where('user_id', Auth::id())->first();

        // Check if user can edit this leave
        if (!$isAdminOrHR && $leaveApplication->employee_id !== $currentEmployee->id) {
            abort(403, 'You are not authorized to edit this leave application.');
        }

        // Check if leave is editable
        if ($leaveApplication->status !== 'rejected' || !$leaveApplication->is_editable) {
            return redirect()->route('hr.leave.apply')->with('error', 'This leave application cannot be edited.');
        }

        // Get all employees for dropdown (if admin/HR)
        $employees = collect();
        if ($isAdminOrHR) {
            $employees = Employee::orderBy('name')->get();
        }

        $selectedEmployee = $leaveApplication->employee;

        // Get leave assignments for selected employee
        $leaveAssignments = LeaveAssignment::where('employee_id', $selectedEmployee->id)
            ->with('leaveType')
            ->get();

        // Get only assigned leave types (filtered by leave assignments)
        $assignedLeaveTypeIds = $leaveAssignments->pluck('leave_type_id')->toArray();
        $leaveTypes = LeaveType::whereIn('id', $assignedLeaveTypeIds)
            ->orderBy('full_name')
            ->get();

        // Calculate leave balance for each leave type (exclude current leave)
        $leaveBalances = [];
        foreach ($leaveAssignments as $assignment) {
            $leaveTypeId = $assignment->leave_type_id;
            $assignedDays = $assignment->days;

            // Get used days from approved leaves using pivot table (exclude current leave)
            // For early return: calculate net used days = (parent leave days - early return days) + other leaves
            // Step 1: Get all approved leaves excluding parent leave/extensions AND early returns (if early return exists)
            $usedDaysExcludingParent = DB::table('leave_application_leave_types')
                ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
                ->leftJoin('leave_applications as base_leave', function ($join) {
                $join->on(function ($q) {
                        $q->whereColumn('base_leave.id', 'leave_applications.id')
                            ->where(function ($q2) {
                        $q2->where('base_leave.leave_category', '=', 'regular')
                            ->orWhereNull('base_leave.leave_category');
                    }
                    );
                }
                )->orOn(function ($q) {
                        $q->whereColumn('base_leave.id', 'leave_applications.parent_leave_id')
                            ->where('leave_applications.leave_category', '=', 'extension');
                    }
                    );
                })
                ->leftJoin('leave_applications as early_returns', function ($join) {
                $join->on('early_returns.parent_leave_id', '=', 'base_leave.id')
                    ->where('early_returns.leave_category', '=', 'early_return')
                    ->where('early_returns.status', '=', 'approved');
            })
                ->leftJoin('leave_application_leave_types as early_return_types', function ($join) use ($leaveTypeId) {
                $join->on('early_return_types.leave_application_id', '=', 'early_returns.id')
                    ->where('early_return_types.leave_type_id', '=', $leaveTypeId);
            })
                ->where('leave_applications.employee_id', $selectedEmployee->id)
                ->where('leave_applications.status', 'approved')
                ->where('leave_applications.id', '!=', $leaveApplication->id)
                ->where('leave_application_leave_types.leave_type_id', $leaveTypeId)
                ->where(function ($query) {
                // Include leave if: 
                // - (not a base leave/extension) OR (no early return) OR (early return exists but doesn't have this leave type)
                // AND
                // - (not an early return leave)
                // Exclude leave if: (base leave/extension AND early return exists AND has this leave type) OR (this is an early return)
                $query->where(function ($q) {
                        $q->whereNull('base_leave.id')
                            ->orWhereNull('early_returns.id')
                            ->orWhereNull('early_return_types.leave_application_id');
                    }
                    )
                        ->where(function ($q) {
                    $q->where('leave_applications.leave_category', '!=', 'early_return')
                        ->orWhereNull('leave_applications.leave_category');
                }
                );
            })
                ->sum('leave_application_leave_types.days');

            // Step 2: Get parent leave days (base + extensions) for this leave type
            $parentLeaveDays = DB::table('leave_application_leave_types')
                ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
                ->leftJoin('leave_applications as base_leave', function ($join) {
                $join->on(function ($q) {
                        $q->whereColumn('base_leave.id', 'leave_applications.id')
                            ->where(function ($q2) {
                        $q2->where('base_leave.leave_category', '=', 'regular')
                            ->orWhereNull('base_leave.leave_category');
                    }
                    );
                }
                )->orOn(function ($q) {
                        $q->whereColumn('base_leave.id', 'leave_applications.parent_leave_id')
                            ->where('leave_applications.leave_category', '=', 'extension');
                    }
                    );
                })
                ->leftJoin('leave_applications as early_returns', function ($join) {
                $join->on('early_returns.parent_leave_id', '=', 'base_leave.id')
                    ->where('early_returns.leave_category', '=', 'early_return')
                    ->where('early_returns.status', '=', 'approved');
            })
                ->leftJoin('leave_application_leave_types as early_return_types', function ($join) use ($leaveTypeId) {
                $join->on('early_return_types.leave_application_id', '=', 'early_returns.id')
                    ->where('early_return_types.leave_type_id', '=', $leaveTypeId);
            })
                ->where('leave_applications.employee_id', $selectedEmployee->id)
                ->where('leave_applications.status', 'approved')
                ->where('leave_applications.id', '!=', $leaveApplication->id)
                ->where('leave_application_leave_types.leave_type_id', $leaveTypeId)
                ->whereNotNull('base_leave.id')
                ->whereNotNull('early_returns.id')
                ->whereNotNull('early_return_types.leave_application_id')
                ->sum('leave_application_leave_types.days');

            // Step 3: Get early return days (reduction amount)
            $earlyReturnDays = DB::table('leave_application_leave_types')
                ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
                ->where('leave_applications.employee_id', $selectedEmployee->id)
                ->where('leave_applications.status', 'approved')
                ->where('leave_applications.leave_category', '=', 'early_return')
                ->where('leave_applications.id', '!=', $leaveApplication->id)
                ->where('leave_application_leave_types.leave_type_id', $leaveTypeId)
                ->sum('leave_application_leave_types.days');

            // Step 4: Calculate net used days
            if ($parentLeaveDays > 0 && $earlyReturnDays > 0) {
                $usedDays = $usedDaysExcludingParent + ($parentLeaveDays - $earlyReturnDays);
            }
            else {
                $usedDays = $usedDaysExcludingParent + $parentLeaveDays;
            }

            // Step 5: Add approved emergency/temporary leave days for this leave type
            $emergencyLeaveDays = EmployeeEmergencyLeave::where('employee_id', $selectedEmployee->id)
                ->where('status', 'approved')
                ->where('leave_type', $assignment->leaveType->short_name)
                ->count(); // Each emergency leave is 1 day

            // Add emergency leave days to used days
            $usedDays += $emergencyLeaveDays;

            // Step 6: Add manual leave entries from daily attendance
            // These are leaves marked directly in daily attendance (not through leave applications)
            // IMPORTANT: We need to exclude manual leaves that were created from approved leave applications
            // (because those are already counted in the pivot table above)

            // Get all dates that are covered by approved leave applications for this leave type
            $approvedLeaveDates = DB::table('leave_application_leave_types')
                ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
                ->where('leave_applications.employee_id', $selectedEmployee->id)
                ->where('leave_applications.status', 'approved')
                ->where('leave_application_leave_types.leave_type_id', $leaveTypeId)
                ->select('leave_applications.start_date', 'leave_applications.end_date')
                ->get();

            // Build array of all dates covered by approved leave applications
            $coveredDates = [];
            foreach ($approvedLeaveDates as $leave) {
                $startDate = Carbon::parse($leave->start_date);
                $endDate = Carbon::parse($leave->end_date);
                $currentDate = $startDate->copy();
                while ($currentDate->lte($endDate)) {
                    $coveredDates[] = $currentDate->format('Y-m-d');
                    $currentDate->addDay();
                }
            }

            // Count only manual leaves that are NOT covered by approved leave applications
            // Get all manual leave entries first
            $allManualLeaves = EmployeeDailyAttendance::where('employee_id', $selectedEmployee->id)
                ->where('is_leave', true)
                ->where('leave_type', $assignment->leaveType->short_name)
                ->where('status', 'approved')
                ->get();

            // Filter out leaves that are already covered by approved leave applications
            $manualLeaveDays = 0;
            foreach ($allManualLeaves as $manualLeave) {
                $leaveDate = Carbon::parse($manualLeave->date)->format('Y-m-d');
                if (!in_array($leaveDate, $coveredDates)) {
                    $manualLeaveDays++;
                }
            }

            // Add manual leave days to used days
            $usedDays += $manualLeaveDays;

            // Get pending days from pending leaves using pivot table (exclude current leave)
            $pendingDays = DB::table('leave_application_leave_types')
                ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
                ->where('leave_applications.employee_id', $selectedEmployee->id)
                ->where('leave_applications.status', 'pending')
                ->where('leave_applications.id', '!=', $leaveApplication->id)
                ->where('leave_application_leave_types.leave_type_id', $leaveTypeId)
                ->sum('leave_application_leave_types.days');

            // Also count pending emergency leaves for this leave type
            $pendingEmergencyLeaveDays = EmployeeEmergencyLeave::where('employee_id', $selectedEmployee->id)
                ->where('status', 'pending')
                ->where('leave_type', $assignment->leaveType->short_name)
                ->count();

            // Add pending emergency leave days to pending days
            $pendingDays += $pendingEmergencyLeaveDays;

            // Calculate available days (assigned - used - pending)
            $availableDays = max(0, $assignedDays - $usedDays - $pendingDays);

            $leaveBalances[$leaveTypeId] = [
                'assigned' => $assignedDays,
                'used' => $usedDays,
                'pending' => $pendingDays,
                'available' => $availableDays,
                'leave_type' => $assignment->leaveType,
            ];
        }

        // Get leave types used in this application
        $leaveApplication->load('leaveTypes');
        $selectedLeaveTypes = $leaveApplication->leaveTypes->map(function ($lt) {
            return [
            'leave_type_id' => $lt->id,
            'days' => $lt->pivot->days ?? 0
            ];
        })->toArray();

        // Get user's regular leave applications with status information (for selected employee)
        $myLeaves = LeaveApplication::where('employee_id', $selectedEmployee->id)
            ->with(['recommendationBy', 'locationHeadForwardedBy', 'hrApprovedBy', 'parentLeave', 'leaveTypes'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        // Calculate entered days for early return leaves (sum from pivot table)
        $myLeaves->each(function ($leave) {
            if ($leave->leave_category === 'early_return') {
                // Sum days from pivot table for early return
                $enteredDays = $leave->leaveTypes->sum(function ($lt) {
                            return $lt->pivot->days ?? 0;
                        }
                        );
                        $leave->entered_days = $enteredDays;
                    }
                    else {
                        // For regular/extension, use total_days
                        $leave->entered_days = $leave->total_days;
                    }
                });

        // Get user's temporary/emergency leave applications (for selected employee)
        $myTemporaryLeaves = EmployeeEmergencyLeave::where('employee_id', $selectedEmployee->id)
            ->with(['approver'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        // Get employee's user_id for manager and location head lookup
        $employeeUserId = $selectedEmployee->user_id;

        // For each regular leave, get manager and location head information
        $myLeaves->each(function ($leave) use ($employeeUserId) {
            // Get manager information
            if ($employeeUserId) {
                $managerAssignment = ManagerAssignment::where('employee_id', $employeeUserId)
                    ->whereNull('unassigned_at')
                    ->with(['manager.employee'])
                    ->first();

                if ($managerAssignment && $managerAssignment->manager) {
                    $managerUser = $managerAssignment->manager;
                    $managerEmployee = $managerUser->employee ?? null;
                    $leave->managerName = $managerEmployee ? $managerEmployee->name : $managerUser->name;
                }
                else {
                    $leave->managerName = null;
                }
            }
            else {
                $leave->managerName = null;
            }

            // Get location head information
            if ($employeeUserId) {
                $assignment = Assignment::where('employee_id', $employeeUserId)
                    ->whereNull('unassigned_at')
                    ->first();

                if ($assignment && $assignment->location_id) {
                    $locationHead = DB::table('location_heads')
                        ->where('location_heads.location_id', $assignment->location_id)
                        ->join('users', 'location_heads.user_id', '=', 'users.id')
                        ->leftJoin('employees', 'users.id', '=', 'employees.user_id')
                        ->select('users.name as user_name', 'employees.name as employee_name')
                        ->first();

                    if ($locationHead) {
                        $leave->locationHeadName = $locationHead->employee_name ?? $locationHead->user_name;
                    }
                    else {
                        $leave->locationHeadName = null;
                    }
                }
                else {
                    $leave->locationHeadName = null;
                }
            }
            else {
                $leave->locationHeadName = null;
            }
        });

        // When editing, don't show extension/early return options
        $activeLeave = null;

        return view('hr.leave.apply', compact(
            'selectedEmployee',
            'employees',
            'leaveBalances',
            'myLeaves',
            'myTemporaryLeaves',
            'leaveTypes',
            'isAdminOrHR',
            'leaveApplication',
            'selectedLeaveTypes',
            'activeLeave'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $isAdminOrHR = $user->isAdmin() || $user->hasPermission('hr');

        // Get employee - either from request (for admin/HR) or current user
        $employeeId = $request->get('employee_id');
        if ($employeeId && $isAdminOrHR) {
            $employee = Employee::find($employeeId);
        }
        else {
            $employee = Employee::where('user_id', Auth::id())->first();
        }

        if (!$employee) {
            return back()->with('error', 'Employee record not found.');
        }

        // Check if this is an update (editing rejected leave)
        $leaveApplicationId = $request->input('leave_application_id');
        $isUpdate = false;
        $existingLeave = null;

        if ($leaveApplicationId) {
            $existingLeave = LeaveApplication::find($leaveApplicationId);
            if ($existingLeave && $existingLeave->status === 'rejected' && $existingLeave->is_editable && $existingLeave->employee_id === $employee->id) {
                $isUpdate = true;
            }
            else {
                return back()->with('error', 'Invalid leave application for editing.')->withInput();
            }
        }

        // Check if this is a temporary leave (should not happen as temporary leave has separate route)
        if ($request->has('is_temporary_leave') && $request->is_temporary_leave == '1') {
            return redirect()->route('hr.leave.temporary')
                ->with('error', 'Please use the temporary leave page to apply for temporary leave.');
        }

        // Regular leave validation - support multiple leave types
        $leaveCategory = $request->input('leave_category', 'regular');

        $validationRules = [
            'employee_id' => ['nullable', 'exists:employees,id'],
            'leave_category' => ['nullable', 'in:regular,extension,early_return'],
            'parent_leave_id' => ['nullable', 'exists:leave_applications,id'],
            'leave_types' => ['required', 'array', 'min:1'],
            'leave_types.*.leave_type_id' => ['required', 'exists:leave_types,id'],
            'leave_types.*.days' => ['required', 'integer', 'min:1', 'max:365'],
            'reason' => ['required', 'string', 'max:1000'],
        ];

        // For early return, start_date is not required from form (it will be set from parent leave)
        if ($leaveCategory === 'early_return') {
            $validationRules['start_date'] = ['nullable', 'date'];
            $validationRules['end_date'] = ['required', 'date'];
        }
        else {
            // For regular/extension, start_date and end_date are required (unless temporary leave)
            $validationRules['start_date'] = ['required_without:temporary_leave_date', 'date'];
            $validationRules['end_date'] = ['required_without:temporary_leave_date', 'date'];
        }

        $data = $request->validate($validationRules);

        // Default to 'regular' if leave_category is not provided
        if (empty($data['leave_category'])) {
            $data['leave_category'] = 'regular';
        }

        // Validate extension/early return (parent_leave_id required only for these)
        if (in_array($data['leave_category'], ['extension', 'early_return'])) {
            if (!$data['parent_leave_id']) {
                return back()->with('error', 'Parent leave is required for extension or early return.')->withInput();
            }

            $parentLeave = LeaveApplication::find($data['parent_leave_id']);
            if (!$parentLeave || $parentLeave->employee_id !== $employee->id || $parentLeave->status !== 'approved') {
                return back()->with('error', 'Invalid parent leave for extension/early return.')->withInput();
            }

            // Check for approved extensions to get the latest end date
            $latestExtension = LeaveApplication::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->where('leave_category', 'extension')
                ->where('parent_leave_id', $parentLeave->id)
                ->orderBy('end_date', 'desc')
                ->first();

            // Use extended end date if extension exists, otherwise use parent leave end date
            $effectiveEndDate = $latestExtension ? $latestExtension->end_date : $parentLeave->end_date;

            // For extension: new end date must be after effective end date (including extensions)
            if ($data['leave_category'] === 'extension') {
                $effectiveEndDateCarbon = Carbon::parse($effectiveEndDate, 'Asia/Kolkata');
                $newEndDate = Carbon::parse($data['end_date'], 'Asia/Kolkata');
                if ($newEndDate->lte($effectiveEndDateCarbon)) {
                    return back()->with('error', 'Extension end date must be after the current leave end date (' . $effectiveEndDateCarbon->format('M d, Y') . ').')->withInput();
                }
                // Start date should be effective end date + 1
                $expectedStartDate = $effectiveEndDateCarbon->copy()->addDay();
                $providedStartDate = Carbon::parse($data['start_date'], 'Asia/Kolkata');
                // Compare only dates, not time
                if (!$providedStartDate->isSameDay($expectedStartDate)) {
                    return back()->with('error', 'Extension start date must be ' . $expectedStartDate->format('M d, Y') . ' (day after current leave ends).')->withInput();
                }
            }

            // For early return: new end date must be before effective end date (including extensions) and after today
            if ($data['leave_category'] === 'early_return') {
                $effectiveEndDateCarbon = Carbon::parse($effectiveEndDate, 'Asia/Kolkata');
                $parentStartDate = Carbon::parse($parentLeave->start_date, 'Asia/Kolkata')->startOfDay();
                $newEndDate = Carbon::parse($data['end_date'], 'Asia/Kolkata')->startOfDay();
                $today = Carbon::today('Asia/Kolkata')->startOfDay();

                // For early return, start date is always the parent leave's start date (not from form)
                // So we don't need to validate start_date from form input

                if ($newEndDate->gte($effectiveEndDateCarbon)) {
                    return back()->with('error', 'Early return end date must be before the current leave end date (' . $effectiveEndDateCarbon->format('M d, Y') . ').')->withInput();
                }
                if ($newEndDate->lt($today)) {
                    return back()->with('error', 'Early return end date cannot be in the past.')->withInput();
                }

                // Validate that new end date is after parent start date
                if ($newEndDate->lt($parentStartDate)) {
                    return back()->with('error', 'Early return end date cannot be before the current leave start date (' . $parentStartDate->format('M d, Y') . ').')->withInput();
                }

                // Validate that reduction is valid for early return
                $parentLeave->load('leaveTypes');
                // Calculate effective total days (including extensions)
                $effectiveTotalDays = $parentStartDate->diffInDays($effectiveEndDateCarbon) + 1;
                // For early return, start date is always parent leave's start date (not from form)
                $newTotalDays = $parentStartDate->diffInDays($newEndDate) + 1;
                $daysToReduce = $effectiveTotalDays - $newTotalDays;

                // Validate that new total days is less than effective total days
                if ($newTotalDays >= $effectiveTotalDays) {
                    return back()->with('error', 'Early return must reduce the leave period. New total days (' . $newTotalDays . ') must be less than current total days (' . $effectiveTotalDays . ').')->withInput();
                }

                // Validate that reduction amount (entered days) is reasonable
                $totalDistributedDays = array_sum(array_column($data['leave_types'], 'days'));
                if ($totalDistributedDays >= $effectiveTotalDays) {
                    return back()->with('error', 'Reduction days (' . $totalDistributedDays . ') must be less than current total days (' . $effectiveTotalDays . ').')->withInput();
                }

                // Validate that only parent leave's leave types are used (including extensions)
                // Get leave types from base leave
                $parentLeave->load('leaveTypes');
                $parentLeaveTypeIds = $parentLeave->leaveTypes->pluck('id')->toArray();

                // Get leave types from all approved extensions
                $approvedExtensions = LeaveApplication::where('employee_id', $employee->id)
                    ->where('status', 'approved')
                    ->where('leave_category', 'extension')
                    ->where('parent_leave_id', $parentLeave->id)
                    ->with('leaveTypes')
                    ->get();

                foreach ($approvedExtensions as $extension) {
                    $extensionLeaveTypeIds = $extension->leaveTypes->pluck('id')->toArray();
                    // Merge extension leave type IDs with parent leave type IDs
                    $parentLeaveTypeIds = array_unique(array_merge($parentLeaveTypeIds, $extensionLeaveTypeIds));
                }

                $requestLeaveTypeIds = array_column($data['leave_types'], 'leave_type_id');

                foreach ($requestLeaveTypeIds as $leaveTypeId) {
                    if (!in_array($leaveTypeId, $parentLeaveTypeIds)) {
                        return back()->with('error', 'You can only use leave types from your original leave for early return.')->withInput();
                    }
                }

                // Validate that days for each leave type don't exceed parent leave's days for that type (including extensions)
                // Build a map of leave type IDs to total days (base + extensions)
                $parentLeaveTypeDaysMap = [];

                // Add days from base leave
                foreach ($parentLeave->leaveTypes as $leaveType) {
                    $leaveTypeId = $leaveType->id;
                    $days = $leaveType->pivot->days ?? 0;
                    $parentLeaveTypeDaysMap[$leaveTypeId] = $days;
                }

                // Add days from extensions (sum if same leave type appears in multiple extensions)
                foreach ($approvedExtensions as $extension) {
                    foreach ($extension->leaveTypes as $leaveType) {
                        $leaveTypeId = $leaveType->id;
                        $days = $leaveType->pivot->days ?? 0;
                        if (isset($parentLeaveTypeDaysMap[$leaveTypeId])) {
                            $parentLeaveTypeDaysMap[$leaveTypeId] += $days;
                        }
                        else {
                            $parentLeaveTypeDaysMap[$leaveTypeId] = $days;
                        }
                    }
                }

                foreach ($data['leave_types'] as $leaveTypeData) {
                    $leaveTypeId = $leaveTypeData['leave_type_id'];
                    $requestedDays = $leaveTypeData['days'];

                    if (isset($parentLeaveTypeDaysMap[$leaveTypeId])) {
                        $parentDaysForType = $parentLeaveTypeDaysMap[$leaveTypeId];
                        if ($requestedDays > $parentDaysForType) {
                            $leaveType = LeaveType::find($leaveTypeId);
                            $leaveTypeName = $leaveType ? $leaveType->full_name : 'Leave Type';
                            return back()->with('error', 'Days for ' . $leaveTypeName . ' cannot exceed ' . $parentDaysForType . ' days (from original leave including extensions).')->withInput();
                        }
                    }
                }
            }
        }
        else {
            // For regular leave, validate start date is after today
            $startDate = Carbon::parse($data['start_date'], 'Asia/Kolkata');
            $today = Carbon::today('Asia/Kolkata');
            if (!$isAdminOrHR && $startDate->lt($today)) {
                return back()->with('error', 'Start date cannot be in the past.')->withInput();
            }
        }

        // Reindex leave_types array to ensure numeric keys starting from 0
        $data['leave_types'] = array_values($data['leave_types']);

        // Calculate total distributed days
        $totalDistributedDays = array_sum(array_column($data['leave_types'], 'days'));

        // Calculate start date and end date based on leave category
        if ($data['leave_category'] === 'early_return') {
            // For early return: start date is parent leave's start date, end date calculated from effective end date backwards
            // Get parent leave and its effective end date (including extensions)
            $parentLeave = LeaveApplication::find($data['parent_leave_id']);
            $latestExtension = LeaveApplication::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->where('leave_category', 'extension')
                ->where('parent_leave_id', $parentLeave->id)
                ->orderBy('end_date', 'desc')
                ->first();

            $effectiveEndDate = $latestExtension ? $latestExtension->end_date : $parentLeave->end_date;
            $effectiveEndDateCarbon = Carbon::parse($effectiveEndDate, 'Asia/Kolkata')->startOfDay();

            // Start date is parent leave's start date (not from form input)
            $startDate = Carbon::parse($parentLeave->start_date, 'Asia/Kolkata')->startOfDay();

            // Calculate effective total days
            $parentStartDate = Carbon::parse($parentLeave->start_date, 'Asia/Kolkata')->startOfDay();
            $effectiveTotalDays = $parentStartDate->diffInDays($effectiveEndDateCarbon) + 1;

            // For early return: user enters days to REDUCE from the end date
            // The entered days represent how many days EARLY they want to return
            // Example: If end date is Feb 8 and user enters 3 days, new end date = Feb 8 - 3 = Feb 5
            $daysToReduce = $totalDistributedDays; // Entered days = reduction amount

            // New end date = effective end date - days to reduce
            $endDate = $effectiveEndDateCarbon->copy()->subDays($daysToReduce)->startOfDay();

            // Validate that the reduction is valid (new total days must be less than effective total days)
            $newTotalDays = $startDate->diffInDays($endDate) + 1;
            if ($newTotalDays >= $effectiveTotalDays) {
                return back()->with('error', 'Early return days must reduce the leave period. New total days (' . $newTotalDays . ') must be less than current total days (' . $effectiveTotalDays . ').')->withInput();
            }

            // For early return, total_days should be calculated from start_date to end_date
            $totalDays = $newTotalDays;
        }
        else {
            // For regular/extension: use start date from form
            $startDate = Carbon::parse($data['start_date'], 'Asia/Kolkata')->startOfDay();
            // Calculate end date from start date + total days
            $endDate = $startDate->copy()->addDays($totalDistributedDays - 1)->startOfDay();

            // Total days equals distributed days
            $totalDays = $totalDistributedDays;
        }

        // Validate end date if provided (should match calculated)
        if ($request->has('end_date') && $request->end_date) {
            $providedEndDate = Carbon::parse($data['end_date'], 'Asia/Kolkata')->startOfDay();
            if (!$providedEndDate->isSameDay($endDate)) {
                return back()->with('error', "End date mismatch. Calculated end date: {$endDate->format('Y-m-d')}")
                    ->withInput();
            }
        }

        // Check leave balance for each leave type (skip for early return as it's about reducing days from approved leave)
        $leaveTypeErrors = [];

        // Skip balance check for early return
        if ($data['leave_category'] !== 'early_return') {
            foreach ($data['leave_types'] as $index => $leaveTypeData) {
                $leaveType = LeaveType::find($leaveTypeData['leave_type_id']);
                if (!$leaveType) {
                    $leaveTypeErrors[] = "Invalid leave type selected at row " . ($index + 1);
                    continue;
                }

                // Check if leave type is assigned to employee
                $leaveAssignment = LeaveAssignment::where('employee_id', $employee->id)
                    ->where('leave_type_id', $leaveTypeData['leave_type_id'])
                    ->first();

                if (!$leaveAssignment) {
                    $leaveTypeErrors[] = "{$leaveType->full_name} is not assigned to this employee.";
                    continue;
                }

                // Calculate used days for this leave type (exclude current leave if updating)
                // For early return: calculate net used days = (parent leave days - early return days) + other leaves
                // Step 1: Get all approved leaves excluding parent leave/extensions AND early returns (if early return exists)
                $usedDaysExcludingParent = DB::table('leave_application_leave_types')
                    ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
                    ->leftJoin('leave_applications as base_leave', function ($join) {
                    $join->on(function ($q) {
                            $q->whereColumn('base_leave.id', 'leave_applications.id')
                                ->where(function ($q2) {
                            $q2->where('base_leave.leave_category', '=', 'regular')
                                ->orWhereNull('base_leave.leave_category');
                        }
                        );
                    }
                    )->orOn(function ($q) {
                            $q->whereColumn('base_leave.id', 'leave_applications.parent_leave_id')
                                ->where('leave_applications.leave_category', '=', 'extension');
                        }
                        );
                    })
                    ->leftJoin('leave_applications as early_returns', function ($join) {
                    $join->on('early_returns.parent_leave_id', '=', 'base_leave.id')
                        ->where('early_returns.leave_category', '=', 'early_return')
                        ->where('early_returns.status', '=', 'approved');
                })
                    ->leftJoin('leave_application_leave_types as early_return_types', function ($join) use ($leaveTypeData) {
                    $join->on('early_return_types.leave_application_id', '=', 'early_returns.id')
                        ->where('early_return_types.leave_type_id', '=', $leaveTypeData['leave_type_id']);
                })
                    ->where('leave_applications.employee_id', $employee->id)
                    ->where('leave_applications.status', 'approved')
                    ->where('leave_application_leave_types.leave_type_id', $leaveTypeData['leave_type_id'])
                    ->where(function ($query) {
                    // Include leave if: 
                    // - (not a base leave/extension) OR (no early return) OR (early return exists but doesn't have this leave type)
                    // AND
                    // - (not an early return leave)
                    // Exclude leave if: (base leave/extension AND early return exists AND has this leave type) OR (this is an early return)
                    $query->where(function ($q) {
                            $q->whereNull('base_leave.id')
                                ->orWhereNull('early_returns.id')
                                ->orWhereNull('early_return_types.leave_application_id');
                        }
                        )
                            ->where(function ($q) {
                        $q->where('leave_applications.leave_category', '!=', 'early_return')
                            ->orWhereNull('leave_applications.leave_category');
                    }
                    );
                });

                if ($isUpdate && $existingLeave) {
                    $usedDaysExcludingParent->where('leave_applications.id', '!=', $existingLeave->id);
                }

                $usedDaysExcludingParentSum = $usedDaysExcludingParent->sum('leave_application_leave_types.days');

                // Step 2: Get parent leave days (base + extensions) for this leave type
                $parentLeaveDays = DB::table('leave_application_leave_types')
                    ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
                    ->leftJoin('leave_applications as base_leave', function ($join) {
                    $join->on(function ($q) {
                            $q->whereColumn('base_leave.id', 'leave_applications.id')
                                ->where(function ($q2) {
                            $q2->where('base_leave.leave_category', '=', 'regular')
                                ->orWhereNull('base_leave.leave_category');
                        }
                        );
                    }
                    )->orOn(function ($q) {
                            $q->whereColumn('base_leave.id', 'leave_applications.parent_leave_id')
                                ->where('leave_applications.leave_category', '=', 'extension');
                        }
                        );
                    })
                    ->leftJoin('leave_applications as early_returns', function ($join) {
                    $join->on('early_returns.parent_leave_id', '=', 'base_leave.id')
                        ->where('early_returns.leave_category', '=', 'early_return')
                        ->where('early_returns.status', '=', 'approved');
                })
                    ->leftJoin('leave_application_leave_types as early_return_types', function ($join) use ($leaveTypeData) {
                    $join->on('early_return_types.leave_application_id', '=', 'early_returns.id')
                        ->where('early_return_types.leave_type_id', '=', $leaveTypeData['leave_type_id']);
                })
                    ->where('leave_applications.employee_id', $employee->id)
                    ->where('leave_applications.status', 'approved')
                    ->where('leave_application_leave_types.leave_type_id', $leaveTypeData['leave_type_id'])
                    ->whereNotNull('base_leave.id')
                    ->whereNotNull('early_returns.id')
                    ->whereNotNull('early_return_types.leave_application_id');

                if ($isUpdate && $existingLeave) {
                    $parentLeaveDays->where('leave_applications.id', '!=', $existingLeave->id);
                }

                $parentLeaveDaysSum = $parentLeaveDays->sum('leave_application_leave_types.days');

                // Step 3: Get early return days (reduction amount)
                $earlyReturnDaysQuery = DB::table('leave_application_leave_types')
                    ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
                    ->where('leave_applications.employee_id', $employee->id)
                    ->where('leave_applications.status', 'approved')
                    ->where('leave_applications.leave_category', '=', 'early_return')
                    ->where('leave_application_leave_types.leave_type_id', $leaveTypeData['leave_type_id']);

                if ($isUpdate && $existingLeave) {
                    $earlyReturnDaysQuery->where('leave_applications.id', '!=', $existingLeave->id);
                }

                $earlyReturnDaysSum = $earlyReturnDaysQuery->sum('leave_application_leave_types.days');

                // Step 4: Calculate net used days
                if ($parentLeaveDaysSum > 0 && $earlyReturnDaysSum > 0) {
                    $usedDays = $usedDaysExcludingParentSum + ($parentLeaveDaysSum - $earlyReturnDaysSum);
                }
                else {
                    $usedDays = $usedDaysExcludingParentSum + $parentLeaveDaysSum;
                }

                // Get pending days (exclude current leave if updating)
                $pendingDaysQuery = DB::table('leave_application_leave_types')
                    ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
                    ->where('leave_applications.employee_id', $employee->id)
                    ->where('leave_applications.status', 'pending')
                    ->where('leave_application_leave_types.leave_type_id', $leaveTypeData['leave_type_id']);

                if ($isUpdate && $existingLeave) {
                    $pendingDaysQuery->where('leave_applications.id', '!=', $existingLeave->id);
                }

                $pendingDays = $pendingDaysQuery->sum('leave_application_leave_types.days');

                $availableDays = max(0, $leaveAssignment->days - $usedDays - $pendingDays);

                if ($leaveTypeData['days'] > $availableDays) {
                    $leaveTypeErrors[] = "{$leaveType->full_name}: Requested {$leaveTypeData['days']} days, but only {$availableDays} days available.";
                }
            }
        }

        if (!empty($leaveTypeErrors)) {
            return back()->with('error', implode(' ', $leaveTypeErrors))
                ->withInput();
        }

        // Check for overlapping approved leaves (consider effective end dates including early returns)
        $approvedLeaves = LeaveApplication::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->where(function ($query) {
            $query->where('leave_category', 'regular')
                ->orWhereNull('leave_category'); // Include old leaves without category
        })
            ->get();

        // Check each approved leave's effective end date (considering extensions and early returns)
        $hasOverlap = false;
        foreach ($approvedLeaves as $approvedLeave) {
            // Skip if this is an extension/early return and we're checking the same parent
            if (in_array($data['leave_category'], ['extension', 'early_return']) &&
            isset($data['parent_leave_id']) &&
            $approvedLeave->id == $data['parent_leave_id']) {
                continue;
            }

            // Skip current leave if updating
            if ($isUpdate && $existingLeave && $approvedLeave->id == $existingLeave->id) {
                continue;
            }

            // Calculate effective end date for this approved leave
            // Check for latest extension
            $latestExtension = LeaveApplication::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->where('leave_category', 'extension')
                ->where('parent_leave_id', $approvedLeave->id)
                ->orderBy('end_date', 'desc')
                ->first();

            $effectiveEndDate = $latestExtension ? $latestExtension->end_date : $approvedLeave->end_date;

            // Check for latest early return (which reduces the effective end date)
            $latestEarlyReturn = LeaveApplication::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->where('leave_category', 'early_return')
                ->where('parent_leave_id', $approvedLeave->id)
                ->orderBy('end_date', 'desc')
                ->first();

            // If early return exists, use its end_date as the effective end date
            if ($latestEarlyReturn) {
                $effectiveEndDate = $latestEarlyReturn->end_date;
            }

            // Check for overlap using effective end date
            $leaveStartDate = Carbon::parse($approvedLeave->start_date, 'Asia/Kolkata')->startOfDay();
            $leaveEndDate = Carbon::parse($effectiveEndDate, 'Asia/Kolkata')->startOfDay();
            $newStartDate = Carbon::parse($startDate, 'Asia/Kolkata')->startOfDay();
            $newEndDate = Carbon::parse($endDate, 'Asia/Kolkata')->startOfDay();

            // Check if dates overlap
            if (($newStartDate->lte($leaveEndDate) && $newEndDate->gte($leaveStartDate))) {
                $hasOverlap = true;
                break;
            }
        }

        // Only check overlap for regular leaves, not extensions/early returns
        if ($hasOverlap && !in_array($data['leave_category'], ['extension', 'early_return'])) {
            return back()->with('error', 'You already have an approved leave for this period.')
                ->withInput();
        }

        // Check for overlapping pending leaves (exclude current leave if updating)
        $pendingOverlapQuery = LeaveApplication::where('employee_id', $employee->id)
            ->where('status', 'pending')
            ->where(function ($query) use ($startDate, $endDate) {
            $query->whereBetween('start_date', [$startDate, $endDate])
                ->orWhereBetween('end_date', [$startDate, $endDate])
                ->orWhere(function ($q) use ($startDate, $endDate) {
                $q->where('start_date', '<=', $startDate)
                    ->where('end_date', '>=', $endDate);
            }
            );
        });

        if ($isUpdate && $existingLeave) {
            $pendingOverlapQuery->where('id', '!=', $existingLeave->id);
        }

        $pendingOverlap = $pendingOverlapQuery->first();

        if ($pendingOverlap) {
            return back()->with('error', 'You already have a pending leave application for this period.')
                ->withInput();
        }

        // Validate leave_types array is not empty
        if (empty($data['leave_types']) || !is_array($data['leave_types']) || !isset($data['leave_types'][0])) {
            return back()->with('error', 'Please select at least one leave type.')
                ->withInput();
        }

        // Get primary leave type (first one) for backward compatibility
        $primaryLeaveType = LeaveType::find($data['leave_types'][0]['leave_type_id']);

        if (!$primaryLeaveType) {
            return back()->with('error', 'Invalid primary leave type selected.')
                ->withInput();
        }

        DB::beginTransaction();
        try {
            if ($isUpdate && $existingLeave) {
                // Update existing leave application
                $existingLeave->update([
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'leave_type' => $primaryLeaveType->short_name,
                    'reason' => $data['reason'],
                    'status' => 'pending',
                    'leave_category' => $data['leave_category'] ?? 'regular',
                    'parent_leave_id' => $data['parent_leave_id'] ?? null,
                    'total_days' => $totalDays,
                    'recommendation_status' => 'pending',
                    'location_head_forwarding_status' => 'pending',
                    'hr_approval_status' => 'pending',
                    'rejection_reason' => null,
                    'is_editable' => false,
                    'recommendation_by' => null,
                    'recommendation_at' => null,
                    'location_head_forwarded_by' => null,
                    'location_head_forwarded_at' => null,
                    'hr_approved_by' => null,
                    'hr_approved_at' => null,
                ]);

                // Delete old leave type associations
                DB::table('leave_application_leave_types')
                    ->where('leave_application_id', $existingLeave->id)
                    ->delete();

                // Create new leave type associations
                foreach ($data['leave_types'] as $leaveTypeData) {
                    DB::table('leave_application_leave_types')->insert([
                        'leave_application_id' => $existingLeave->id,
                        'leave_type_id' => $leaveTypeData['leave_type_id'],
                        'days' => $leaveTypeData['days'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $leaveApplication = $existingLeave;
                $message = 'Leave application updated and resubmitted successfully.';
            }
            else {
                // Create new leave application
                $leaveApplication = LeaveApplication::create([
                    'employee_id' => $employee->id,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'leave_type' => $primaryLeaveType->short_name, // Store primary leave type for backward compatibility
                    'reason' => $data['reason'],
                    'status' => 'pending',
                    'leave_category' => $data['leave_category'] ?? 'regular',
                    'parent_leave_id' => $data['parent_leave_id'] ?? null,
                    'total_days' => $totalDays,
                ]);

                // Create leave type associations
                foreach ($data['leave_types'] as $leaveTypeData) {
                    DB::table('leave_application_leave_types')->insert([
                        'leave_application_id' => $leaveApplication->id,
                        'leave_type_id' => $leaveTypeData['leave_type_id'],
                        'days' => $leaveTypeData['days'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $leaveTypesCount = count($data['leave_types']);
                $message = $leaveTypesCount === 1
                    ? 'Leave application submitted successfully. It will be reviewed by HR.'
                    : "Leave application with {$leaveTypesCount} leave types submitted successfully. It will be reviewed by HR.";
            }

            DB::commit();

            return redirect()->route('hr.leave.apply')
                ->with('success', $message);
        }
        catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error saving leave application: ' . $e->getMessage());
            return back()->with('error', 'Error saving leave application. Please try again.')
                ->withInput();
        }
    }

    public function storeTemporaryLeave(Request $request)
    {
        $user = Auth::user();
        $isAdminOrHR = $user->isAdmin() || $user->hasPermission('hr');

        // Get employee - either from request (for admin/HR) or current user
        $employeeId = $request->get('employee_id');
        if ($employeeId && $isAdminOrHR) {
            $employee = Employee::find($employeeId);
        }
        else {
            $employee = Employee::where('user_id', Auth::id())->first();
        }

        if (!$employee) {
            return back()->with('error', 'Employee record not found.')->withInput();
        }

        try {
            $data = $request->validate([
                'temporary_leave_date' => ['required', 'date'],
                'temporary_leave_type' => ['required', 'string'],
                'reason' => ['required', 'string', 'max:1000'],
            ], [
                'temporary_leave_date.required' => 'Please select a leave date.',
                'temporary_leave_date.date' => 'Please select a valid date.',
                'temporary_leave_type.required' => 'Please select a leave type.',
                'reason.required' => 'Please provide a reason for leave.',
                'reason.max' => 'Reason cannot exceed 1000 characters.',
            ]);
        }
        catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->validator)->withInput();
        }

        $leaveDate = Carbon::parse($data['temporary_leave_date'], 'Asia/Kolkata')->startOfDay();
        $today = Carbon::today('Asia/Kolkata');
        $now = Carbon::now('Asia/Kolkata');

        // Validate date restrictions
        if (!$isAdminOrHR && $leaveDate->lt($today)) {
            return back()->with('error', 'Cannot apply leave for past dates.')
                ->withInput();
        }

        // Check if leave is for today and it's after 7 AM
        if (!$isAdminOrHR && $leaveDate->eq($today)) {
            if ($now->hour >= 7) {
                return back()->with('error', 'Leave for today can only be added before 7:00 AM.')
                    ->withInput();
            }
        }

        // Check if leave is for tomorrow and it's before 7 AM today
        $tomorrow = $today->copy()->addDay();
        if (!$isAdminOrHR && $leaveDate->eq($tomorrow)) {
            if ($now->hour < 7) {
                return back()->with('error', 'You can apply for tomorrow\'s leave only after 7:00 AM today.')
                    ->withInput();
            }
        }

        // Check if leave is more than 1 day away and validate 24-hour window
        if (!$isAdminOrHR && $leaveDate->gt($tomorrow)) {
            $deadline = $leaveDate->copy()->subDay()->setTime(7, 0, 0);
            if ($now->gt($deadline)) {
                return back()->with('error', 'Leave for this date can only be added before ' . $deadline->format('M d, Y h:i A') . '.')
                    ->withInput();
            }
        }

        // Check for existing emergency leave
        $existingEmergencyLeave = EmployeeEmergencyLeave::where('employee_id', $employee->id)
            ->where('leave_date', $leaveDate->format('Y-m-d'))
            ->first();

        if ($existingEmergencyLeave) {
            return back()->with('error', 'You have already applied for emergency leave on this date.')
                ->withInput();
        }

        // Check for existing attendance
        $existingAttendance = EmployeeDailyAttendance::where('employee_id', $employee->id)
            ->where('date', $leaveDate->format('Y-m-d'))
            ->whereNotNull('start_time')
            ->first();

        if ($existingAttendance) {
            return back()->with('error', 'You have already marked attendance for this date.')
                ->withInput();
        }

        // Check for existing approved regular leave
        $existingLeaveApplication = LeaveApplication::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->where(function ($query) use ($leaveDate) {
            $query->where('start_date', '<=', $leaveDate)
                ->where('end_date', '>=', $leaveDate);
        })
            ->first();

        if ($existingLeaveApplication) {
            return back()->with('error', 'Cannot apply emergency leave. Regular leave has already been approved for this date.')
                ->withInput();
        }

        // Create emergency leave record
        try {
            $emergencyLeave = EmployeeEmergencyLeave::create([
                'employee_id' => $employee->id,
                'leave_date' => $leaveDate,
                'leave_type' => $data['temporary_leave_type'],
                'remarks' => $data['reason'],
                'status' => 'pending',
            ]);

            \Log::info('Emergency leave created from apply page', [
                'employee_id' => $employee->id,
                'leave_date' => $leaveDate->format('Y-m-d'),
                'leave_id' => $emergencyLeave->id
            ]);

            return redirect()->route('hr.leave.temporary')
                ->with('success', 'Temporary leave submitted successfully. It will be reviewed by HR.');
        }
        catch (\Exception $e) {
            \Log::error('Failed to create emergency leave from temporary page', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'employee_id' => $employee->id ?? null,
                'leave_date' => isset($leaveDate) ? $leaveDate->format('Y-m-d') : null,
                'request_data' => $request->all()
            ]);

            if (str_contains($e->getMessage(), "doesn't exist") ||
            str_contains($e->getMessage(), 'Base table or view not found')) {
                return back()->with('error', 'Database table not found. Please run the migration: php artisan migrate or execute CREATE_EMERGENCY_LEAVES_TABLE.sql')
                    ->withInput();
            }

            return back()->with('error', 'Failed to submit temporary leave: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function approveLeave(Request $request, LeaveApplication $leaveApplication)
    {
        $this->ensureHrAccess();

        if ($leaveApplication->status !== 'pending') {
            return back()->with('error', 'This leave application has already been processed.');
        }

        DB::transaction(function () use ($leaveApplication, $request) {
            // Update leave application status
            $leaveApplication->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => Carbon::now('Asia/Kolkata'),
            ]);

            // Create daily attendance records for each day in the leave period
            $currentDate = $leaveApplication->start_date->copy();
            while ($currentDate->lte($leaveApplication->end_date)) {
                EmployeeDailyAttendance::updateOrCreate(
                [
                    'employee_id' => $leaveApplication->employee_id,
                    'date' => $currentDate,
                ],
                [
                    'is_leave' => true,
                    'leave_type' => $leaveApplication->leave_type,
                    'remarks' => $leaveApplication->reason,
                    'status' => 'approved',
                    'approved_by' => Auth::id(),
                    'approved_at' => Carbon::now('Asia/Kolkata'),
                ]
                );
                $currentDate->addDay();
            }
        });

        return back()->with('success', 'Leave application approved successfully.');
    }

    public function rejectLeave(Request $request, LeaveApplication $leaveApplication)
    {
        $this->ensureHrAccess();

        if ($leaveApplication->status !== 'pending') {
            return back()->with('error', 'This leave application has already been processed.');
        }

        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $leaveApplication->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => Carbon::now('Asia/Kolkata'),
            'rejection_reason' => $data['rejection_reason'],
        ]);

        return back()->with('success', 'Leave application rejected.');
    }

    public function leaveChain(Request $request)
    {
        // Check for manage_leave_chain permission or hr permission (backward compatibility)
        $user = Auth::user();
        if (!$user || (!$user->hasPermission('manage_leave_chain') && !$user->hasPermission('hr'))) {
            abort(403, 'You do not have permission to manage leave chain.');
        }

        $locations = Location::orderBy('name')->get();
        $selectedLocation = $request->get('location_id');

        $employees = collect();
        $leaveApplicationsByEmployee = collect();

        // Get current user info
        $currentUser = Auth::user();
        $currentEmployee = $currentUser->employee ?? null;
        $currentUserId = $currentUser->id;

        // Check if current user is location head for any location
        $isLocationHeadForAnyLocation = DB::table('location_heads')
            ->where('user_id', $currentUserId)
            ->exists();

        // Check if current user is location head for selected location
        $isLocationHeadForLocation = false;
        if ($selectedLocation) {
            $locationHead = DB::table('location_heads')
                ->where('location_id', $selectedLocation)
                ->where('user_id', $currentUserId)
                ->first();
            $isLocationHeadForLocation = $locationHead !== null;
        }

        // Check if current user is HR (has HR permission)
        $isHR = $currentUser->hasPermission('hr') ?? false;

        // Check if current user is a manager for any employee
        $isManager = ManagerAssignment::where('manager_id', $currentUserId)
            ->whereNull('unassigned_at')
            ->exists();

        // Allow access only if user is manager, location head, or HR
        if (!$isManager && !$isLocationHeadForAnyLocation && !$isHR) {
            abort(403, 'You do not have permission to access this page.');
        }

        if ($selectedLocation) {
            // Get all pending leave applications with statuses
            $pendingLeaves = LeaveApplication::where('status', 'pending')
                ->with(['employee', 'recommendationBy', 'locationHeadForwardedBy', 'hrApprovedBy'])
                ->orderByDesc('created_at')
                ->get();

            // Get user_ids from employees with pending leaves
            $employeeIds = $pendingLeaves->pluck('employee_id')->unique();
            $userIds = Employee::whereIn('id', $employeeIds)
                ->pluck('user_id')
                ->filter();

            // Get assignments for those users in the selected location
            $assignments = Assignment::whereIn('employee_id', $userIds)
                ->where('location_id', $selectedLocation)
                ->whereNull('unassigned_at')
                ->with(['employee.employee'])
                ->get()
                ->unique('employee_id')
                ->values();

            // Get manager assignments for these employees
            $employeeUserIds = $assignments->pluck('employee_id')->unique();
            $managerAssignments = ManagerAssignment::whereIn('employee_id', $employeeUserIds)
                ->whereNull('unassigned_at')
                ->with(['manager.employee'])
                ->get()
                ->groupBy('employee_id');

            // Attach manager info and check if current user is manager or location head for each assignment
            $assignments->each(function ($assignment) use ($managerAssignments, $currentUserId, $selectedLocation) {
                $managers = $managerAssignments->get($assignment->employee_id, collect());
                $assignment->managers = $managers->map(function ($ma) {
                        $managerUser = $ma->manager;
                        $managerEmployee = $managerUser ? $managerUser->employee : null;
                        return [
                        'id' => $ma->manager_id,
                        'name' => $managerEmployee ? $managerEmployee->name : ($managerUser ? $managerUser->name : 'N/A')
                        ];
                    }
                    )->unique('id')->values();

                    // Check if current user is manager for this employee
                    $assignment->isCurrentUserManager = $managers->pluck('manager_id')->contains($currentUserId);

                    // Check if current user is location head for this employee's location
                    if ($selectedLocation) {
                        $locationHead = DB::table('location_heads')
                            ->where('location_id', $selectedLocation)
                            ->where('user_id', $currentUserId)
                            ->first();
                        $assignment->isCurrentUserLocationHead = $locationHead !== null;
                    }
                    else {
                        $assignment->isCurrentUserLocationHead = false;
                    }
                });

            $employees = $assignments;

            // Filter leave applications to only those from employees in the selected location
            $validEmployeeIds = $assignments->map(function ($assignment) {
                return $assignment->employee && $assignment->employee->employee
                ? $assignment->employee->employee->id
                : null;
            })->filter()->unique();

            $validLeaves = $pendingLeaves->filter(function ($leave) use ($validEmployeeIds) {
                return $validEmployeeIds->contains($leave->employee_id);
            });

            // Group leave applications by employee_id
            $leaveApplicationsByEmployee = $validLeaves->groupBy('employee_id');

            // Get location head name for the selected location
            $locationHeadInfo = DB::table('location_heads')
                ->join('employees', 'location_heads.employee_id', '=', 'employees.id')
                ->where('location_heads.location_id', $selectedLocation)
                ->select('employees.name as location_head_name', 'employees.employee_id as location_head_employee_id')
                ->first();

            // Get HR role and find HR employees from assignments
            $hrRole = Role::where('name', 'HR')->orWhere('name', 'hr')->first();
            $hrEmployees = collect();

            if ($hrRole && $hrRole->group_manager_id) {
                // Get all assignments with group_id matching HR role's group_manager_id
                $hrAssignments = Assignment::where('group_id', $hrRole->group_manager_id)
                    ->whereNull('unassigned_at')
                    ->with(['employee.employee'])
                    ->get();

                // Extract employee names
                $hrEmployees = $hrAssignments->map(function ($assignment) {
                    $user = $assignment->employee;
                    $employee = $user ? $user->employee : null;
                    return [
                    'name' => $employee ? $employee->name : ($user ? $user->name : 'N/A'),
                    'employee_id' => $employee ? $employee->employee_id : null
                    ];
                })->filter(function ($hr) {
                    return $hr['name'] !== 'N/A';
                })->unique('name')->values();
            }
        }
        else {
            $locationHeadInfo = null;
            $hrEmployees = collect();
        }

        $leaveTypes = [
            'medical' => 'Medical Leave',
            'casual' => 'Casual Leave',
            'sick' => 'Sick Leave',
            'personal' => 'Personal Leave',
            'emergency' => 'Emergency Leave',
            'other' => 'Other',
        ];

        return view('hr.leave.leave_chain', compact('locations', 'selectedLocation', 'employees', 'leaveApplicationsByEmployee', 'leaveTypes', 'isLocationHeadForLocation', 'isHR', 'isManager', 'currentUserId', 'locationHeadInfo', 'hrEmployees'));
    }

    /**
     * Handle recommendation (Manager approval)
     */
    public function recommendLeave(Request $request, LeaveApplication $leaveApplication)
    {
        $currentUser = Auth::user();
        $currentUserId = $currentUser->id;
        $isAdmin = $currentUser->isAdmin();
        $isHR = $currentUser->hasPermission('hr');

        // Check if current user is manager of the employee, or Admin/HR
        $employee = $leaveApplication->employee;
        if (!$employee || !$employee->user_id) {
            return back()->with('error', 'Employee not found.');
        }

        $employeeUserId = $employee->user_id;
        $isManager = ManagerAssignment::where('employee_id', $employeeUserId)
            ->where('manager_id', $currentUserId)
            ->whereNull('unassigned_at')
            ->exists();

        // Allow if user is Admin, HR, or Manager
        if (!$isManager && !$isAdmin && !$isHR) {
            return back()->with('error', 'You are not authorized to recommend this leave. Only the employee\'s manager, Admin, or HR can recommend.');
        }

        $request->validate([
            'recommendation_status' => 'required|in:approved,rejected',
            'rejection_reason' => 'required_if:recommendation_status,rejected|string|max:500',
            'rejection_type' => 'required_if:recommendation_status,rejected|in:editable,not_editable',
        ]);

        $updateData = [
            'recommendation_status' => $request->recommendation_status,
            'recommendation_by' => $currentUserId,
            'recommendation_at' => Carbon::now('Asia/Kolkata'),
        ];

        // If rejected, add rejection reason and editable status
        if ($request->recommendation_status === 'rejected') {
            $isEditable = $request->rejection_type === 'editable';
            $updateData['rejection_reason'] = $request->rejection_reason;
            $updateData['is_editable'] = $isEditable;
            // Also update main status if manager rejects
            $updateData['status'] = 'rejected';
        }

        $leaveApplication->update($updateData);

        return back()->with('success', 'Recommendation submitted successfully.');
    }

    /**
     * Handle location head forwarding
     */
    public function forwardLeave(Request $request, LeaveApplication $leaveApplication)
    {
        $currentUser = Auth::user();
        $currentUserId = $currentUser->id;
        $isAdmin = $currentUser->isAdmin();
        $isHR = $currentUser->hasPermission('hr');

        // Get employee's location
        $employee = $leaveApplication->employee;
        if (!$employee) {
            return back()->with('error', 'Employee not found.');
        }

        // Get employee's assignment to find location
        $assignment = Assignment::where('employee_id', $employee->user_id)
            ->whereNull('unassigned_at')
            ->first();

        if (!$assignment || !$assignment->location_id) {
            return back()->with('error', 'Employee location not found.');
        }

        // Check if current user is location head for this location, or Admin/HR
        $locationHead = DB::table('location_heads')
            ->where('location_id', $assignment->location_id)
            ->where('user_id', $currentUserId)
            ->first();

        // Allow if user is Admin, HR, or Location Head
        if (!$locationHead && !$isAdmin && !$isHR) {
            return back()->with('error', 'You are not authorized to forward this leave. Only the location head, Admin, or HR can forward.');
        }

        // Check if recommendation is approved
        if ($leaveApplication->recommendation_status !== 'approved') {
            return back()->with('error', 'Leave must be recommended by manager before forwarding.');
        }

        $request->validate([
            'location_head_forwarding_status' => 'required|in:forwarded,not_forwarded',
            'rejection_reason' => 'required_if:location_head_forwarding_status,not_forwarded|string|max:500',
            'rejection_type' => 'required_if:location_head_forwarding_status,not_forwarded|in:editable,not_editable',
        ]);

        $updateData = [
            'location_head_forwarding_status' => $request->location_head_forwarding_status,
            'location_head_forwarded_by' => $currentUserId,
            'location_head_forwarded_at' => Carbon::now('Asia/Kolkata'),
        ];

        // If not forwarded, add rejection reason and editable status
        if ($request->location_head_forwarding_status === 'not_forwarded') {
            $isEditable = $request->rejection_type === 'editable';
            $updateData['rejection_reason'] = $request->rejection_reason;
            $updateData['is_editable'] = $isEditable;
            // Also reject the recommendation if it was approved
            if ($leaveApplication->recommendation_status === 'approved') {
                $updateData['recommendation_status'] = 'rejected';
                $updateData['rejection_reason'] = $request->rejection_reason;
            }
            // Also update main status if not forwarded
            $updateData['status'] = 'rejected';
        }

        $leaveApplication->update($updateData);

        return back()->with('success', 'Leave forwarding status updated successfully.');
    }

    /**
     * Handle HR approval
     */
    public function hrApproveLeave(Request $request, LeaveApplication $leaveApplication)
    {
        $this->ensureHrAccess();

        // Check if location head has forwarded
        if ($leaveApplication->location_head_forwarding_status !== 'forwarded') {
            return back()->with('error', 'Leave must be forwarded by location head before HR approval.');
        }

        $request->validate([
            'hr_approval_status' => 'required|in:approved,rejected',
            'rejection_reason' => 'required_if:hr_approval_status,rejected|string|max:500',
            'rejection_type' => 'required_if:hr_approval_status,rejected|in:editable,not_editable',
        ]);

        DB::transaction(function () use ($leaveApplication, $request) {
            $leaveApplication->update([
                'hr_approval_status' => $request->hr_approval_status,
                'hr_approved_by' => Auth::id(),
                'hr_approved_at' => Carbon::now('Asia/Kolkata'),
            ]);

            // If HR approves, update main status and create daily attendance records
            if ($request->hr_approval_status === 'approved') {
                $leaveApplication->update([
                    'status' => 'approved',
                    'approved_by' => Auth::id(),
                    'approved_at' => Carbon::now('Asia/Kolkata'),
                ]);

                // Create daily attendance records for each day in the leave period
                $currentDate = $leaveApplication->start_date->copy();
                while ($currentDate->lte($leaveApplication->end_date)) {
                    EmployeeDailyAttendance::updateOrCreate(
                    [
                        'employee_id' => $leaveApplication->employee_id,
                        'date' => $currentDate,
                    ],
                    [
                        'is_leave' => true,
                        'leave_type' => $leaveApplication->leave_type,
                        'remarks' => $leaveApplication->reason,
                        'status' => 'approved',
                        'approved_by' => Auth::id(),
                        'approved_at' => Carbon::now('Asia/Kolkata'),
                    ]
                    );
                    $currentDate->addDay();
                }
            }
            else {
                // If HR rejects, also reject recommendation and forwarding if they were approved
                $isEditable = $request->rejection_type === 'editable';
                $rejectionUpdate = [
                    'status' => 'rejected',
                    'rejection_reason' => $request->rejection_reason,
                    'is_editable' => $isEditable,
                ];

                // Reject recommendation if it was approved
                if ($leaveApplication->recommendation_status === 'approved') {
                    $rejectionUpdate['recommendation_status'] = 'rejected';
                }

                // Reject forwarding if it was forwarded
                if ($leaveApplication->location_head_forwarding_status === 'forwarded') {
                    $rejectionUpdate['location_head_forwarding_status'] = 'not_forwarded';
                }

                $leaveApplication->update($rejectionUpdate);
            }
        });

        return back()->with('success', 'HR approval processed successfully.');
    }

    /**
     * Get leave details for extension/early return
     */
    public function getLeaveDetails(LeaveApplication $leaveApplication)
    {
        $currentUser = Auth::user();
        $isAdminOrHR = $currentUser->isAdmin() || $currentUser->hasPermission('hr');

        // Get current employee
        $currentEmployee = Employee::where('user_id', Auth::id())->first();

        // Check if user can view this leave
        if (!$isAdminOrHR && (!$currentEmployee || $leaveApplication->employee_id !== $currentEmployee->id)) {
            abort(403, 'You are not authorized to view this leave.');
        }

        // Check for approved extensions to get the latest end date
        $latestExtension = LeaveApplication::where('employee_id', $leaveApplication->employee_id)
            ->where('status', 'approved')
            ->where('leave_category', 'extension')
            ->where('parent_leave_id', $leaveApplication->id)
            ->orderBy('end_date', 'desc')
            ->first();

        // Use extended end date if extension exists, otherwise use parent leave end date
        $effectiveEndDate = $latestExtension ? $latestExtension->end_date : $leaveApplication->end_date;

        return response()->json([
            'id' => $leaveApplication->id,
            'start_date' => $leaveApplication->start_date->format('Y-m-d'),
            'end_date' => $effectiveEndDate->format('Y-m-d'),
            'total_days' => $leaveApplication->total_days,
        ]);
    }

    private function ensureHrAccess(): void
    {
        $user = Auth::user();
        if (!$user || !$user->hasPermission('hr')) {
            abort(403, 'You do not have permission to access HR functions.');
        }
    }
}
