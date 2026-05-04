<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeAttendanceSummary;
use App\Models\EmployeeDailyAttendance;
use App\Models\EmployeeEmergencyLeave;
use App\Models\EmployeeOvertime;
use App\Models\EmployeeHoliday;
use App\Models\EmployeeSalary;
use App\Models\EmployeeShift;
use App\Models\HolidayCalendar;
use App\Models\LeaveApplication;
use App\Models\LeaveAssignment;
use App\Models\LeaveType;
use App\Models\ManagerAssignment;
use App\Models\Assignment;
use App\Models\Location;
use App\Models\Role;
use App\Models\SubLocation;
use App\Models\OtSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class EmployeeAttendanceController extends Controller
{
    public function index(Request $request)
    {
        // Check for view_attendance permission or hr permission (backward compatibility)
        $user = Auth::user();
        if (!$user || (!$user->hasPermission('view_attendance') && !$user->hasPermission('hr'))) {
            abort(403, 'You do not have permission to view attendance.');
        }

        $monthInput = $request->input('month', now()->format('Y-m'));
        $month = Carbon::createFromFormat('Y-m', $monthInput)->startOfMonth();

        $employees = Employee::approved()->active()->orderBy('name')->get();

        $summaries = EmployeeAttendanceSummary::where('month', $month)
            ->get()
            ->keyBy('employee_id');

        // Calculate present days from daily attendance for each employee
        $calculatedPresentDays = [];
        foreach ($employees as $employee) {
            $calculatedPresentDays[$employee->id] = $this->calculatePresentDaysFromDailyAttendance($employee->id, $month);
        }

        return view('hr.attendance.index', compact('employees', 'summaries', 'month', 'calculatedPresentDays'));
    }

    public function store(Request $request)
    {
        $this->ensureHrAccess();

        $data = $request->validate([
            'month' => ['required', 'date_format:Y-m'],
            'attendance' => ['required', 'array'],
            'attendance.*.present_days' => ['nullable', 'numeric', 'min:0'],
            'attendance.*.total_days' => ['nullable', 'numeric', 'min:1'],
            'attendance.*.remarks' => ['nullable', 'string', 'max:500'],
        ]);

        $month = Carbon::createFromFormat('Y-m', $data['month'])->startOfMonth();

        foreach ($data['attendance'] as $employeeId => $row) {
            // Get values from form data
            // Input fields always exist in the form, so they will be in $row
            $presentDaysInput = $row['present_days'] ?? null;
            $totalDaysInput = $row['total_days'] ?? null;
            
            // Check if present_days has a value (not null and not empty string)
            // Note: 0 is a valid value, empty string '' means not provided
            $hasPresentDays = $presentDaysInput !== null && $presentDaysInput !== '';
            $hasTotalDays = $totalDaysInput !== null && $totalDaysInput !== '';
            
            // If present_days is not provided (null or empty string), handle accordingly
            if (!$hasPresentDays) {
                // If total_days is provided, update only total_days (preserve existing present_days)
                if ($hasTotalDays) {
                    $existing = EmployeeAttendanceSummary::where('employee_id', $employeeId)
                        ->where('month', $month)
                        ->first();
                    
                    if ($existing) {
                        // Update only total_days, keep existing present_days
                        $existing->update([
                            'total_days' => (float) $totalDaysInput,
                            'remarks' => $row['remarks'] ?? $existing->remarks,
                        ]);
                    } else {
                        // Create new record with present_days = 0
                        EmployeeAttendanceSummary::create([
                            'employee_id' => $employeeId,
                            'month' => $month,
                            'present_days' => 0,
                            'total_days' => (float) $totalDaysInput,
                            'remarks' => $row['remarks'] ?? null,
                            'created_by' => Auth::id(),
                        ]);
                    }
                } else {
                    // If neither field provided, delete the record
                    EmployeeAttendanceSummary::where('employee_id', $employeeId)
                        ->where('month', $month)
                        ->delete();
                }
                continue;
            }

            // present_days is provided (can be 0 or any positive number)
            $present = (float) $presentDaysInput;
            
            // Get total_days: use provided value, or existing value, or default to 30
            if ($hasTotalDays) {
                $total = (float) $totalDaysInput;
            } else {
                // Check existing record for total_days, or default to 30
                $existing = EmployeeAttendanceSummary::where('employee_id', $employeeId)
                    ->where('month', $month)
                    ->first();
                $total = $existing ? (float) $existing->total_days : 30;
            }

            // Always save both present_days and total_days when present_days is provided
            EmployeeAttendanceSummary::updateOrCreate(
                [
                    'employee_id' => $employeeId,
                    'month' => $month,
                ],
                [
                    'present_days' => $present,
                    'total_days' => $total,
                    'remarks' => $row['remarks'] ?? null,
                    'created_by' => Auth::id(),
                ]
            );
        }

        return redirect()
            ->route('hr.attendance.index', ['month' => $month->format('Y-m')])
            ->with('success', 'Attendance entries saved.');
    }

    public function dailyIndex()
    {
        // Check for view_daily_attendance permission or hr permission (backward compatibility)
        $user = Auth::user();
        if (!$user || (!$user->hasPermission('view_daily_attendance') && !$user->hasPermission('hr'))) {
            abort(403, 'You do not have permission to view daily attendance.');
        }

        $employee = Employee::where('user_id', Auth::id())->first();
        
        if (!$employee) {
            abort(404, 'Employee record not found.');
        }

        $today = Carbon::today('Asia/Kolkata');
        $todayAttendance = EmployeeDailyAttendance::where('employee_id', $employee->id)
            ->where('date', $today)
            ->first();

        // Check if employee has approved emergency leave for today
        $approvedEmergencyLeave = EmployeeEmergencyLeave::where('employee_id', $employee->id)
            ->where('leave_date', $today)
            ->where('status', 'approved')
            ->first();

        // Check if employee has approved regular leave for today
        $approvedRegularLeave = LeaveApplication::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->where('start_date', '<=', $today)
            ->where('end_date', '>=', $today)
            ->first();
        
        // For view compatibility, use regular leave structure (emergency leave will be checked separately in attendance start)
        $approvedLeave = $approvedRegularLeave;

        // Get recent attendance records
        $recentAttendances = EmployeeDailyAttendance::where('employee_id', $employee->id)
            ->orderByDesc('date')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        // Leave types
        $leaveTypes = [
            'medical' => 'Medical Leave',
            'casual' => 'Casual Leave',
            'sick' => 'Sick Leave',
            'personal' => 'Personal Leave',
            'emergency' => 'Emergency Leave',
            'other' => 'Other',
        ];
        
        // Get employee's location from assignment
        $employeeLocation = null;
        $officeLatitude = null;
        $officeLongitude = null;
        $geofenceRange = 300; // Default 300 meters
        
        if ($employee && $employee->user_id) {
            $assignment = Assignment::where('employee_id', $employee->user_id)
                ->whereNull('unassigned_at')
                ->with('location')
                ->first();
            
            if ($assignment && $assignment->location) {
                $employeeLocation = $assignment->location;
                $officeLatitude = $employeeLocation->latitude;
                $officeLongitude = $employeeLocation->longitude;
                $geofenceRange = $employeeLocation->geofence_range ?? 300;
            }
        }

        // Get all locations and sub-locations for the settings section
        $locations = Location::orderBy('name')->get();
        
        // Get all employees managed by current user (manager)
        $managedEmployees = collect();
        if ($user && $employee) {
            // Get manager assignments where current user is the manager
            $managerAssignments = ManagerAssignment::where('manager_id', $user->id)
                ->whereNull('unassigned_at')
                ->with('employee')
                ->get();
            
            // Get unique employee user IDs
            $managedUserIds = $managerAssignments->pluck('employee_id')->unique();
            
            // Get employee records for those users
            if ($managedUserIds->isNotEmpty()) {
                $managedEmployees = Employee::whereIn('user_id', $managedUserIds)
                    ->with('user')
                    ->orderBy('name')
                    ->get();
            } else {
                // Initialize as collection if no managed employees
                $managedEmployees = collect();
            }
            
            // Add the current logged-in employee (manager) to the list as well
            // So manager can mark their own attendance along with team members
            $currentEmployeeInList = $managedEmployees->where('id', $employee->id)->first();
            if (!$currentEmployeeInList) {
                $managedEmployees->push($employee);
                // Re-sort after adding current employee
                $managedEmployees = $managedEmployees->sortBy('name')->values();
            }
        }
        
        // Get today's attendance for all managed employees (if manager)
        $managedEmployeesAttendance = collect();
        $todayOtEntries = collect();
        if ($user && $employee && $managedEmployees->isNotEmpty()) {
            $managedEmployeeIds = $managedEmployees->pluck('id')->toArray();
            $today = Carbon::today('Asia/Kolkata');
            
            $managedEmployeesAttendance = EmployeeDailyAttendance::whereIn('employee_id', $managedEmployeeIds)
                ->where('date', $today)
                ->with('employee')
                ->orderBy('start_time')
                ->get();
            
            // Get today's OT entries for managed employees
            $todayOtEntries = EmployeeOvertime::whereIn('employee_id', $managedEmployeeIds)
                ->where('ot_date', $today->format('Y-m-d'))
                ->with('employee')
                ->get()
                ->keyBy('employee_id');
        }
        
        // Get current employee's OT for today
        $todayEmployeeOt = null;
        if ($employee) {
            $today = Carbon::today('Asia/Kolkata');
            $todayEmployeeOt = EmployeeOvertime::where('employee_id', $employee->id)
                ->where('ot_date', $today->format('Y-m-d'))
                ->first();
        }
        
        return view('hr.attendance.daily', compact('employee', 'todayAttendance', 'recentAttendances', 'leaveTypes', 'approvedLeave', 'approvedEmergencyLeave', 'employeeLocation', 'officeLatitude', 'officeLongitude', 'geofenceRange', 'locations', 'managedEmployees', 'managedEmployeesAttendance', 'todayOtEntries', 'todayEmployeeOt'));
    }

    public function startAttendance(Request $request)
    {
        try {
            // Allow all employees to mark their own attendance (not just HR)
            // HR permission check removed - any logged-in employee can mark their own attendance
            
            $employee = Employee::where('user_id', Auth::id())->first();
            
            if (!$employee) {
                return response()->json([
                    'success' => false,
                    'error' => 'Employee record not found. Please contact HR.'
                ], 404);
            }

            // Validate geolocation if provided
            $latitude = $request->input('latitude');
            $longitude = $request->input('longitude');
            $subLocationId = $request->input('sub_location_id');
            
            if ($latitude && $longitude) {
                $officeLat = null;
                $officeLng = null;
                $range = 300; // Default range
                
                // If sub_location_id is provided, use sub-location's geofence settings
                if ($subLocationId) {
                    $subLocation = SubLocation::find($subLocationId);
                    if ($subLocation && $subLocation->latitude && $subLocation->longitude) {
                        $officeLat = $subLocation->latitude;
                        $officeLng = $subLocation->longitude;
                        $range = $subLocation->geofence_range ?? 300;
                    }
                }
                
                // If sub-location not found or not provided, fallback to assignment location
                if (!$officeLat || !$officeLng) {
                    $assignment = Assignment::where('employee_id', $employee->user_id)
                        ->whereNull('unassigned_at')
                        ->with('location')
                        ->first();
                    
                    if ($assignment && $assignment->location) {
                        $officeLocation = $assignment->location;
                        $officeLat = $officeLocation->latitude;
                        $officeLng = $officeLocation->longitude;
                        $range = $officeLocation->geofence_range ?? 300;
                    }
                }
                
                if ($officeLat && $officeLng) {
                    // Calculate distance using Haversine formula
                    $distance = $this->calculateDistance($officeLat, $officeLng, $latitude, $longitude);
                    
                    if ($distance > $range) {
                        return response()->json([
                            'success' => false,
                            'error' => "You are " . round($distance) . " meters away from the office. Please be within {$range} meters to mark attendance."
                        ], 400);
                    }
                }
            }

            $today = Carbon::today('Asia/Kolkata');
            
            // Check if employee has approved emergency leave for today
            $approvedEmergencyLeave = EmployeeEmergencyLeave::where('employee_id', $employee->id)
                ->where('leave_date', $today)
                ->where('status', 'approved')
                ->first();

            if ($approvedEmergencyLeave) {
                return response()->json([
                    'success' => false,
                    'error' => 'Cannot mark present. Emergency leave has already been approved for today.'
                ], 400);
            }

            // Check if employee has approved regular leave for today
            $approvedLeave = LeaveApplication::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->where('start_date', '<=', $today)
                ->where('end_date', '>=', $today)
                ->first();

            if ($approvedLeave) {
                return response()->json([
                    'success' => false,
                    'error' => 'Cannot mark present. You are on approved leave from ' . $approvedLeave->start_date->format('M d, Y') . ' to ' . $approvedLeave->end_date->format('M d, Y') . '.'
                ], 400);
            }

            // Check if leave exists for today (old format - for backward compatibility)
            $existing = EmployeeDailyAttendance::where('employee_id', $employee->id)
                ->where('date', $today)
                ->first();

            if ($existing && $existing->is_leave) {
                return response()->json([
                    'success' => false,
                    'error' => 'Cannot mark present. Leave has already been applied for today.'
                ], 400);
            }

            if ($existing && $existing->start_time) {
                return response()->json([
                    'success' => false,
                    'error' => 'Attendance already started for today.'
                ], 400);
            }

            $now = Carbon::now('Asia/Kolkata');
            
            $attendance = EmployeeDailyAttendance::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'date' => $today,
                ],
                [
                    'start_time' => $now->format('H:i:s'),
                    'status' => 'pending',
                    'start_latitude' => $latitude,
                    'start_longitude' => $longitude,
                ]
            );

            return response()->json([
                'success' => true,
                'start_time' => $attendance->start_time,
                'message' => 'Attendance started successfully.',
            ]);
        } catch (\Exception $e) {
            \Log::error('Start Attendance Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function stopAttendance(Request $request)
    {
        try {
            // Allow all employees to mark their own attendance (not just HR)
            // HR permission check removed - any logged-in employee can mark their own attendance
            
            $employee = Employee::where('user_id', Auth::id())->first();
            
            if (!$employee) {
                return response()->json([
                    'success' => false,
                    'error' => 'Employee record not found. Please contact HR.'
                ], 404);
            }

            // Validate geolocation if provided
            $latitude = $request->input('latitude');
            $longitude = $request->input('longitude');
            $subLocationId = $request->input('sub_location_id');
            
            if ($latitude && $longitude) {
                $officeLat = null;
                $officeLng = null;
                $range = 300; // Default range
                
                // If sub_location_id is provided, use sub-location's geofence settings
                if ($subLocationId) {
                    $subLocation = SubLocation::find($subLocationId);
                    if ($subLocation && $subLocation->latitude && $subLocation->longitude) {
                        $officeLat = $subLocation->latitude;
                        $officeLng = $subLocation->longitude;
                        $range = $subLocation->geofence_range ?? 300;
                    }
                }
                
                // If sub-location not found or not provided, fallback to assignment location
                if (!$officeLat || !$officeLng) {
                    $assignment = Assignment::where('employee_id', $employee->user_id)
                        ->whereNull('unassigned_at')
                        ->with('location')
                        ->first();
                    
                    if ($assignment && $assignment->location) {
                        $officeLocation = $assignment->location;
                        $officeLat = $officeLocation->latitude;
                        $officeLng = $officeLocation->longitude;
                        $range = $officeLocation->geofence_range ?? 300;
                    }
                }
                
                if ($officeLat && $officeLng) {
                    // Calculate distance using Haversine formula
                    $distance = $this->calculateDistance($officeLat, $officeLng, $latitude, $longitude);
                    
                    if ($distance > $range) {
                        return response()->json([
                            'success' => false,
                            'error' => "You are " . round($distance) . " meters away from the office. Please be within {$range} meters to stop attendance."
                        ], 400);
                    }
                }
            }

            $today = Carbon::today('Asia/Kolkata');
            
            $attendance = EmployeeDailyAttendance::where('employee_id', $employee->id)
                ->where('date', $today)
                ->first();

            if (!$attendance || !$attendance->start_time) {
                return response()->json([
                    'success' => false,
                    'error' => 'Please start attendance first.'
                ], 400);
            }

            if ($attendance->end_time) {
                return response()->json([
                    'success' => false,
                    'error' => 'Attendance already stopped for today.'
                ], 400);
            }

            $now = Carbon::now('Asia/Kolkata');
            
            $attendance->update([
                'end_time' => $now->format('H:i:s'),
                'end_latitude' => $latitude,
                'end_longitude' => $longitude,
            ]);

            // Calculate duration
            $start = Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time, 'Asia/Kolkata');
            $end = Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $now->format('H:i:s'), 'Asia/Kolkata');
            $duration = $start->diff($end);

            // Calculate OT based on shift timing
            $otHours = 0;
            $otAmount = 0;
            $otCreated = false;
            $activeShift = null;
            $shiftStartDateTime = null;
            $workingHours = null;
            $workingHoursEnd = null;
            $isOtApplicable = null;
            
            // Get employee's salary for today to check OT applicability
            $salaryForDate = $employee->getSalaryForDate($today);
            if ($salaryForDate) {
                $isOtApplicable = (bool) $salaryForDate->ot_applicable;
            }
            
            \Log::info('OT Applicability Check', [
                'employee_id' => $employee->id,
                'salary_found' => $salaryForDate ? true : false,
                'ot_applicable' => $isOtApplicable
            ]);
            
            // Get employee's active shift for today (using Asia/Kolkata timezone)
            $activeShift = $employee->getActiveShiftForDate($today);
            
            \Log::info('OT Calculation Start', [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'today' => $today->format('Y-m-d'),
                'stop_time' => $now->format('Y-m-d H:i:s'),
                'shift_found' => $activeShift ? true : false,
                'shift_id' => $activeShift->id ?? null,
            ]);
            
            if ($activeShift) {
                try {
                    // Parse shift start time - it's stored as TIME type (H:i:s format)
                    $shiftStartTimeStr = (string) $activeShift->start_time;
                    
                    // Remove any date part if present, keep only time
                    if (strpos($shiftStartTimeStr, ' ') !== false) {
                        $shiftStartTimeStr = explode(' ', $shiftStartTimeStr)[1];
                    }
                    
                    // Ensure we have H:i:s format
                    $timeParts = explode(':', $shiftStartTimeStr);
                    if (count($timeParts) == 2) {
                        $shiftStartTimeStr = $shiftStartTimeStr . ':00';
                    }
                    
                    // Create shift start datetime for today
                    $shiftStartDateTime = Carbon::createFromFormat('Y-m-d H:i:s', 
                        $today->format('Y-m-d') . ' ' . $shiftStartTimeStr, 
                        'Asia/Kolkata'
                    );
                    
                    // Ensure total_working_hours is properly converted to float
                    $workingHoursRaw = $activeShift->total_working_hours;
                    $workingHours = is_numeric($workingHoursRaw) 
                        ? (float) $workingHoursRaw 
                        : floatval(str_replace(',', '', (string) $workingHoursRaw));
                    
                    // Get rest hours (default to 0 if not set) - used only for amount calculation
                    $restHoursRaw = $activeShift->rest_hours ?? 0;
                    $restHours = is_numeric($restHoursRaw) 
                        ? (float) $restHoursRaw 
                        : floatval(str_replace(',', '', (string) $restHoursRaw));
                    
                    // Calculate actual working hours (total - rest) - used only for amount calculation
                    $actualWorkingHours = $workingHours - $restHours;
                    
                    // Ensure actual working hours is positive, otherwise log warning
                    if ($actualWorkingHours <= 0) {
                        \Log::warning('Invalid Actual Working Hours Calculated', [
                            'employee_id' => $employee->id,
                            'total_working_hours' => $workingHours,
                            'rest_hours' => $restHours,
                            'actual_working_hours' => $actualWorkingHours,
                            'warning' => 'actual_working_hours is zero or negative. OT amount calculation may fail.'
                        ]);
                    }
                    
                    \Log::info('Working Hours Breakdown for OT Amount Calculation', [
                        'employee_id' => $employee->id,
                        'total_working_hours' => $workingHours,
                        'rest_hours' => $restHours,
                        'actual_working_hours' => $actualWorkingHours,
                        'actual_working_hours_type' => gettype($actualWorkingHours),
                        'note' => 'actual_working_hours = total_working_hours - rest_hours (used for OT amount calculation)'
                    ]);
                    
                    // Double check - if still not numeric or invalid, log and skip OT calculation
                    if (!is_numeric($workingHours) || $workingHours <= 0) {
                        \Log::error('Invalid working hours value in stopAttendance', [
                            'employee_id' => $employee->id,
                            'total_working_hours' => $workingHoursRaw,
                            'rest_hours' => $restHoursRaw,
                            'actual_working_hours' => $actualWorkingHours,
                            'type' => gettype($workingHoursRaw),
                            'converted' => $workingHours
                        ]);
                        // Skip OT calculation if invalid
                        $workingHoursEnd = null;
                    } else {
                        \Log::info('Working Hours Calculation in stopAttendance', [
                            'employee_id' => $employee->id,
                            'total_working_hours' => $workingHoursRaw,
                            'rest_hours' => $restHoursRaw,
                            'actual_working_hours' => $actualWorkingHours,
                            'converted_float' => $workingHours,
                            'type' => gettype($workingHoursRaw),
                            'shift_start' => $shiftStartDateTime->format('Y-m-d H:i:s')
                        ]);
                        
                        // OT starts after TOTAL working hours end (not actual working hours)
                        // This is when OT calculation should start
                        $workingHoursEnd = $shiftStartDateTime->copy()->addHours((float) $workingHours);
                    }
                    
                    // Get attendance start time
                    $attendanceStartTime = null;
                    if ($attendance && $attendance->start_time) {
                        $attendanceStartTime = Carbon::createFromFormat('Y-m-d H:i:s', 
                            $today->format('Y-m-d') . ' ' . $attendance->start_time, 
                            'Asia/Kolkata'
                        );
                    }
                    
                    // Calculate duration for logging
                    $durationHours = 0;
                    if ($attendanceStartTime) {
                        $durationHours = $attendanceStartTime->diffInHours($now) + ($attendanceStartTime->diffInMinutes($now) % 60) / 60;
                    }
                    
                    \Log::info('OT Calculation Debug', [
                        'employee_id' => $employee->id,
                        'shift_start' => $shiftStartDateTime->format('Y-m-d H:i:s'),
                        'total_working_hours' => $workingHoursRaw,
                        'rest_hours' => $restHoursRaw,
                        'actual_working_hours' => $actualWorkingHours,
                        'working_hours_end' => $workingHoursEnd ? $workingHoursEnd->format('Y-m-d H:i:s') : 'NULL',
                        'attendance_start' => $attendanceStartTime ? $attendanceStartTime->format('Y-m-d H:i:s') : 'NULL',
                        'stop_time' => $now->format('Y-m-d H:i:s'),
                        'is_after' => $workingHoursEnd ? $now->gt($workingHoursEnd) : false,
                        'duration_hours' => $durationHours
                    ]);
                    
                    // If stop time is after working hours end, calculate OT
                    if ($workingHoursEnd && $now->gt($workingHoursEnd)) {
                        // OT should always be calculated as: stop_time - working_hours_end
                        // This ensures OT is only the time worked AFTER working hours end, not the full duration
                            $otSeconds = $now->timestamp - $workingHoursEnd->timestamp;
                        
                        \Log::info('OT Calculation - Correct Method', [
                                'working_hours_end' => $workingHoursEnd->format('Y-m-d H:i:s'),
                                'stop_time' => $now->format('Y-m-d H:i:s'),
                            'ot_seconds' => $otSeconds,
                            'ot_minutes' => $otSeconds / 60,
                            'ot_hours_raw' => ($otSeconds / 60) / 60,
                            'note' => 'OT = stop_time - working_hours_end (only time after working hours)'
                            ]);
                        
                        $otMinutes = $otSeconds / 60;
                        $otHoursRaw = $otMinutes / 60;
                        
                        // Get OT settings
                        $otSettings = OtSetting::getSettings();
                        $variableTimeMinutes = $otSettings->variable_time_minutes ?? 0;
                        $variableTimeHours = $variableTimeMinutes / 60;
                        
                        // Apply variable time threshold: if OT <= variable time, don't calculate OT
                        $otHours = 0;
                        if ($otHoursRaw > $variableTimeHours) {
                            // If OT is above threshold, use full OT time
                            $otHours = round($otHoursRaw, 2);
                        }
                        
                        \Log::info('OT Calculated', [
                            'working_hours_end' => $workingHoursEnd->format('Y-m-d H:i:s'),
                            'working_hours_end_timestamp' => $workingHoursEnd->timestamp,
                            'stop_time' => $now->format('Y-m-d H:i:s'),
                            'stop_time_timestamp' => $now->timestamp,
                            'ot_seconds' => $otSeconds,
                            'ot_minutes' => $otMinutes,
                            'ot_hours_raw' => $otHoursRaw,
                            'ot_hours_raw_decimal' => number_format($otHoursRaw, 4),
                            'variable_time_minutes' => $variableTimeMinutes,
                            'variable_time_hours' => $variableTimeHours,
                            'ot_hours_final' => $otHours,
                            'ot_hours_final_decimal' => number_format($otHours, 4),
                            'note' => 'otHours is in HOURS format (not minutes). 14 minutes = 0.2333 hours'
                        ]);
                        
                        // If OT hours > 0 (after variable time check) and OT is applicable, store in database
                        if ($otHours > 0 && $isOtApplicable === true) {
                            try {
                                $existingOt = EmployeeOvertime::where('employee_id', $employee->id)
                                    ->where('ot_date', $today->format('Y-m-d'))
                                    ->first();
                                
                                \Log::info('Stop Attendance - Checking Existing OT', [
                                    'employee_id' => $employee->id,
                                    'ot_date' => $today->format('Y-m-d'),
                                    'existing_ot_found' => $existingOt ? true : false,
                                    'ot_applicable' => $isOtApplicable
                                ]);
                                
                                if (!$existingOt) {
                                    // Calculate OT rate and amount
                                    $otRate = null;
                                    $otAmount = null;
                                    
                                    // ALWAYS calculate from employee salary using ACTUAL working hours (total - rest)
                                    // The auto_calculate_rate setting is for reference only, actual calculation uses employee salary
                                    {
                                        // Calculate from employee salary using ACTUAL working hours (total - rest)
                                        // First try to get total_amount from EmployeeSalary (employee_salary_histories)
                                        $salaryForDate = $employee->getSalaryForDate($today);
                                        $totalSalary = null;
                                        
                                        if ($salaryForDate) {
                                            // Priority: total_amount from salary history
                                            // Explicitly convert to float and check for null/empty
                                            $totalSalaryRaw = $salaryForDate->total_amount;
                                            $totalSalary = null;
                                            
                                            // Check if total_amount exists and is valid
                                            if ($totalSalaryRaw !== null && $totalSalaryRaw !== '' && $totalSalaryRaw > 0) {
                                                $totalSalary = (float) $totalSalaryRaw;
                                            } else {
                                                // If total_amount is null or 0, use amount from salary history
                                                $amountRaw = $salaryForDate->amount;
                                                if ($amountRaw !== null && $amountRaw !== '' && $amountRaw > 0) {
                                                    $totalSalary = (float) $amountRaw;
                                                }
                                            }
                                        }
                                        
                                        // If still no salary from history, use Employee model's salary field
                                        if (!$totalSalary || $totalSalary <= 0) {
                                            $employeeSalaryRaw = $employee->salary ?? null;
                                            if ($employeeSalaryRaw !== null && $employeeSalaryRaw !== '' && $employeeSalaryRaw > 0) {
                                                $totalSalary = (float) $employeeSalaryRaw;
                                            } else {
                                                $totalSalary = 0;
                                            }
                                        }
                                        
                                        // Final validation - ensure totalSalary is a valid positive number
                                        $totalSalary = (float) $totalSalary;
                                        
                                        \Log::info('OT Amount Calculation - Pre-check', [
                                            'employee_id' => $employee->id,
                                            'employee_name' => $employee->name,
                                            'salary_for_date_exists' => $salaryForDate ? true : false,
                                            'salary_history_total_amount_raw' => $salaryForDate->total_amount ?? null,
                                            'salary_history_total_amount_type' => $salaryForDate ? gettype($salaryForDate->total_amount) : null,
                                            'salary_history_amount_raw' => $salaryForDate->amount ?? null,
                                            'salary_history_amount_type' => $salaryForDate ? gettype($salaryForDate->amount) : null,
                                            'employee_salary_field_raw' => $employee->salary ?? null,
                                            'employee_salary_field_type' => gettype($employee->salary ?? null),
                                            'total_salary_final' => $totalSalary,
                                            'total_salary_final_type' => gettype($totalSalary),
                                            'actual_working_hours' => $actualWorkingHours,
                                            'ot_hours' => $otHours,
                                            'total_salary_check' => $totalSalary > 0,
                                            'actual_working_hours_check' => $actualWorkingHours > 0,
                                            'note' => 'total_amount from employee_salary_histories table should be used for calculation'
                                        ]);
                                        
                                        if ($totalSalary > 0 && $actualWorkingHours > 0) {
                                                // Use actual working hours (total - rest) for monthly hours calculation
                                                // Monthly hours = actual working hours per day × 30 days
                                                $monthlyHours = $actualWorkingHours * 30;
                                                
                                                // Hourly rate = monthly salary / monthly hours
                                                $hourlyRate = $totalSalary / $monthlyHours;
                                                
                                                // OT rate = hourly rate × 1.5
                                                $otRate = $hourlyRate * 1.5;
                                                
                                                // OT amount = OT hours × OT rate
                                                // Ensure otHours is in hours (not minutes)
                                                $otAmount = round($otHours * $otRate, 2);
                                                
                                                \Log::info('OT Amount Calculation Details - FINAL', [
                                                    'employee_id' => $employee->id,
                                                    'employee_name' => $employee->name,
                                                    'total_salary' => $totalSalary,
                                                    'total_salary_type' => gettype($totalSalary),
                                                    'total_working_hours' => $workingHours,
                                                    'rest_hours' => $restHours,
                                                    'actual_working_hours' => $actualWorkingHours,
                                                    'actual_working_hours_type' => gettype($actualWorkingHours),
                                                    'monthly_hours' => $monthlyHours,
                                                    'hourly_rate' => $hourlyRate,
                                                    'ot_rate' => $otRate,
                                                    'ot_hours' => $otHours,
                                                    'ot_hours_type' => gettype($otHours),
                                                    'ot_amount' => $otAmount,
                                                    'calculation' =>
                                                        "({$totalSalary} / {$monthlyHours}) × 1.5 × {$otHours} = {$otAmount}",
                                                    'step_by_step' => [
                                                        'step1_monthly_hours' =>
                                                            "{$actualWorkingHours} × 30 = {$monthlyHours}",
                                                        'step2_hourly_rate' =>
                                                            "{$totalSalary} ÷ {$monthlyHours} = {$hourlyRate}",
                                                        'step3_ot_rate' =>
                                                            "{$hourlyRate} × 1.5 = {$otRate}",
                                                        'step4_ot_amount' =>
                                                            "{$otHours} × {$otRate} = {$otAmount}",
                                                    ],
                                                    'raw_values_check' => [
                                                        'total_salary_raw' => $totalSalary,
                                                        'actual_working_hours_raw' => $actualWorkingHours,
                                                        'ot_hours_raw' => $otHours,
                                                        'monthly_hours_calc' => $monthlyHours,
                                                        'hourly_rate_calc' => $hourlyRate,
                                                        'ot_rate_calc' => $otRate,
                                                        'ot_amount_calc' => $otAmount,
                                                    ]
                                                ]);
                                                
                                        } else {
                                            \Log::warning('OT Amount Calculation Failed - Invalid Values', [
                                                'employee_id' => $employee->id,
                                                'total_salary' => $totalSalary,
                                                'actual_working_hours' => $actualWorkingHours,
                                                'ot_hours' => $otHours,
                                                'reason' => $totalSalary <= 0 ? 'total_salary is zero or negative' : 'actual_working_hours is zero or negative'
                                            ]);
                                        }
                                    }
                                    
                                    \Log::info('Stop Attendance - Creating OT Entry', [
                                        'employee_id' => $employee->id,
                                        'ot_hours' => $otHours,
                                        'ot_rate' => $otRate,
                                        'ot_amount' => $otAmount,
                                        'ot_date' => $today->format('Y-m-d'),
                                        'ot_applicable' => $isOtApplicable,
                                        'using_auto_rate' => false,
                                        'calculation_method' => 'calculated_from_employee_salary'
                                    ]);
                                    
                                    $description = 'Auto-calculated from attendance (Shift: ' . $activeShift->shift_name . ', Working hours end: ' . $workingHoursEnd->format('h:i A') . ')';
                                    if ($variableTimeMinutes > 0) {
                                        $description .= ' | Variable time: ' . $variableTimeMinutes . ' min';
                                    }
                                    
                                    $otEntry = EmployeeOvertime::create([
                                        'employee_id' => $employee->id,
                                        'ot_date' => $today->format('Y-m-d'),
                                        'hours' => $otHours,
                                        'rate' => $otRate,
                                        'amount' => $otAmount,
                                        'description' => $description,
                                        'created_by' => Auth::id(),
                                        'manager_approved' => false,
                                        'is_approved' => false,
                                    ]);
                                    $otCreated = true;
                                    
                                    \Log::info('OT Entry Created Successfully', [
                                        'employee_id' => $employee->id,
                                        'employee_name' => $employee->name,
                                        'ot_entry_id' => $otEntry->id,
                                        'ot_hours' => $otEntry->hours,
                                        'ot_date' => $otEntry->ot_date->format('Y-m-d'),
                                        'created_at' => $otEntry->created_at
                                    ]);
                                    
                                    // Verify entry was saved
                                    $verifyEntry = EmployeeOvertime::find($otEntry->id);
                                    if ($verifyEntry) {
                                        \Log::info('OT Entry Verified in Database', [
                                            'ot_entry_id' => $verifyEntry->id,
                                            'hours' => $verifyEntry->hours
                                        ]);
                                    } else {
                                        \Log::error('OT Entry NOT Found After Creation', [
                                            'ot_entry_id' => $otEntry->id
                                        ]);
                                    }
                                } else {
                                    // Update existing OT entry if it's auto-calculated or has no rate
                                    if (strpos($existingOt->description ?? '', 'Auto-calculated') !== false || $existingOt->rate === null) {
                                        // Recalculate OT rate and amount
                                        $otRate = null;
                                        $otAmount = null;
                                        
                                        // Check if auto_calculate_rate is set in settings
                                        if ($otSettings->auto_calculate_rate) {
                                            // Use configured rate
                                            $otRate = $otSettings->auto_calculate_rate;
                                            $otAmount = round($otHours * $otRate, 2);
                                        } else {
                                            // Calculate from employee salary using ACTUAL working hours (total - rest)
                                            $salaryForDate = $employee->getSalaryForDate($today);
                                            if ($salaryForDate) {
                                                $totalSalary = $salaryForDate->total_amount ?? $salaryForDate->amount;
                                                if ($totalSalary > 0 && $actualWorkingHours > 0) {
                                                    // Use actual working hours (total - rest) for monthly hours calculation
                                                    $monthlyHours = $actualWorkingHours * 30; // actual working hours per day * 30 days
                                                    $hourlyRate = $totalSalary / $monthlyHours;
                                                    $otRate = $hourlyRate * 1.5;
                                                    $otAmount = round($otHours * $otRate, 2);
                                                }
                                            }
                                        }
                                        
                                        $description = 'Auto-calculated from attendance (Shift: ' . $activeShift->shift_name . ', Working hours end: ' . $workingHoursEnd->format('h:i A') . ')';
                                        if ($variableTimeMinutes > 0) {
                                            $description .= ' | Variable time: ' . $variableTimeMinutes . ' min';
                                        }
                                        
                                        $existingOt->update([
                                            'hours' => $otHours,
                                            'rate' => $otRate,
                                            'amount' => $otAmount,
                                            'description' => $description,
                                        ]);
                                        $otCreated = true;
                                        \Log::info('OT Entry Updated Successfully', [
                                            'employee_id' => $employee->id,
                                            'employee_name' => $employee->name,
                                            'ot_entry_id' => $existingOt->id,
                                            'ot_hours' => $otHours,
                                            'ot_rate' => $otRate,
                                            'ot_amount' => $otAmount
                                        ]);
                                    }
                                }
                            } catch (\Exception $otException) {
                                \Log::error('Stop Attendance - OT Entry Creation Failed', [
                                    'employee_id' => $employee->id,
                                    'employee_name' => $employee->name,
                                    'error' => $otException->getMessage(),
                                    'trace' => $otException->getTraceAsString()
                                ]);
                            }
                        } else if ($otHours > 0 && $isOtApplicable !== true) {
                            \Log::info('OT Not Stored - OT Not Applicable', [
                                'employee_id' => $employee->id,
                                'employee_name' => $employee->name,
                                'ot_hours' => $otHours,
                                'ot_applicable' => $isOtApplicable,
                                'reason' => 'OT calculated but not applicable for this employee'
                            ]);
                        }
                    }
                } catch (\Exception $e) {
                    \Log::error('OT Calculation Error: ' . $e->getMessage(), [
                        'employee_id' => $employee->id,
                        'shift_id' => $activeShift->id ?? null,
                        'trace' => $e->getTraceAsString()
                    ]);
                }
            } else {
                \Log::warning('No Active Shift Found for OT Calculation', [
                    'employee_id' => $employee->id,
                    'employee_name' => $employee->name,
                    'date' => $today->format('Y-m-d'),
                    'all_shifts_count' => $employee->shifts()->count()
                ]);
            }

            // Prepare detailed OT information for response
            $otInfo = [
                'shift_found' => $activeShift ? true : false,
                'shift_name' => $activeShift->shift_name ?? null,
                'shift_start_time' => (isset($shiftStartDateTime) && $shiftStartDateTime) ? $shiftStartDateTime->format('h:i A') : ($activeShift ? Carbon::createFromFormat('H:i:s', $activeShift->start_time, 'Asia/Kolkata')->format('h:i A') : null),
                'working_hours' => (isset($workingHours) && $workingHours) ? $workingHours : ($activeShift ? $activeShift->total_working_hours : null),
                'working_hours_end' => (isset($workingHoursEnd) && $workingHoursEnd) ? $workingHoursEnd->format('h:i A') : null,
                'stop_time' => $now->format('h:i A'),
                'ot_calculated' => $otHours > 0,
                'ot_hours' => $otHours,
                'ot_applicable' => isset($isOtApplicable) ? $isOtApplicable : false,
                'ot_entry_created' => $otCreated,
                'ot_entry_message' => $otCreated 
                    ? 'OT entry created/updated successfully in database.' 
                    : ($otHours > 0 && isset($isOtApplicable) && !$isOtApplicable 
                        ? 'OT calculated but not saved (OT not applicable for this employee).' 
                        : ($otHours > 0 && !isset($isOtApplicable)
                            ? 'OT calculated but salary not found.'
                            : ($otHours > 0 
                                ? 'OT calculated but entry already exists (manual entry).'
                                : 'No OT calculated (stop time is before working hours end).'))),
            ];
            
            \Log::info('OT Info Prepared for Response', [
                'ot_info' => $otInfo,
                'ot_hours' => $otHours,
                'ot_created' => $otCreated
            ]);
            
            // Update monthly attendance summary
            $this->updateMonthlyAttendance($attendance);

            $response = [
                'success' => true,
                'end_time' => $attendance->end_time,
                'duration' => sprintf('%02d:%02d:%02d', $duration->h, $duration->i, $duration->s),
                'message' => 'Attendance stopped successfully.',
                'ot_info' => $otInfo,
            ];

            if ($otCreated) {
                $response['ot_hours'] = $otHours;
                $response['ot_message'] = "OT of {$otHours} hours has been calculated. Please go to OT Entry page to set rate and amount.";
            }

            return response()->json($response);
        } catch (\Exception $e) {
            \Log::error('Stop Attendance Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function approvalIndex(Request $request)
    {
        // Allow access to managers, location heads, HR, or users with approve_attendance permission
        $currentUser = Auth::user();
        $currentUserId = $currentUser->id;
        
        // Check if user is manager for any employee
        $isManager = ManagerAssignment::where('manager_id', $currentUserId)
            ->whereNull('unassigned_at')
            ->exists();
        
        // Check if user is location head for any location
        $isLocationHead = DB::table('location_heads')
            ->where('user_id', $currentUserId)
            ->exists();
        
        // Check if user has HR permission or approve_attendance permission
        $hasHRPermission = $currentUser->hasPermission('hr') ?? false;
        $hasApprovePermission = $currentUser->hasPermission('approve_attendance') ?? false;
        $isHR = $hasHRPermission; // For backward compatibility with view
        
        // Allow access if user is manager, location head, has HR permission, or has approve_attendance permission
        if (!$isManager && !$isLocationHead && !$hasHRPermission && !$hasApprovePermission) {
            abort(403, 'You do not have permission to access this page. Only managers, location heads, and authorized HR staff can access.');
        }

        $dateInput = $request->input('date', Carbon::now('Asia/Kolkata')->format('Y-m-d'));
        $date = Carbon::parse($dateInput, 'Asia/Kolkata')->startOfDay();

        $attendances = EmployeeDailyAttendance::with(['employee', 'approver'])
            ->where('date', $date)
            ->where('is_leave', false)
            ->orderBy('created_at')
            ->get();

        // Leave types
        $leaveTypes = [
            'medical' => 'Medical Leave',
            'casual' => 'Casual Leave',
            'sick' => 'Sick Leave',
            'personal' => 'Personal Leave',
            'emergency' => 'Emergency Leave',
            'other' => 'Other',
        ];

        return view('hr.attendance.approval', compact('attendances', 'date', 'leaveTypes', 'isHR', 'currentUserId'));
    }

    public function approveAttendance(Request $request, EmployeeDailyAttendance $attendance)
    {
        // Check for approve_attendance permission or hr permission (backward compatibility)
        $user = Auth::user();
        if (!$user || (!$user->hasPermission('approve_attendance') && !$user->hasPermission('hr'))) {
            abort(403, 'You do not have permission to approve attendance.');
        }

        if ($attendance->status !== 'pending') {
            return back()->with('error', 'This attendance has already been processed.');
        }

        // Validate end_time if provided and start_time exists but end_time is missing
        $endTime = null;
        if ($attendance->start_time && !$attendance->end_time) {
            $request->validate([
                'end_time' => ['required', 'date_format:H:i'],
                'remarks' => ['nullable', 'string', 'max:500'],
            ]);

            $endTime = $request->input('end_time');
            
            // Validate that end_time is after start_time
            $startTime = Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time, 'Asia/Kolkata');
            $endTimeParsed = Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $endTime, 'Asia/Kolkata');
            
            if ($endTimeParsed->lte($startTime)) {
                return back()->with('error', 'End time must be after start time.')->withInput();
            }
        } else {
            $request->validate([
                'remarks' => ['nullable', 'string', 'max:500'],
            ]);
        }

        $updateData = [
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => Carbon::now('Asia/Kolkata'),
            'remarks' => $request->input('remarks'),
        ];

        // Add end_time if provided
        if ($endTime) {
            $updateData['end_time'] = $endTime;
            
            // Add note to remarks that end_time was manually added
            $manualNote = "\n\n[End time manually added by " . $user->name . " during approval]";
            $updateData['remarks'] = ($updateData['remarks'] ?? '') . $manualNote;
        }

        $attendance->update($updateData);

        // Calculate OT if end_time was added
        if ($endTime) {
            $this->calculateAndStoreOvertime($attendance);
        }

        // Update monthly attendance summary
        $this->updateMonthlyAttendance($attendance);

        $message = 'Attendance approved successfully.';
        if ($endTime) {
            $message .= ' End time has been added and overtime has been calculated if applicable.';
        }

        return back()->with('success', $message);
    }

    public function rejectAttendance(Request $request, EmployeeDailyAttendance $attendance)
    {
        // Check for approve_attendance permission or hr permission (backward compatibility)
        $user = Auth::user();
        if (!$user || (!$user->hasPermission('approve_attendance') && !$user->hasPermission('hr'))) {
            abort(403, 'You do not have permission to approve/reject attendance.');
        }

        if ($attendance->status !== 'pending') {
            return back()->with('error', 'This attendance has already been processed.');
        }

        $attendance->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => Carbon::now('Asia/Kolkata'),
            'remarks' => $request->input('remarks'),
        ]);

        return back()->with('success', 'Attendance rejected.');
    }

    public function approveEmergencyLeave(Request $request, EmployeeEmergencyLeave $emergencyLeave)
    {
        // Check for approve_attendance permission or hr permission (backward compatibility)
        $user = Auth::user();
        if (!$user || (!$user->hasPermission('approve_attendance') && !$user->hasPermission('hr'))) {
            abort(403, 'You do not have permission to approve emergency leave.');
        }

        if ($emergencyLeave->status !== 'pending') {
            return back()->with('error', 'This emergency leave has already been processed.');
        }

        $emergencyLeave->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => Carbon::now('Asia/Kolkata'),
            'remarks' => $request->input('remarks') ? ($emergencyLeave->remarks . "\n\nHR Remarks: " . $request->input('remarks')) : $emergencyLeave->remarks,
        ]);

        return back()->with('success', 'Emergency leave approved successfully.');
    }

    public function rejectEmergencyLeave(Request $request, EmployeeEmergencyLeave $emergencyLeave)
    {
        // Check for approve_attendance permission or hr permission (backward compatibility)
        $user = Auth::user();
        if (!$user || (!$user->hasPermission('approve_attendance') && !$user->hasPermission('hr'))) {
            abort(403, 'You do not have permission to approve/reject emergency leave.');
        }

        if ($emergencyLeave->status !== 'pending') {
            return back()->with('error', 'This emergency leave has already been processed.');
        }

        $request->validate([
            'remarks' => ['required', 'string', 'max:500'],
        ]);

        $emergencyLeave->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => Carbon::now('Asia/Kolkata'),
            'remarks' => $emergencyLeave->remarks . "\n\nRejection Reason: " . $request->input('remarks'),
        ]);

        return back()->with('success', 'Emergency leave rejected.');
    }

    private function updateMonthlyAttendance(EmployeeDailyAttendance $attendance)
    {
        $month = $attendance->date->copy()->startOfMonth();
        $monthEnd = $month->copy()->endOfMonth();
        
        // Count days where both start_time and end_time exist (complete attendance)
        $presentDaysCount = EmployeeDailyAttendance::where('employee_id', $attendance->employee_id)
            ->where('date', '>=', $month)
            ->where('date', '<=', $monthEnd)
            ->whereNotNull('start_time')
            ->whereNotNull('end_time')
            ->count();
        
        EmployeeAttendanceSummary::updateOrCreate(
            [
                'employee_id' => $attendance->employee_id,
                'month' => $month,
            ],
            [
                'present_days' => $presentDaysCount,
                'total_days' => $month->daysInMonth,
                'created_by' => Auth::id(),
            ]
        );
    }

    /**
     * Calculate present days from daily attendance for an employee in a given month
     */
    private function calculatePresentDaysFromDailyAttendance($employeeId, Carbon $month)
    {
        $monthEnd = $month->copy()->endOfMonth();
        
        // Count days where both start_time and end_time exist (complete attendance)
        $presentDaysCount = EmployeeDailyAttendance::where('employee_id', $employeeId)
            ->where('date', '>=', $month)
            ->where('date', '<=', $monthEnd)
            ->whereNotNull('start_time')
            ->whereNotNull('end_time')
            ->count();
        
        return $presentDaysCount;
    }

    /**
     * Calculate and store overtime for an attendance record
     * This method extracts OT calculation logic for reuse
     */
    private function calculateAndStoreOvertime(EmployeeDailyAttendance $attendance)
    {
        try {
            $employee = $attendance->employee;
            if (!$employee) {
                \Log::warning('OT Calculation - Employee not found', [
                    'attendance_id' => $attendance->id,
                    'employee_id' => $attendance->employee_id
                ]);
                return;
            }

            if (!$attendance->start_time || !$attendance->end_time) {
                \Log::info('OT Calculation - Incomplete attendance', [
                    'attendance_id' => $attendance->id,
                    'has_start_time' => $attendance->start_time ? true : false,
                    'has_end_time' => $attendance->end_time ? true : false
                ]);
                return;
            }

            $date = Carbon::parse($attendance->date, 'Asia/Kolkata');
            $endTime = Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time, 'Asia/Kolkata');

            // Get employee's salary for date to check OT applicability
            $salaryForDate = $employee->getSalaryForDate($date);
            $isOtApplicable = false;
            if ($salaryForDate) {
                $isOtApplicable = (bool) $salaryForDate->ot_applicable;
            }

            if (!$isOtApplicable) {
                \Log::info('OT Calculation - OT Not Applicable', [
                    'employee_id' => $employee->id,
                    'date' => $date->format('Y-m-d')
                ]);
                return;
            }

            // Get employee's active shift for the date
            $activeShift = $employee->getActiveShiftForDate($date);
            if (!$activeShift) {
                \Log::warning('OT Calculation - No Active Shift', [
                    'employee_id' => $employee->id,
                    'date' => $date->format('Y-m-d')
                ]);
                return;
            }

            // Parse shift start time
            $shiftStartTimeStr = (string) $activeShift->start_time;
            if (strpos($shiftStartTimeStr, ' ') !== false) {
                $shiftStartTimeStr = explode(' ', $shiftStartTimeStr)[1];
            }
            $timeParts = explode(':', $shiftStartTimeStr);
            if (count($timeParts) == 2) {
                $shiftStartTimeStr = $shiftStartTimeStr . ':00';
            }

            $shiftStartDateTime = Carbon::createFromFormat('Y-m-d H:i:s', 
                $date->format('Y-m-d') . ' ' . $shiftStartTimeStr, 
                'Asia/Kolkata'
            );

            // Get working hours
            $workingHoursRaw = $activeShift->total_working_hours;
            $workingHours = is_numeric($workingHoursRaw) 
                ? (float) $workingHoursRaw 
                : floatval(str_replace(',', '', (string) $workingHoursRaw));

            $restHoursRaw = $activeShift->rest_hours ?? 0;
            $restHours = is_numeric($restHoursRaw) 
                ? (float) $restHoursRaw 
                : floatval(str_replace(',', '', (string) $restHoursRaw));

            $actualWorkingHours = $workingHours - $restHours;

            if (!is_numeric($workingHours) || $workingHours <= 0 || $actualWorkingHours <= 0) {
                \Log::error('OT Calculation - Invalid Working Hours', [
                    'employee_id' => $employee->id,
                    'working_hours' => $workingHours,
                    'actual_working_hours' => $actualWorkingHours
                ]);
                return;
            }

            // Calculate working hours end time
            $workingHoursEnd = $shiftStartDateTime->copy()->addHours((float) $workingHours);

            // Calculate OT if end time is after working hours end
            if ($endTime->gt($workingHoursEnd)) {
                $otSeconds = $endTime->timestamp - $workingHoursEnd->timestamp;
                $otMinutes = $otSeconds / 60;
                $otHoursRaw = $otMinutes / 60;

                // Get OT settings for variable time threshold
                $otSettings = OtSetting::getSettings();
                $variableTimeMinutes = $otSettings->variable_time_minutes ?? 0;
                $variableTimeHours = $variableTimeMinutes / 60;

                $otHours = 0;
                if ($otHoursRaw > $variableTimeHours) {
                    $otHours = round($otHoursRaw, 2);
                }

                if ($otHours > 0) {
                    // Calculate OT rate and amount
                    $totalSalary = null;
                    if ($salaryForDate) {
                        $totalSalaryRaw = $salaryForDate->total_amount;
                        if ($totalSalaryRaw !== null && $totalSalaryRaw !== '' && $totalSalaryRaw > 0) {
                            $totalSalary = (float) $totalSalaryRaw;
                        } else {
                            $amountRaw = $salaryForDate->amount;
                            if ($amountRaw !== null && $amountRaw !== '' && $amountRaw > 0) {
                                $totalSalary = (float) $amountRaw;
                            }
                        }
                    }

                    if (!$totalSalary || $totalSalary <= 0) {
                        $employeeSalaryRaw = $employee->salary ?? null;
                        if ($employeeSalaryRaw !== null && $employeeSalaryRaw !== '' && $employeeSalaryRaw > 0) {
                            $totalSalary = (float) $employeeSalaryRaw;
                        }
                    }

                    $otRate = null;
                    $otAmount = null;

                    if ($totalSalary > 0 && $actualWorkingHours > 0) {
                        $monthlyHours = $actualWorkingHours * 30;
                        $hourlyRate = $totalSalary / $monthlyHours;
                        $otRate = $hourlyRate * 1.5;
                        $otAmount = round($otHours * $otRate, 2);
                    }

                    // Check if OT entry already exists
                    $existingOt = EmployeeOvertime::where('employee_id', $employee->id)
                        ->where('ot_date', $date->format('Y-m-d'))
                        ->first();

                    $description = 'Auto-calculated from attendance (Shift: ' . $activeShift->shift_name . ', Working hours end: ' . $workingHoursEnd->format('h:i A') . ')';
                    if ($variableTimeMinutes > 0) {
                        $description .= ' | Variable time: ' . $variableTimeMinutes . ' min';
                    }
                    $description .= ' | End time added during approval';

                    if (!$existingOt) {
                        // Create new OT entry
                        EmployeeOvertime::create([
                            'employee_id' => $employee->id,
                            'ot_date' => $date->format('Y-m-d'),
                            'hours' => $otHours,
                            'rate' => $otRate,
                            'amount' => $otAmount,
                            'description' => $description,
                            'created_by' => Auth::id(),
                            'manager_approved' => false,
                            'is_approved' => false,
                        ]);

                        \Log::info('OT Entry Created from Approval', [
                            'employee_id' => $employee->id,
                            'attendance_id' => $attendance->id,
                            'ot_hours' => $otHours,
                            'ot_date' => $date->format('Y-m-d')
                        ]);
                    } else {
                        // Update existing OT entry if it's auto-calculated
                        if (strpos($existingOt->description ?? '', 'Auto-calculated') !== false || $existingOt->rate === null) {
                            $existingOt->update([
                                'hours' => $otHours,
                                'rate' => $otRate,
                                'amount' => $otAmount,
                                'description' => $description,
                            ]);

                            \Log::info('OT Entry Updated from Approval', [
                                'employee_id' => $employee->id,
                                'attendance_id' => $attendance->id,
                                'ot_entry_id' => $existingOt->id,
                                'ot_hours' => $otHours
                            ]);
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::error('OT Calculation Error in Approval', [
                'attendance_id' => $attendance->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    public function submitLeave(Request $request)
    {
        try {
            \Log::info('Submit Leave Request Received', [
                'user_id' => Auth::id(),
                'request_data' => $request->all()
            ]);

            $employee = Employee::where('user_id', Auth::id())->first();
            
            if (!$employee) {
                \Log::error('Employee not found', ['user_id' => Auth::id()]);
                return response()->json([
                    'success' => false,
                    'error' => 'Employee record not found. Please contact HR.'
                ], 404);
            }
            
            \Log::info('Employee found', ['employee_id' => $employee->id]);

            $data = $request->validate([
                'leave_date' => ['required', 'date'],
                'leave_type' => ['required', 'string', 'in:medical,casual,sick,personal,emergency,other'],
                'remarks' => ['nullable', 'string', 'max:500'],
            ], [
                'leave_date.required' => 'Please select a leave date.',
                'leave_date.date' => 'Please select a valid date.',
                'leave_type.required' => 'Please select a leave type.',
                'leave_type.in' => 'Please select a valid leave type.',
            ]);

            $leaveDate = Carbon::parse($data['leave_date'], 'Asia/Kolkata')->startOfDay();
            $now = Carbon::now('Asia/Kolkata');
            $currentHour = $now->hour;
            $currentMinute = $now->minute;
            $currentTime = $currentHour * 60 + $currentMinute; // minutes since midnight
            $sevenAM = 7 * 60; // 7 AM in minutes

            $today = Carbon::today('Asia/Kolkata');
            $daysDiff = $today->diffInDays($leaveDate, false);
            
            // Check if date is in the past (not same day and before today)
            if ($daysDiff < 0) {
                return response()->json([
                    'success' => false,
                    'error' => 'Cannot apply leave for past dates.'
                ], 400);
            }

            // Validate 7 AM rule
            if ($daysDiff === 0) {
                // Same day - can only add before 7 AM
                if ($currentTime >= $sevenAM) {
                    return response()->json([
                        'success' => false,
                        'error' => 'Leave for today can only be added before 7:00 AM. The deadline has passed.'
                    ], 400);
                }
            } else if ($daysDiff === 1) {
                // Tomorrow - can add if current time is after 7 AM today
                if ($currentTime < $sevenAM) {
                    return response()->json([
                        'success' => false,
                        'error' => 'You can apply for tomorrow\'s leave only after 7:00 AM today.'
                    ], 400);
                }
            } else if ($daysDiff > 1) {
                // Future dates - can add if within 24 hours before 7 AM of that day
                $targetDate = $leaveDate->copy()->setTime(7, 0, 0);
                $deadline = $targetDate->copy()->subHours(24);
                
                if ($now->gt($deadline)) {
                    return response()->json([
                        'success' => false,
                        'error' => 'Leave for this date can only be added before ' . $deadline->format('Y-m-d H:i A') . '. The deadline has passed.'
                    ], 400);
                }
            }

            // Check if emergency leave already exists
            $existingEmergencyLeave = EmployeeEmergencyLeave::where('employee_id', $employee->id)
                ->where('leave_date', $leaveDate)
                ->first();

            if ($existingEmergencyLeave) {
                return response()->json([
                    'success' => false,
                    'error' => 'Emergency leave has already been applied for this date.'
                ], 400);
            }

            // Check if attendance already exists for this date
            $existingAttendance = EmployeeDailyAttendance::where('employee_id', $employee->id)
                ->where('date', $leaveDate)
                ->first();

            if ($existingAttendance) {
                return response()->json([
                    'success' => false,
                    'error' => 'Cannot apply leave. Attendance has already been marked for this date.'
                ], 400);
            }

            // Check if regular leave application exists for this date
            $existingLeaveApplication = LeaveApplication::where('employee_id', $employee->id)
                ->where('status', 'approved')
                ->where('start_date', '<=', $leaveDate)
                ->where('end_date', '>=', $leaveDate)
                ->first();

            if ($existingLeaveApplication) {
                return response()->json([
                    'success' => false,
                    'error' => 'Cannot apply emergency leave. Regular leave has already been approved for this date.'
                ], 400);
            }

            // Create emergency leave record
            try {
                $emergencyLeave = EmployeeEmergencyLeave::create([
                    'employee_id' => $employee->id,
                    'leave_date' => $leaveDate,
                    'leave_type' => $data['leave_type'],
                    'remarks' => $data['remarks'] ?? null,
                    'status' => 'pending',
                ]);

                \Log::info('Emergency leave created successfully', [
                    'employee_id' => $employee->id,
                    'leave_date' => $leaveDate->format('Y-m-d'),
                    'leave_id' => $emergencyLeave->id
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Emergency leave submitted successfully.',
                    'leave' => $emergencyLeave
                ]);
            } catch (\Exception $createException) {
                \Log::error('Failed to create emergency leave record', [
                    'error' => $createException->getMessage(),
                    'trace' => $createException->getTraceAsString(),
                    'employee_id' => $employee->id,
                    'leave_date' => $leaveDate->format('Y-m-d')
                ]);
                
                // Check if table doesn't exist
                if (str_contains($createException->getMessage(), "doesn't exist") || 
                    str_contains($createException->getMessage(), 'Base table or view not found')) {
                    return response()->json([
                        'success' => false,
                        'error' => 'Database table not found. Please run the migration: php artisan migrate or execute CREATE_EMERGENCY_LEAVES_TABLE.sql'
                    ], 500);
                }
                
                throw $createException;
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            $errorMessage = 'Validation failed. ';
            $errors = $e->errors();
            if (!empty($errors)) {
                $errorMessage .= implode(' ', array_map(function($fieldErrors) {
                    return implode(' ', $fieldErrors);
                }, $errors));
            } else {
                $errorMessage .= $e->getMessage();
            }
            
            \Log::error('Submit Leave Validation Error: ' . $errorMessage, ['errors' => $errors]);
            
            return response()->json([
                'success' => false,
                'error' => $errorMessage,
                'errors' => $errors
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Submit Leave Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Calculate distance between two coordinates using Haversine formula
     * Returns distance in meters
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // Earth's radius in meters
        
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        return $earthRadius * $c; // Distance in meters
    }

    public function checkLeave(Request $request)
    {
        try {
            $employee = Employee::where('user_id', Auth::id())->first();
            
            if (!$employee) {
                return response()->json([
                    'hasLeave' => false
                ]);
            }

            $date = $request->input('date', Carbon::today('Asia/Kolkata')->format('Y-m-d'));
            $leaveDate = Carbon::parse($date, 'Asia/Kolkata')->startOfDay();

            // Check emergency leave first
            $emergencyLeave = EmployeeEmergencyLeave::where('employee_id', $employee->id)
                ->where('leave_date', $leaveDate)
                ->first();

            if ($emergencyLeave) {
                $leaveTypes = [
                    'medical' => 'Medical Leave',
                    'casual' => 'Casual Leave',
                    'sick' => 'Sick Leave',
                    'personal' => 'Personal Leave',
                    'emergency' => 'Emergency Leave',
                    'other' => 'Other',
                ];
                
                return response()->json([
                    'hasLeave' => true,
                    'leaveType' => $leaveTypes[$emergencyLeave->leave_type] ?? ucfirst($emergencyLeave->leave_type),
                    'date' => $emergencyLeave->leave_date->format('M d, Y'),
                    'remarks' => $emergencyLeave->remarks,
                    'status' => $emergencyLeave->status
                ]);
            }

            // Check old format for backward compatibility
            $attendance = EmployeeDailyAttendance::where('employee_id', $employee->id)
                ->where('date', $leaveDate)
                ->where('is_leave', true)
                ->first();

            if ($attendance) {
                $leaveTypes = [
                    'medical' => 'Medical Leave',
                    'casual' => 'Casual Leave',
                    'sick' => 'Sick Leave',
                    'personal' => 'Personal Leave',
                    'emergency' => 'Emergency Leave',
                    'other' => 'Other',
                ];
                
                return response()->json([
                    'hasLeave' => true,
                    'leaveType' => $leaveTypes[$attendance->leave_type] ?? ucfirst($attendance->leave_type),
                    'date' => $attendance->date->format('M d, Y'),
                    'remarks' => $attendance->remarks,
                    'status' => $attendance->status
                ]);
            }

            return response()->json([
                'hasLeave' => false
            ]);
        } catch (\Exception $e) {
            \Log::error('Check Leave Error: ' . $e->getMessage());
            return response()->json([
                'hasLeave' => false
            ]);
        }
    }

    /**
     * View attendance - Show all employees with present/absent status for a specific date
     */
    public function viewAttendance(Request $request)
    {
        // Check for view_attendance permission or hr permission (backward compatibility)
        $user = Auth::user();
        if (!$user || (!$user->hasPermission('view_attendance') && !$user->hasPermission('hr'))) {
            abort(403, 'You do not have permission to view attendance.');
        }

        // Get date from request or default to today
        $dateInput = $request->input('date', Carbon::now('Asia/Kolkata')->format('Y-m-d'));
        $date = Carbon::parse($dateInput, 'Asia/Kolkata')->startOfDay();

        // Fetch employees from 'employees' table
        // Using relationships: 
        //   - location: belongsTo(Location::class) via location_id
        //   - department: belongsTo(NewDepartment::class) via department_id  
        //   - role: belongsTo(Role::class) via role_id
        // Scopes: 
        //   - approved() - filters by approval_status = 'approved'
        //   - active() - filters by status = 'active'
        
        // Get admin role IDs (both by name and by group ID)
        $adminRoleIds = Role::whereIn('name', ['admin', 'Administrator'])->pluck('id')->toArray();
        $adminGroupIds = ['1', '2'];
        $allAdminIds = array_unique(array_merge($adminRoleIds, $adminGroupIds));
        
        // Exclude admin role employees
        // Admin employees have role_id of '1' or '2' (admin groups) OR role name 'admin'/'Administrator'
        // Include employees with NULL role_id (they don't have a role assigned)
        $employees = Employee::approved()->active()
            ->with(['location', 'department', 'role'])
            ->where(function($query) use ($allAdminIds) {
                // Exclude admin role IDs, but allow NULL
                $query->whereNotIn('role_id', $allAdminIds)
                      ->orWhereNull('role_id');
            })
            ->whereDoesntHave('role', function($q) {
                // Exclude if role relationship exists and name is admin
                $q->whereIn('name', ['admin', 'Administrator']);
            })
            ->orderBy('name')
            ->get();

        // Get all attendance records for the selected date
        $attendances = EmployeeDailyAttendance::where('date', $date)
            ->where('status', 'approved')
            ->get()
            ->keyBy('employee_id');

        // Get approved leave applications for the date
        $approvedLeaves = LeaveApplication::where('status', 'approved')
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->get()
            ->keyBy('employee_id');

        // Get approved emergency leaves for the date
        $approvedEmergencyLeaves = EmployeeEmergencyLeave::where('status', 'approved')
            ->where('leave_date', $date)
            ->get()
            ->keyBy('employee_id');

        // Leave types
        $leaveTypes = [
            'medical' => 'Medical Leave',
            'casual' => 'Casual Leave',
            'sick' => 'Sick Leave',
            'personal' => 'Personal Leave',
            'emergency' => 'Emergency Leave',
            'other' => 'Other',
        ];

        return view('hr.attendance.view', compact('employees', 'attendances', 'approvedLeaves', 'approvedEmergencyLeaves', 'date', 'leaveTypes'));
    }

    /**
     * View monthly attendance - Show all employees with present/absent status for all days in a month
     */
    public function monthlyAttendance(Request $request)
    {
        // Check for view_attendance permission or hr permission (backward compatibility)
        $user = Auth::user();
        if (!$user || (!$user->hasPermission('view_attendance') && !$user->hasPermission('hr'))) {
            abort(403, 'You do not have permission to view attendance.');
        }

        // Get month from request or default to current month
        $monthInput = $request->input('month', Carbon::now('Asia/Kolkata')->format('Y-m'));
        $month = Carbon::createFromFormat('Y-m', $monthInput, 'Asia/Kolkata')->startOfMonth();
        $daysInMonth = $month->daysInMonth;

        // Fetch employees from 'employees' table (same logic as viewAttendance)
        $adminRoleIds = Role::whereIn('name', ['admin', 'Administrator'])->pluck('id')->toArray();
        $adminGroupIds = ['1', '2'];
        $allAdminIds = array_unique(array_merge($adminRoleIds, $adminGroupIds));
        
        $employees = Employee::approved()->active()
            ->with(['location', 'department', 'role'])
            ->where(function($query) use ($allAdminIds) {
                $query->whereNotIn('role_id', $allAdminIds)
                      ->orWhereNull('role_id');
            })
            ->whereDoesntHave('role', function($q) {
                $q->whereIn('name', ['admin', 'Administrator']);
            })
            ->orderBy('name')
            ->get();

        // Get all attendance records for the month
        $startDate = $month->copy()->startOfMonth();
        $endDate = $month->copy()->endOfMonth();
        
        $attendances = EmployeeDailyAttendance::whereBetween('date', [$startDate, $endDate])
            ->where('status', 'approved')
            ->get()
            ->groupBy('employee_id')
            ->map(function($employeeAttendances) {
                return $employeeAttendances->keyBy(function($attendance) {
                    return $attendance->date->format('d');
                });
            });

        // Get all approved leave applications for the month
        $approvedLeaves = LeaveApplication::where('status', 'approved')
            ->where(function($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                      ->orWhereBetween('end_date', [$startDate, $endDate])
                      ->orWhere(function($q) use ($startDate, $endDate) {
                          $q->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                      });
            })
            ->get()
            ->groupBy('employee_id');

        // Get all approved emergency leaves for the month
        $approvedEmergencyLeaves = EmployeeEmergencyLeave::where('status', 'approved')
            ->whereBetween('leave_date', [$startDate, $endDate])
            ->get()
            ->groupBy('employee_id')
            ->map(function($leaves) {
                return $leaves->keyBy(function($leave) {
                    return Carbon::parse($leave->leave_date)->format('d');
                });
            });

        // Leave types mapping
        $leaveTypes = [
            'medical' => 'Medical Leave',
            'casual' => 'Casual Leave',
            'sick' => 'Sick Leave',
            'personal' => 'Personal Leave',
            'emergency' => 'Emergency Leave',
            'other' => 'Other',
        ];

        // Get all holiday calendars for the month
        $holidayCalendars = HolidayCalendar::with('holiday')
            ->whereYear('holiday_date', $month->year)
            ->whereMonth('holiday_date', $month->month)
            ->get();

        // Get all individual holiday assignments for these employees and month
        $employeeHolidays = EmployeeHoliday::whereIn('employee_id', $employees->pluck('id'))
            ->whereIn('holiday_calendar_id', $holidayCalendars->pluck('id'))
            ->get()
            ->groupBy('employee_id');

        // Build a mapping of holidays per employee and day
        $holidaysMapping = [];
        foreach ($employees as $employee) {
            $holidaysMapping[$employee->id] = [];
            $assignedHolidayCalendarIds = $employeeHolidays->get($employee->id, collect())->pluck('holiday_calendar_id')->toArray();
            
            foreach ($holidayCalendars as $hc) {
                // A holiday applies if it's mandatory OR individually assigned
                if ($hc->is_mandatory || in_array($hc->id, $assignedHolidayCalendarIds)) {
                    $day = (int) $hc->holiday_date->format('j');
                    $holidaysMapping[$employee->id][$day] = $hc;
                }
            }
        }

        // Keep the original $holidays variable for backward compatibility or general use, 
        // but it will now represent ALL holidays in the month (master list for that month)
        $holidays = $holidayCalendars->keyBy(function($hc) {
            return $hc->holiday_date->format('j');
        });

        // Build attendance status for each employee for each day
        $attendanceData = [];
        foreach ($employees as $employee) {
            $employeeAttendances = $attendances->get($employee->id, collect());
            $employeeLeaves = $approvedLeaves->get($employee->id, collect());
            $employeeEmergencyLeaves = $approvedEmergencyLeaves->get($employee->id, collect());
            
            $attendanceData[$employee->id] = [];
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $currentDate = $month->copy()->day($day);
                $dayKey = str_pad($day, 2, '0', STR_PAD_LEFT);
                
                $attendance = $employeeAttendances->get($dayKey);
                
                // Check for leaves
                $hasLeave = false;
                $leaveType = null;
                
                // Check if attendance record is marked as leave
                if ($attendance && $attendance->is_leave) {
                    $hasLeave = true;
                    $leaveType = $attendance->leave_type ? ($leaveTypes[$attendance->leave_type] ?? ucfirst($attendance->leave_type)) : 'Leave';
                }
                
                // Check regular leaves
                if (!$hasLeave) {
                    foreach ($employeeLeaves as $leave) {
                        if ($currentDate->between($leave->start_date, $leave->end_date)) {
                            $hasLeave = true;
                            $leaveType = $leave->leave_type ? ($leaveTypes[$leave->leave_type] ?? ucfirst($leave->leave_type)) : 'Regular Leave';
                            break;
                        }
                    }
                }
                
                // Check emergency leaves
                if (!$hasLeave && $employeeEmergencyLeaves->has($dayKey)) {
                    $hasLeave = true;
                    $leaveType = 'Emergency Leave';
                }
                
                // Determine status
                $isPresent = $attendance && !$attendance->is_leave && $attendance->start_time && !$hasLeave;
                $isOnLeave = ($attendance && $attendance->is_leave) || $hasLeave;
                
                $attendanceData[$employee->id][$day] = [
                    'status' => $isPresent ? 'present' : ($isOnLeave ? 'leave' : 'absent'),
                    'leave_type' => $isOnLeave ? $leaveType : null,
                ];
            }
        }

        return view('hr.attendance.monthly', compact('employees', 'month', 'daysInMonth', 'attendanceData', 'leaveTypes', 'holidays', 'holidaysMapping'));
    }

    /**
     * View yearly attendance - Show all employees with present/absent status for all months in a year
     */
    public function yearlyAttendance(Request $request)
    {
        // Check for view_attendance permission or hr permission (backward compatibility)
        $user = Auth::user();
        if (!$user || (!$user->hasPermission('view_attendance') && !$user->hasPermission('hr'))) {
            abort(403, 'You do not have permission to view attendance.');
        }

        // Get year from request or default to current year
        $yearInput = $request->input('year', Carbon::now('Asia/Kolkata')->format('Y'));
        $year = (int) $yearInput;
        $startOfYear = Carbon::createFromDate($year, 1, 1, 'Asia/Kolkata')->startOfYear();
        $endOfYear = Carbon::createFromDate($year, 12, 31, 'Asia/Kolkata')->endOfYear();

        // Fetch employees from 'employees' table (same logic as viewAttendance)
        $adminRoleIds = Role::whereIn('name', ['admin', 'Administrator'])->pluck('id')->toArray();
        $adminGroupIds = ['1', '2'];
        $allAdminIds = array_unique(array_merge($adminRoleIds, $adminGroupIds));
        
        $employees = Employee::approved()->active()
            ->with(['location', 'department', 'role'])
            ->where(function($query) use ($allAdminIds) {
                $query->whereNotIn('role_id', $allAdminIds)
                      ->orWhereNull('role_id');
            })
            ->whereDoesntHave('role', function($q) {
                $q->whereIn('name', ['admin', 'Administrator']);
            })
            ->orderBy('name')
            ->get();

        // Get all attendance records for the year
        $attendances = EmployeeDailyAttendance::whereBetween('date', [$startOfYear, $endOfYear])
            ->where('status', 'approved')
            ->get()
            ->groupBy('employee_id')
            ->map(function($employeeAttendances) {
                return $employeeAttendances->groupBy(function($attendance) {
                    return Carbon::parse($attendance->date)->format('Y-m');
                })->map(function($monthAttendances) {
                    return $monthAttendances->keyBy(function($attendance) {
                        return $attendance->date->format('d');
                    });
                });
            });

        // Get all approved leave applications for the year
        $approvedLeaves = LeaveApplication::where('status', 'approved')
            ->where(function($query) use ($startOfYear, $endOfYear) {
                $query->whereBetween('start_date', [$startOfYear, $endOfYear])
                      ->orWhereBetween('end_date', [$startOfYear, $endOfYear])
                      ->orWhere(function($q) use ($startOfYear, $endOfYear) {
                          $q->where('start_date', '<=', $startOfYear)
                            ->where('end_date', '>=', $endOfYear);
                      });
            })
            ->get()
            ->groupBy('employee_id');

        // Get all approved emergency leaves for the year
        $approvedEmergencyLeaves = EmployeeEmergencyLeave::where('status', 'approved')
            ->whereBetween('leave_date', [$startOfYear, $endOfYear])
            ->get()
            ->groupBy('employee_id')
            ->map(function($leaves) {
                return $leaves->groupBy(function($leave) {
                    return Carbon::parse($leave->leave_date)->format('Y-m');
                })->map(function($monthLeaves) {
                    return $monthLeaves->keyBy(function($leave) {
                        return Carbon::parse($leave->leave_date)->format('d');
                    });
                });
            });

        // Leave types mapping
        $leaveTypes = [
            'medical' => 'Medical Leave',
            'casual' => 'Casual Leave',
            'sick' => 'Sick Leave',
            'personal' => 'Personal Leave',
            'emergency' => 'Emergency Leave',
            'other' => 'Other',
        ];

        // Build attendance status for each employee for each month
        $attendanceData = [];
        $months = [];
        
        for ($monthNum = 1; $monthNum <= 12; $monthNum++) {
            $month = Carbon::createFromDate($year, $monthNum, 1, 'Asia/Kolkata');
            $months[$monthNum] = $month;
            
            foreach ($employees as $employee) {
                if (!isset($attendanceData[$employee->id])) {
                    $attendanceData[$employee->id] = [];
                }
                
                $employeeAttendances = $attendances->get($employee->id, collect());
                $monthKey = $month->format('Y-m');
                $monthAttendances = $employeeAttendances->get($monthKey, collect());
                
                $employeeLeaves = $approvedLeaves->get($employee->id, collect());
                $employeeEmergencyLeaves = $approvedEmergencyLeaves->get($employee->id, collect());
                $monthEmergencyLeaves = $employeeEmergencyLeaves->get($monthKey, collect());
                
                $daysInMonth = $month->daysInMonth;
                $presentDays = 0;
                $leaveDays = 0;
                $absentDays = 0;
                
                for ($day = 1; $day <= $daysInMonth; $day++) {
                    $currentDate = $month->copy()->day($day);
                    $dayKey = str_pad($day, 2, '0', STR_PAD_LEFT);
                    
                    $attendance = $monthAttendances->get($dayKey);
                    
                    // Check for leaves
                    $hasLeave = false;
                    $leaveType = null;
                    
                    // Check if attendance record is marked as leave
                    if ($attendance && $attendance->is_leave) {
                        $hasLeave = true;
                        $leaveType = $attendance->leave_type ? ($leaveTypes[$attendance->leave_type] ?? ucfirst($attendance->leave_type)) : 'Leave';
                    }
                    
                    // Check regular leaves
                    if (!$hasLeave) {
                        foreach ($employeeLeaves as $leave) {
                            if ($currentDate->between($leave->start_date, $leave->end_date)) {
                                $hasLeave = true;
                                $leaveType = $leave->leave_type ? ($leaveTypes[$leave->leave_type] ?? ucfirst($leave->leave_type)) : 'Regular Leave';
                                break;
                            }
                        }
                    }
                    
                    // Check emergency leaves
                    if (!$hasLeave && $monthEmergencyLeaves->has($dayKey)) {
                        $hasLeave = true;
                        $leaveType = 'Emergency Leave';
                    }
                    
                    // Determine status (Sundays count as present)
                    $isSunday = $currentDate->dayOfWeek === 0;
                    $isPresent = $isSunday || ($attendance && !$attendance->is_leave && $attendance->start_time && !$hasLeave);
                    $isOnLeave = ($attendance && $attendance->is_leave) || $hasLeave;
                    
                    if ($isPresent) {
                        $presentDays++;
                    } elseif ($isOnLeave) {
                        $leaveDays++;
                    } else {
                        $absentDays++;
                    }
                }
                
                $attendanceData[$employee->id][$monthNum] = [
                    'present' => $presentDays,
                    'leave' => $leaveDays,
                    'absent' => $absentDays,
                    'total' => $daysInMonth,
                ];
            }
        }

        return view('hr.attendance.yearly', compact('employees', 'year', 'months', 'attendanceData', 'leaveTypes'));
    }

    /**
     * Show bulk attendance management page
     */
    public function bulkIndex()
    {
        $this->ensureHrAccess();

        // Get all locations
        $locations = Location::orderBy('name')->get();
        
        return view('hr.attendance.bulk', compact('locations'));
    }

    private function ensureHrAccess(): void
    {
        $user = Auth::user();
        if (!$user || !$user->hasPermission('hr')) {
            abort(403, 'You do not have permission to access HR functions.');
        }
    }

    /**
     * Get employees by location (for bulk attendance modal)
     */
    public function getEmployeesByLocation(Request $request)
    {
        $this->ensureHrAccess();

        $locationId = $request->input('location_id');
        
        if (!$locationId) {
            return response()->json([]);
        }

        // Get all approved and active employees for this location
        $employees = Employee::approved()
            ->active()
            ->forLocation($locationId)
            ->orderBy('name')
            ->get(['id', 'employee_id', 'name', 'location_id']);

        return response()->json($employees);
    }

    /**
     * Get today's attendance status for multiple employees
     */
    public function getTodayAttendanceStatus(Request $request)
    {
        // Allow HR, managers, or employees viewing their own attendance
        $user = Auth::user();
        $isHR = $user && $user->hasPermission('hr');
        
        // Check if user is a manager - same logic as daily() method
        $isManager = false;
        if ($user) {
            // Check if user has any manager assignments (where they are the manager)
            $isManager = ManagerAssignment::where('manager_id', $user->id)
                ->whereNull('unassigned_at')
                ->exists();
        }
        
        // Get current employee (logged-in user's employee record)
        $currentEmployee = Employee::where('user_id', $user->id)->first();
        
        $employeeIds = $request->input('employee_ids');
        $date = $request->input('date', Carbon::today('Asia/Kolkata')->format('Y-m-d'));

        if (!$employeeIds) {
            return response()->json([]);
        }

        $employeeIdsArray = is_array($employeeIds) ? $employeeIds : explode(',', $employeeIds);
        
        // If not HR and not manager, check if user is viewing their own attendance only
        if (!$isHR && !$isManager) {
            // Regular employee can only view their own attendance
            if (!$currentEmployee) {
                abort(403, 'You do not have permission to view attendance status.');
            }
            
            // Check if all requested employee IDs belong to the current user
            $requestedEmployeeIds = array_map('intval', $employeeIdsArray);
            if (!in_array($currentEmployee->id, $requestedEmployeeIds) || count($requestedEmployeeIds) > 1) {
                abort(403, 'You can only view your own attendance status.');
            }
        } else if ($isManager && !$isHR) {
            // Manager can view their own attendance and their managed employees' attendance
            if ($currentEmployee) {
                $managedUserIds = ManagerAssignment::where('manager_id', $user->id)
                    ->whereNull('unassigned_at')
                    ->pluck('employee_id')
                    ->unique()
                    ->toArray();
                
                // Add manager's own user_id to allowed list
                $managedUserIds[] = $user->id;
                
                $selectedEmployees = Employee::whereIn('id', $employeeIdsArray)->get();
                foreach ($selectedEmployees as $selectedEmployee) {
                    // Check if employee is managed by this manager OR is the manager themselves
                    if (!in_array($selectedEmployee->user_id, $managedUserIds)) {
                        abort(403, "You do not have permission to view attendance status for {$selectedEmployee->name}.");
                    }
                }
            }
        }
        
        $attendances = EmployeeDailyAttendance::whereIn('employee_id', $employeeIdsArray)
            ->where('date', $date)
            ->get()
            ->keyBy('employee_id');

        $result = [];
        foreach ($employeeIdsArray as $employeeId) {
            $attendance = $attendances->get($employeeId);
            if ($attendance) {
                $result[$employeeId] = [
                    'start_time' => $attendance->start_time,
                    'end_time' => $attendance->end_time,
                    'status' => $attendance->status,
                ];
            } else {
                $result[$employeeId] = [
                    'start_time' => null,
                    'end_time' => null,
                    'status' => null,
                ];
            }
        }

        return response()->json($result);
    }

    /**
     * Bulk start attendance for multiple employees
     */
    public function bulkStartAttendance(Request $request)
    {
        try {
            // Allow HR or managers
            $user = Auth::user();
            $isHR = $user && $user->hasPermission('hr');
            
            // Check if user is a manager - same logic as daily() method
            $isManager = false;
            if ($user) {
                // Check if user has any manager assignments (where they are the manager)
                $isManager = ManagerAssignment::where('manager_id', $user->id)
                    ->whereNull('unassigned_at')
                    ->exists();
            }
            
            if (!$isHR && !$isManager) {
                abort(403, 'You do not have permission to mark attendance for multiple employees.');
            }

            $data = $request->validate([
                'employee_ids' => ['required', 'array'],
                'employee_ids.*' => ['required', 'integer', 'exists:employees,id'],
                'latitude' => ['nullable', 'numeric'],
                'longitude' => ['nullable', 'numeric'],
                'sub_location_id' => ['nullable', 'integer', 'exists:sub_locations,id'],
            ]);

            $employeeIds = $data['employee_ids'];
            
            // If manager, verify they can manage all selected employees
            if ($isManager && !$isHR) {
                // ManagerAssignment.employee_id stores user_id of the managed employee
                $managedUserIds = ManagerAssignment::where('manager_id', $user->id)
                    ->whereNull('unassigned_at')
                    ->pluck('employee_id')
                    ->unique()
                    ->toArray();
                
                // Add manager's own user_id to allowed list (manager can mark their own attendance)
                $managedUserIds[] = $user->id;
                
                $selectedEmployees = Employee::whereIn('id', $employeeIds)->get();
                foreach ($selectedEmployees as $selectedEmployee) {
                    // Check if employee is managed by this manager OR is the manager themselves
                    if (!in_array($selectedEmployee->user_id, $managedUserIds)) {
                        abort(403, "You do not have permission to mark attendance for {$selectedEmployee->name}.");
                    }
                }
            }
            
            // Validate geolocation if provided
            $latitude = $data['latitude'] ?? null;
            $longitude = $data['longitude'] ?? null;
            $subLocationId = $data['sub_location_id'] ?? null;
            
            if ($latitude && $longitude) {
                $officeLat = null;
                $officeLng = null;
                $range = 300; // Default range
                
                // If sub_location_id is provided, use sub-location's geofence settings
                if ($subLocationId) {
                    $subLocation = SubLocation::find($subLocationId);
                    if ($subLocation && $subLocation->latitude && $subLocation->longitude) {
                        $officeLat = $subLocation->latitude;
                        $officeLng = $subLocation->longitude;
                        $range = $subLocation->geofence_range ?? 300;
                    }
                }
                
                // If sub-location not found or not provided, fallback to current employee's assignment location
                if (!$officeLat || !$officeLng) {
                    if ($currentEmployee) {
                        $assignment = Assignment::where('employee_id', $currentEmployee->user_id)
                            ->whereNull('unassigned_at')
                            ->with('location')
                            ->first();
                        
                        if ($assignment && $assignment->location) {
                            $officeLocation = $assignment->location;
                            $officeLat = $officeLocation->latitude;
                            $officeLng = $officeLocation->longitude;
                            $range = $officeLocation->geofence_range ?? 300;
                        }
                    }
                }
                
                if ($officeLat && $officeLng) {
                    // Calculate distance using Haversine formula
                    $distance = $this->calculateDistance($officeLat, $officeLng, $latitude, $longitude);
                    
                    if ($distance > $range) {
                        return response()->json([
                            'success' => false,
                            'error' => "You are " . round($distance) . " meters away from the office. Please be within {$range} meters to mark attendance."
                        ], 400);
                    }
                }
            }
            
            $today = Carbon::today('Asia/Kolkata');
            $now = Carbon::now('Asia/Kolkata');
            
            $successCount = 0;
            $errors = [];

            foreach ($employeeIds as $employeeId) {
                try {
                    $employee = Employee::findOrFail($employeeId);

                    // Check if employee has approved emergency leave for today
                    $approvedEmergencyLeave = EmployeeEmergencyLeave::where('employee_id', $employee->id)
                        ->where('leave_date', $today)
                        ->where('status', 'approved')
                        ->first();

                    if ($approvedEmergencyLeave) {
                        $errors[] = "{$employee->name}: Cannot mark present. Emergency leave approved for today.";
                        continue;
                    }

                    // Check if employee has approved regular leave for today
                    $approvedLeave = LeaveApplication::where('employee_id', $employee->id)
                        ->where('status', 'approved')
                        ->where('start_date', '<=', $today)
                        ->where('end_date', '>=', $today)
                        ->first();

                    if ($approvedLeave) {
                        $errors[] = "{$employee->name}: Cannot mark present. On approved leave.";
                        continue;
                    }

                    // Check if leave exists for today (old format - for backward compatibility)
                    $existingLeave = EmployeeDailyAttendance::where('employee_id', $employee->id)
                        ->where('date', $today)
                        ->where('is_leave', true)
                        ->first();

                    if ($existingLeave) {
                        $errors[] = "{$employee->name}: Cannot mark present. Leave has already been applied for today.";
                        continue;
                    }

                    // Check if attendance already started
                    $existing = EmployeeDailyAttendance::where('employee_id', $employee->id)
                        ->where('date', $today)
                        ->first();

                    if ($existing && $existing->start_time) {
                        if ($existing->end_time) {
                            $errors[] = "{$employee->name}: Attendance already completed for today.";
                        } else {
                            $errors[] = "{$employee->name}: Attendance already started for today.";
                        }
                        continue;
                    }

                    // Start attendance
                    EmployeeDailyAttendance::updateOrCreate(
                        [
                            'employee_id' => $employee->id,
                            'date' => $today,
                        ],
                        [
                            'start_time' => $now->format('H:i:s'),
                            'status' => 'pending',
                            'start_latitude' => $latitude,
                            'start_longitude' => $longitude,
                        ]
                    );

                    $successCount++;
                } catch (\Exception $e) {
                    $errors[] = "{$employee->name}: " . $e->getMessage();
                    Log::error("Bulk start attendance error for employee {$employeeId}: " . $e->getMessage());
                }
            }

            if ($successCount > 0) {
                return response()->json([
                    'success' => true,
                    'count' => $successCount,
                    'message' => "Attendance started for {$successCount} employee(s).",
                    'errors' => $errors,
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'error' => 'Failed to start attendance for any employee. ' . implode(' ', $errors),
                    'errors' => $errors,
                ], 400);
            }
        } catch (\Exception $e) {
            Log::error('Bulk start attendance error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk stop attendance for multiple employees
     */
    public function bulkStopAttendance(Request $request)
    {
        try {
            // Allow HR or managers
            $user = Auth::user();
            $isHR = $user && $user->hasPermission('hr');
            
            // Check if user is a manager - same logic as daily() method
            $isManager = false;
            if ($user) {
                // Check if user has any manager assignments (where they are the manager)
                $isManager = ManagerAssignment::where('manager_id', $user->id)
                    ->whereNull('unassigned_at')
                    ->exists();
            }
            
            if (!$isHR && !$isManager) {
                abort(403, 'You do not have permission to mark attendance for multiple employees.');
            }

            $data = $request->validate([
                'employee_ids' => ['required', 'array'],
                'employee_ids.*' => ['required', 'integer', 'exists:employees,id'],
                'latitude' => ['nullable', 'numeric'],
                'longitude' => ['nullable', 'numeric'],
                'sub_location_id' => ['nullable', 'integer', 'exists:sub_locations,id'],
            ]);

            $employeeIds = $data['employee_ids'];
            
            // If manager, verify they can manage all selected employees
            if ($isManager && !$isHR) {
                // ManagerAssignment.employee_id stores user_id of the managed employee
                $managedUserIds = ManagerAssignment::where('manager_id', $user->id)
                    ->whereNull('unassigned_at')
                    ->pluck('employee_id')
                    ->unique()
                    ->toArray();
                
                // Add manager's own user_id to allowed list (manager can mark their own attendance)
                $managedUserIds[] = $user->id;
                
                $selectedEmployees = Employee::whereIn('id', $employeeIds)->get();
                foreach ($selectedEmployees as $selectedEmployee) {
                    // Check if employee is managed by this manager OR is the manager themselves
                    if (!in_array($selectedEmployee->user_id, $managedUserIds)) {
                        abort(403, "You do not have permission to mark attendance for {$selectedEmployee->name}.");
                    }
                }
            }
            
            // Validate geolocation if provided
            $latitude = $data['latitude'] ?? null;
            $longitude = $data['longitude'] ?? null;
            $subLocationId = $data['sub_location_id'] ?? null;
            
            if ($latitude && $longitude) {
                $officeLat = null;
                $officeLng = null;
                $range = 300; // Default range
                
                // If sub_location_id is provided, use sub-location's geofence settings
                if ($subLocationId) {
                    $subLocation = SubLocation::find($subLocationId);
                    if ($subLocation && $subLocation->latitude && $subLocation->longitude) {
                        $officeLat = $subLocation->latitude;
                        $officeLng = $subLocation->longitude;
                        $range = $subLocation->geofence_range ?? 300;
                    }
                }
                
                // If sub-location not found or not provided, fallback to current employee's assignment location
                if (!$officeLat || !$officeLng) {
                    if ($currentEmployee) {
                        $assignment = Assignment::where('employee_id', $currentEmployee->user_id)
                            ->whereNull('unassigned_at')
                            ->with('location')
                            ->first();
                        
                        if ($assignment && $assignment->location) {
                            $officeLocation = $assignment->location;
                            $officeLat = $officeLocation->latitude;
                            $officeLng = $officeLocation->longitude;
                            $range = $officeLocation->geofence_range ?? 300;
                        }
                    }
                }
                
                if ($officeLat && $officeLng) {
                    // Calculate distance using Haversine formula
                    $distance = $this->calculateDistance($officeLat, $officeLng, $latitude, $longitude);
                    
                    if ($distance > $range) {
                        return response()->json([
                            'success' => false,
                            'error' => "You are " . round($distance) . " meters away from the office. Please be within {$range} meters to stop attendance."
                        ], 400);
                    }
                }
            }
            
            $today = Carbon::today('Asia/Kolkata');
            $now = Carbon::now('Asia/Kolkata');
            
            $successCount = 0;
            $errors = [];
            $employeeName = null;
            $otCalculatedCount = 0;
            
            foreach ($employeeIds as $employeeId) {
                try {
                    $employee = Employee::findOrFail($employeeId);
                    $employeeName = $employee->name;

                    $attendance = EmployeeDailyAttendance::where('employee_id', $employee->id)
                        ->where('date', $today)
                        ->first();

                    if (!$attendance || !$attendance->start_time) {
                        $errors[] = "{$employee->name}: Please start attendance first.";
                        continue;
                    }

                    if ($attendance->end_time) {
                        $errors[] = "{$employee->name}: Attendance already stopped for today.";
                        continue;
                    }

                    // Stop attendance
                    $attendance->update([
                        'end_time' => $now->format('H:i:s'),
                        'end_latitude' => $latitude,
                        'end_longitude' => $longitude,
                    ]);

                    // Update monthly attendance summary
                    $this->updateMonthlyAttendance($attendance);

                    // Get employee's salary for today to check OT applicability
                    $salaryForDate = $employee->getSalaryForDate($today);
                    $isOtApplicable = null;
                    if ($salaryForDate) {
                        $isOtApplicable = (bool) $salaryForDate->ot_applicable;
                    }
                    
                    \Log::info('Bulk Stop - OT Applicability Check', [
                        'employee_id' => $employee->id,
                        'salary_found' => $salaryForDate ? true : false,
                        'ot_applicable' => $isOtApplicable
                    ]);
                    
                    // Calculate OT based on shift timing (same logic as stopAttendance)
                    $activeShift = $employee->getActiveShiftForDate($today);
                    
                    if ($activeShift) {
                        try {
                            // Parse shift start time
                            $shiftStartTimeStr = (string) $activeShift->start_time;
                            
                            // Remove any date part if present
                            if (strpos($shiftStartTimeStr, ' ') !== false) {
                                $shiftStartTimeStr = explode(' ', $shiftStartTimeStr)[1];
                            }
                            
                            // Ensure we have H:i:s format
                            $timeParts = explode(':', $shiftStartTimeStr);
                            if (count($timeParts) == 2) {
                                $shiftStartTimeStr = $shiftStartTimeStr . ':00';
                            }
                            
                            // Create shift start datetime for today
                            $shiftStartDateTime = Carbon::createFromFormat('Y-m-d H:i:s', 
                                $today->format('Y-m-d') . ' ' . $shiftStartTimeStr, 
                                'Asia/Kolkata'
                            );
                            
                            // Ensure total_working_hours is properly converted to float
                            $workingHoursRaw = $activeShift->total_working_hours;
                            $workingHours = is_numeric($workingHoursRaw) 
                                ? (float) $workingHoursRaw 
                                : floatval(str_replace(',', '', (string) $workingHoursRaw));
                            
                            // Get rest hours (default to 0 if not set) - used only for amount calculation
                            $restHoursRaw = $activeShift->rest_hours ?? 0;
                            $restHours = is_numeric($restHoursRaw) 
                                ? (float) $restHoursRaw 
                                : floatval(str_replace(',', '', (string) $restHoursRaw));
                            
                            // Calculate actual working hours (total - rest) - used only for amount calculation
                            $actualWorkingHours = $workingHours - $restHours;
                            
                            // Ensure actual working hours is positive, otherwise log warning
                            if ($actualWorkingHours <= 0) {
                                \Log::warning('Bulk Stop - Invalid Actual Working Hours Calculated', [
                                    'employee_id' => $employee->id,
                                    'total_working_hours' => $workingHours,
                                    'rest_hours' => $restHours,
                                    'actual_working_hours' => $actualWorkingHours,
                                    'warning' => 'actual_working_hours is zero or negative. OT amount calculation may fail.'
                                ]);
                            }
                            
                            // Double check - if still not numeric or invalid, log and skip OT calculation
                            if (!is_numeric($workingHours) || $workingHours <= 0) {
                                \Log::error('Invalid working hours value in bulkStopAttendance', [
                                    'employee_id' => $employee->id,
                                    'total_working_hours' => $workingHoursRaw,
                                    'rest_hours' => $restHoursRaw,
                                    'actual_working_hours' => $actualWorkingHours,
                                    'type' => gettype($workingHoursRaw),
                                    'converted' => $workingHours
                                ]);
                                continue;
                            }
                            
                            \Log::info('Working Hours Calculation in bulkStopAttendance', [
                                'employee_id' => $employee->id,
                                'total_working_hours' => $workingHoursRaw,
                                'rest_hours' => $restHoursRaw,
                                'actual_working_hours' => $actualWorkingHours,
                                'actual_working_hours_type' => gettype($actualWorkingHours),
                                'converted_float' => $workingHours,
                                'type' => gettype($workingHoursRaw),
                                'shift_start' => $shiftStartDateTime->format('Y-m-d H:i:s')
                            ]);
                            
                            // OT starts after TOTAL working hours end (not actual working hours)
                            // This is when OT calculation should start
                            $workingHoursEnd = $shiftStartDateTime->copy()->addHours((float) $workingHours);
                            
                            // Get attendance start time
                            $attendanceStartTime = null;
                            if ($attendance && $attendance->start_time) {
                                $attendanceStartTime = Carbon::createFromFormat('Y-m-d H:i:s', 
                                    $today->format('Y-m-d') . ' ' . $attendance->start_time, 
                                    'Asia/Kolkata'
                                );
                            }
                            
                            \Log::info('Bulk Stop - OT Calculation Debug', [
                                'employee_id' => $employee->id,
                                'shift_start' => $shiftStartDateTime->format('Y-m-d H:i:s'),
                                'working_hours' => $workingHours,
                                'working_hours_end' => $workingHoursEnd->format('Y-m-d H:i:s'),
                                'attendance_start' => $attendanceStartTime ? $attendanceStartTime->format('Y-m-d H:i:s') : 'NULL',
                                'stop_time' => $now->format('Y-m-d H:i:s'),
                                'is_after' => $now->gt($workingHoursEnd)
                            ]);
                            
                            // If stop time is after working hours end, calculate OT
                            if ($now->gt($workingHoursEnd)) {
                                // OT should always be calculated as: stop_time - working_hours_end
                                // This ensures OT is only the time worked AFTER working hours end, not the full duration
                                    $otSeconds = $now->timestamp - $workingHoursEnd->timestamp;
                                
                                \Log::info('Bulk Stop - OT Calculation - Correct Method', [
                                        'employee_id' => $employee->id,
                                        'working_hours_end' => $workingHoursEnd->format('Y-m-d H:i:s'),
                                        'stop_time' => $now->format('Y-m-d H:i:s'),
                                    'ot_seconds' => $otSeconds,
                                    'attendance_start' => $attendanceStartTime ? $attendanceStartTime->format('Y-m-d H:i:s') : 'NULL',
                                    'note' => 'OT = stop_time - working_hours_end (only time after working hours, not full duration)'
                                    ]);
                                
                                $otMinutes = $otSeconds / 60;
                                $otHoursRaw = $otMinutes / 60;
                                
                                // Get OT settings
                                $otSettings = OtSetting::getSettings();
                                $variableTimeMinutes = $otSettings->variable_time_minutes ?? 0;
                                $variableTimeHours = $variableTimeMinutes / 60;
                                
                                // Apply variable time threshold: if OT <= variable time, don't calculate OT
                                $otHours = 0;
                                if ($otHoursRaw > $variableTimeHours) {
                                    // If OT is above threshold, use full OT time
                                    $otHours = round($otHoursRaw, 2);
                                }
                                
                                \Log::info('Bulk Stop - OT Hours Calculated', [
                                    'employee_id' => $employee->id,
                                    'employee_name' => $employee->name,
                                    'working_hours_end' => $workingHoursEnd->format('Y-m-d H:i:s'),
                                    'working_hours_end_timestamp' => $workingHoursEnd->timestamp,
                                    'stop_time' => $now->format('Y-m-d H:i:s'),
                                    'stop_time_timestamp' => $now->timestamp,
                                    'ot_seconds' => $otSeconds,
                                    'ot_minutes' => $otMinutes,
                                    'ot_hours_raw' => $otHoursRaw,
                                    'variable_time_minutes' => $variableTimeMinutes,
                                    'variable_time_hours' => $variableTimeHours,
                                    'ot_hours_final' => $otHours,
                                    'ot_hours_check' => $otHours > 0
                                ]);
                                
                                // If OT hours > 0 (after variable time check) and OT is applicable, store in database
                                if ($otHours > 0 && $isOtApplicable === true) {
                                    try {
                                        $existingOt = EmployeeOvertime::where('employee_id', $employee->id)
                                            ->where('ot_date', $today->format('Y-m-d'))
                                            ->first();
                                        
                                        \Log::info('Bulk Stop - Checking Existing OT', [
                                            'employee_id' => $employee->id,
                                            'ot_date' => $today->format('Y-m-d'),
                                            'existing_ot_found' => $existingOt ? true : false,
                                            'existing_ot_id' => $existingOt->id ?? null,
                                            'ot_applicable' => $isOtApplicable
                                        ]);
                                        
                                        if (!$existingOt) {
                                            // Calculate OT rate and amount
                                            $otRate = null;
                                            $otAmount = null;
                                            
                                            // ALWAYS calculate from employee salary using ACTUAL working hours (total - rest)
                                            // The auto_calculate_rate setting is for reference only, actual calculation uses employee salary
                                            // First try to get total_amount from EmployeeSalary (employee_salary_histories)
                                            $salaryForDate = $employee->getSalaryForDate($today);
                                            $totalSalary = null;
                                            
                                            if ($salaryForDate) {
                                                // Priority: total_amount from salary history
                                                // Explicitly convert to float and check for null/empty
                                                $totalSalaryRaw = $salaryForDate->total_amount;
                                                $totalSalary = null;
                                                
                                                // Check if total_amount exists and is valid
                                                if ($totalSalaryRaw !== null && $totalSalaryRaw !== '' && $totalSalaryRaw > 0) {
                                                    $totalSalary = (float) $totalSalaryRaw;
                                                } else {
                                                    // If total_amount is null or 0, use amount from salary history
                                                    $amountRaw = $salaryForDate->amount;
                                                    if ($amountRaw !== null && $amountRaw !== '' && $amountRaw > 0) {
                                                        $totalSalary = (float) $amountRaw;
                                                    }
                                                }
                                            }
                                            
                                            // If still no salary from history, use Employee model's salary field
                                            if (!$totalSalary || $totalSalary <= 0) {
                                                $employeeSalaryRaw = $employee->salary ?? null;
                                                if ($employeeSalaryRaw !== null && $employeeSalaryRaw !== '' && $employeeSalaryRaw > 0) {
                                                    $totalSalary = (float) $employeeSalaryRaw;
                                                } else {
                                                    $totalSalary = 0;
                                                }
                                            }
                                            
                                            // Final validation - ensure totalSalary is a valid positive number
                                            $totalSalary = (float) $totalSalary;
                                            
                                            \Log::info('Bulk Stop - OT Amount Calculation - Pre-check', [
                                                    'employee_id' => $employee->id,
                                                    'employee_name' => $employee->name,
                                                    'salary_for_date_exists' => $salaryForDate ? true : false,
                                                    'salary_history_total_amount_raw' => $salaryForDate->total_amount ?? null,
                                                    'salary_history_total_amount_type' => $salaryForDate ? gettype($salaryForDate->total_amount) : null,
                                                    'salary_history_amount_raw' => $salaryForDate->amount ?? null,
                                                    'salary_history_amount_type' => $salaryForDate ? gettype($salaryForDate->amount) : null,
                                                    'employee_salary_field_raw' => $employee->salary ?? null,
                                                    'employee_salary_field_type' => gettype($employee->salary ?? null),
                                                    'total_salary_final' => $totalSalary,
                                                    'total_salary_final_type' => gettype($totalSalary),
                                                    'actual_working_hours' => $actualWorkingHours,
                                                    'ot_hours' => $otHours,
                                                    'total_salary_check' => $totalSalary > 0,
                                                    'actual_working_hours_check' => $actualWorkingHours > 0,
                                                    'note' => 'total_amount from employee_salary_histories table should be used for calculation'
                                            ]);
                                            
                                            if ($totalSalary > 0 && $actualWorkingHours > 0) {
                                                // Use actual working hours (total - rest) for monthly hours calculation
                                                // Monthly hours = actual working hours per day × 30 days
                                                $monthlyHours = $actualWorkingHours * 30;
                                                
                                                // Hourly rate = monthly salary / monthly hours
                                                $hourlyRate = $totalSalary / $monthlyHours;
                                                
                                                // OT rate = hourly rate × 1.5
                                                $otRate = $hourlyRate * 1.5;
                                                
                                                // OT amount = OT hours × OT rate
                                                // Ensure otHours is in hours (not minutes)
                                                $otAmount = round($otHours * $otRate, 2);
                                                
                                                \Log::info('Bulk Stop - OT Amount Calculation Details', [
                                                    'employee_id' => $employee->id,
                                                    'total_salary' => $totalSalary,
                                                    'actual_working_hours' => $actualWorkingHours,
                                                    'monthly_hours' => $monthlyHours,
                                                    'hourly_rate' => $hourlyRate,
                                                    'ot_rate' => $otRate,
                                                    'ot_hours' => $otHours,
                                                    'ot_amount' => $otAmount,
                                                    'calculation' => "({$totalSalary} / {$monthlyHours}) * 1.5 * {$otHours} = {$otAmount}",
                                                    'step_by_step' => [
                                                        'step1_monthly_hours' => "{$actualWorkingHours} × 30 = {$monthlyHours}",
                                                        'step2_hourly_rate' => "{$totalSalary} / {$monthlyHours} = {$hourlyRate}",
                                                        'step3_ot_rate' => "{$hourlyRate} × 1.5 = {$otRate}",
                                                        'step4_ot_amount' => "{$otHours} × {$otRate} = {$otAmount}"
                                                    ]
                                                ]);
                                            } else {
                                                \Log::warning('Bulk Stop - OT Amount Calculation Failed - Invalid Values', [
                                                    'employee_id' => $employee->id,
                                                    'total_salary' => $totalSalary,
                                                    'actual_working_hours' => $actualWorkingHours,
                                                    'ot_hours' => $otHours,
                                                    'reason' => $totalSalary <= 0 ? 'total_salary is zero or negative' : 'actual_working_hours is zero or negative'
                                                ]);
                                            }
                                            
                                            $description = 'Auto-calculated from attendance (Shift: ' . $activeShift->shift_name . ', Working hours end: ' . $workingHoursEnd->format('h:i A') . ')';
                                            if ($variableTimeMinutes > 0) {
                                                $description .= ' | Variable time: ' . $variableTimeMinutes . ' min';
                                            }
                                            
                                            $otEntry = EmployeeOvertime::create([
                                                'employee_id' => $employee->id,
                                                'ot_date' => $today->format('Y-m-d'),
                                                'hours' => $otHours,
                                                'rate' => $otRate,
                                                'amount' => $otAmount,
                                                'description' => $description,
                                                'created_by' => Auth::id(),
                                                'manager_approved' => false,
                                                'is_approved' => false,
                                            ]);
                                            \Log::info('Bulk Stop - OT Entry Created Successfully', [
                                                'employee_id' => $employee->id,
                                                'employee_name' => $employee->name,
                                                'ot_entry_id' => $otEntry->id,
                                                'ot_hours' => $otHours,
                                                'ot_rate' => $otRate,
                                                'ot_amount' => $otAmount,
                                                'ot_date' => $today->format('Y-m-d'),
                                                'created_at' => $otEntry->created_at,
                                                'ot_applicable' => $isOtApplicable,
                                                'using_auto_rate' => $otSettings->auto_calculate_rate ? true : false
                                            ]);
                                            
                                            // Verify entry was saved
                                            $verifyEntry = EmployeeOvertime::find($otEntry->id);
                                            if ($verifyEntry) {
                                                \Log::info('Bulk Stop - OT Entry Verified in Database', [
                                                    'ot_entry_id' => $verifyEntry->id,
                                                    'hours' => $verifyEntry->hours
                                                ]);
                                            } else {
                                                \Log::error('Bulk Stop - OT Entry NOT Found After Creation', [
                                                    'ot_entry_id' => $otEntry->id
                                                ]);
                                            }
                                            
                                            $otCalculatedCount++;
                                        } else {
                                            // Update existing OT entry if it's auto-calculated
                                            if (strpos($existingOt->description ?? '', 'Auto-calculated') !== false || $existingOt->rate === null) {
                                                // Recalculate OT rate and amount
                                                $otRate = null;
                                                $otAmount = null;
                                                
                                                // ALWAYS calculate from employee salary using ACTUAL working hours (total - rest)
                                                // The auto_calculate_rate setting is for reference only, actual calculation uses employee salary
                                                $salaryForDate = $employee->getSalaryForDate($today);
                                                $totalSalary = null;
                                                
                                                if ($salaryForDate) {
                                                    // Priority: total_amount from salary history
                                                    $totalSalaryRaw = $salaryForDate->total_amount;
                                                    if ($totalSalaryRaw !== null && $totalSalaryRaw !== '' && $totalSalaryRaw > 0) {
                                                        $totalSalary = (float) $totalSalaryRaw;
                                                    } else {
                                                        $amountRaw = $salaryForDate->amount;
                                                        if ($amountRaw !== null && $amountRaw !== '' && $amountRaw > 0) {
                                                            $totalSalary = (float) $amountRaw;
                                                        }
                                                    }
                                                }
                                                
                                                if (!$totalSalary || $totalSalary <= 0) {
                                                    $employeeSalaryRaw = $employee->salary ?? null;
                                                    if ($employeeSalaryRaw !== null && $employeeSalaryRaw !== '' && $employeeSalaryRaw > 0) {
                                                        $totalSalary = (float) $employeeSalaryRaw;
                                                    } else {
                                                        $totalSalary = 0;
                                                    }
                                                }
                                                
                                                $totalSalary = (float) $totalSalary;
                                                
                                                if ($totalSalary > 0 && $actualWorkingHours > 0) {
                                                    // Use actual working hours (total - rest) for monthly hours calculation
                                                    $monthlyHours = $actualWorkingHours * 30;
                                                    $hourlyRate = $totalSalary / $monthlyHours;
                                                    $otRate = $hourlyRate * 1.5;
                                                    $otAmount = round($otHours * $otRate, 2);
                                                }
                                                
                                                $description = 'Auto-calculated from attendance (Shift: ' . $activeShift->shift_name . ', Working hours end: ' . $workingHoursEnd->format('h:i A') . ')';
                                                if ($variableTimeMinutes > 0) {
                                                    $description .= ' | Variable time: ' . $variableTimeMinutes . ' min';
                                                }
                                                
                                                $existingOt->update([
                                                    'hours' => $otHours,
                                                    'rate' => $otRate,
                                                    'amount' => $otAmount,
                                                    'description' => $description,
                                                ]);
                                                \Log::info('Bulk Stop - OT Entry Updated Successfully', [
                                                    'employee_id' => $employee->id,
                                                    'employee_name' => $employee->name,
                                                    'ot_entry_id' => $existingOt->id,
                                                    'ot_hours' => $otHours,
                                                    'ot_rate' => $otRate,
                                                    'ot_amount' => $otAmount,
                                                    'updated_at' => $existingOt->updated_at
                                                ]);
                                                $otCalculatedCount++;
                                            } else {
                                                \Log::info('Bulk Stop - OT Entry Not Updated (Manual Entry)', [
                                                    'employee_id' => $employee->id,
                                                    'ot_entry_id' => $existingOt->id,
                                                    'description' => $existingOt->description
                                                ]);
                                            }
                                        }
                                    } catch (\Exception $otException) {
                                        \Log::error('Bulk Stop - OT Entry Creation Failed', [
                                            'employee_id' => $employee->id,
                                            'employee_name' => $employee->name,
                                            'error' => $otException->getMessage(),
                                            'trace' => $otException->getTraceAsString()
                                        ]);
                                    }
                                } else if ($otHours > 0 && $isOtApplicable !== true) {
                                    \Log::info('Bulk Stop - OT Not Stored - OT Not Applicable', [
                                        'employee_id' => $employee->id,
                                        'employee_name' => $employee->name,
                                        'ot_hours' => $otHours,
                                        'ot_applicable' => $isOtApplicable,
                                        'reason' => 'OT calculated but not applicable for this employee'
                                    ]);
                                } else {
                                    \Log::info('Bulk Stop - OT Hours is 0 or negative', [
                                        'employee_id' => $employee->id,
                                        'ot_hours' => $otHours
                                    ]);
                                }
                            } else {
                                \Log::info('Bulk Stop - Stop time is before working hours end', [
                                    'employee_id' => $employee->id,
                                    'stop_time' => $now->format('Y-m-d H:i:s'),
                                    'working_hours_end' => $workingHoursEnd->format('Y-m-d H:i:s')
                                ]);
                            }
                        } catch (\Exception $e) {
                            Log::error("Bulk stop OT calculation error for employee {$employeeId}: " . $e->getMessage());
                        }
                    }

                    $successCount++;
                } catch (\Exception $e) {
                    $errors[] = "{$employee->name}: " . $e->getMessage();
                    Log::error("Bulk stop attendance error for employee {$employeeId}: " . $e->getMessage());
                }
            }

            if ($successCount > 0) {
                \Log::info('Bulk Stop - Final Summary', [
                    'success_count' => $successCount,
                    'ot_calculated_count' => $otCalculatedCount,
                    'total_employees' => count($employeeIds)
                ]);
                
                return response()->json([
                    'success' => true,
                    'count' => $successCount,
                    'employee_name' => $employeeName,
                    'message' => "Attendance stopped for {$successCount} employee(s)." . ($otCalculatedCount > 0 ? " OT hours calculated and stored in database for {$otCalculatedCount} employee(s)." : ""),
                    'errors' => $errors,
                    'ot_calculated' => $otCalculatedCount > 0,
                    'ot_calculated_count' => $otCalculatedCount,
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'error' => 'Failed to stop attendance for any employee. ' . implode(' ', $errors),
                    'errors' => $errors,
                ], 400);
            }
        } catch (\Exception $e) {
            Log::error('Bulk stop attendance error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get monthly attendance records for an employee
     */
    public function getMonthlyAttendance(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->hasPermission('hr')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|date_format:Y-m',
        ]);

        try {
            $employee = Employee::findOrFail($request->employee_id);
            $month = $request->month;
            
            // Get first and last day of the month
            $firstDay = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
            $lastDay = Carbon::createFromFormat('Y-m', $month)->endOfMonth();
            
            // Get all attendance records for the month
            $attendances = EmployeeDailyAttendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$firstDay, $lastDay])
                ->orderBy('date', 'asc')
                ->get();
            
            // Debug: Log how many records found
            \Log::info('Monthly Attendance Query', [
                'employee_id' => $employee->id,
                'month' => $month,
                'first_day' => $firstDay->format('Y-m-d'),
                'last_day' => $lastDay->format('Y-m-d'),
                'records_found' => $attendances->count(),
                'sample_record' => $attendances->first() ? [
                    'id' => $attendances->first()->id,
                    'date' => $attendances->first()->date,
                    'start_time' => $attendances->first()->start_time,
                    'end_time' => $attendances->first()->end_time,
                    'is_leave' => $attendances->first()->is_leave,
                ] : null,
            ]);
            
            // Format the data
            $attendanceData = [];
            $currentDate = $firstDay->copy();
            
            while ($currentDate <= $lastDay) {
                $dateStr = $currentDate->format('Y-m-d');
                
                // Find attendance for this date - need to compare date part only
                $attendance = $attendances->first(function($att) use ($dateStr) {
                    return $att->date->format('Y-m-d') === $dateStr;
                });
                
                // Handle time formatting - check if it's a string or Carbon object
                $startTime = '';
                $endTime = '';
                $isLeave = $attendance ? (bool) $attendance->is_leave : false;
                
                if ($attendance && !$isLeave) {
                    if ($attendance->start_time) {
                        // If it's a string (H:i:s format), just take first 5 chars
                        $startTimeStr = (string) $attendance->start_time;
                        $startTime = strlen($startTimeStr) >= 5 ? substr($startTimeStr, 0, 5) : '';
                    }
                    if ($attendance->end_time) {
                        // If it's a string (H:i:s format), just take first 5 chars
                        $endTimeStr = (string) $attendance->end_time;
                        $endTime = strlen($endTimeStr) >= 5 ? substr($endTimeStr, 0, 5) : '';
                    }
                }
                
                $attendanceData[] = [
                    'date' => $dateStr,
                    'day_name' => $currentDate->format('l'),
                    'day_number' => $currentDate->format('d'),
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'is_leave' => $isLeave,
                    'leave_type' => $attendance && $isLeave ? $attendance->leave_type : '',
                    'status' => $attendance ? $attendance->status : 'no_record',
                    'remarks' => $attendance ? $attendance->remarks : '',
                    'attendance_id' => $attendance ? $attendance->id : null,
                ];
                
                $currentDate->addDay();
            }
            
            return response()->json([
                'success' => true,
                'employee' => [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'employee_id' => $employee->employee_id,
                ],
                'month' => $month,
                'attendances' => $attendanceData,
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Get Monthly Attendance Error', [
                'error' => $e->getMessage(),
                'employee_id' => $request->employee_id,
                'month' => $request->month,
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch monthly attendance: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update attendance time for a specific date
     */
    public function updateAttendanceTime(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->hasPermission('hr')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'attendance_id' => 'required|exists:employee_daily_attendances,id',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        try {
            $attendance = EmployeeDailyAttendance::findOrFail($request->attendance_id);
            
            // Check if it's a leave record
            if ($attendance->is_leave) {
                return response()->json([
                    'success' => false,
                    'error' => 'Cannot update time for leave records',
                ], 400);
            }
            
            // Update the attendance record
            $attendance->update([
                'start_time' => $request->start_time . ':00',
                'end_time' => $request->end_time . ':00',
                'status' => 'approved',
            ]);
            
            // Update monthly attendance summary
            $this->updateMonthlyAttendance($attendance);
            
            return response()->json([
                'success' => true,
                'message' => 'Attendance updated successfully',
                'date' => $attendance->date->format('Y-m-d'),
                'start_time' => Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time)->format('H:i'),
                'end_time' => Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time)->format('H:i'),
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Update Attendance Time Error', [
                'error' => $e->getMessage(),
                'attendance_id' => $request->attendance_id,
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Failed to update attendance: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Show manual attendance entry page
     */
    public function manualAttendance(Request $request)
    {
        // Check for hr permission
        $user = Auth::user();
        if (!$user || !$user->hasPermission('hr')) {
            abort(403, 'You do not have permission to access manual attendance.');
        }

        // Get all active employees for the dropdown
        $employees = Employee::approved()->active()
            ->with(['location', 'department'])
            ->orderBy('name')
            ->get();

        return view('hr.attendance.manual', compact('employees'));
    }

    /**
     * Get leave types with balances for an employee (API endpoint)
     * Uses the same calculation logic as LeaveController for consistency
     */
    public function getEmployeeLeaveTypes(Request $request)
    {
        // Check for hr permission
        $user = Auth::user();
        if (!$user || !$user->hasPermission('hr')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
        ]);

        try {
            $employee = Employee::findOrFail($request->employee_id);
            
            // Get all leave assignments for this employee
            $leaveAssignments = LeaveAssignment::where('employee_id', $employee->id)
                ->with('leaveType')
                ->get();

            // Debug: Log leave assignments
            \Log::info('Leave Assignments Found', [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'count' => $leaveAssignments->count(),
                'assignments' => $leaveAssignments->map(function($a) {
                    return [
                        'id' => $a->id,
                        'leave_type_id' => $a->leave_type_id,
                        'days' => $a->days,
                        'has_leave_type' => $a->leaveType ? true : false,
                    ];
                })->toArray(),
            ]);

            if ($leaveAssignments->isEmpty()) {
                \Log::warning('No leave assignments found for employee', [
                    'employee_id' => $employee->id,
                    'employee_name' => $employee->name,
                ]);
            }

            $leaveTypes = [];
            foreach ($leaveAssignments as $assignment) {
                // Skip if leave type relationship is missing
                if (!$assignment->leaveType) {
                    \Log::warning('Leave Assignment missing leave type', [
                        'assignment_id' => $assignment->id,
                        'leave_type_id' => $assignment->leave_type_id,
                    ]);
                    continue;
                }
                
                $leaveTypeId = $assignment->leave_type_id;
                $assignedDays = (int)$assignment->days;
                $shortName = $assignment->leaveType->short_name;
                
                // Calculate used days using the same logic as LeaveController
                try {
                    $usedDays = $this->calculateUsedLeaveDays($employee->id, $leaveTypeId, $shortName);
                    $usedDays = (int)($usedDays ?? 0);
                } catch (\Exception $e) {
                    \Log::error('Error calculating used days', [
                        'employee_id' => $employee->id,
                        'leave_type_id' => $leaveTypeId,
                        'error' => $e->getMessage(),
                    ]);
                    $usedDays = 0;
                }
                
                // Get pending days from pending leaves using pivot table
                $pendingDays = DB::table('leave_application_leave_types')
                    ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
                    ->where('leave_applications.employee_id', $employee->id)
                    ->where('leave_applications.status', 'pending')
                    ->where('leave_application_leave_types.leave_type_id', $leaveTypeId)
                    ->sum('leave_application_leave_types.days');
                $pendingDays = (int)($pendingDays ?? 0);
                
                // Also count pending emergency leaves for this leave type
                $pendingEmergencyLeaveDays = EmployeeEmergencyLeave::where('employee_id', $employee->id)
                    ->where('status', 'pending')
                    ->where('leave_type', $shortName)
                    ->count();
                $pendingEmergencyLeaveDays = (int)($pendingEmergencyLeaveDays ?? 0);
                
                // Add pending emergency leave days to pending days
                $pendingDays += $pendingEmergencyLeaveDays;
                
                // Calculate available days (assigned - used - pending)
                $availableDays = max(0, $assignedDays - $usedDays - $pendingDays);
                
                // Debug logging for troubleshooting
                \Log::info('Leave Balance Calculation', [
                    'employee_id' => $employee->id,
                    'leave_type_id' => $leaveTypeId,
                    'leave_type_name' => $assignment->leaveType->full_name,
                    'assigned' => $assignedDays,
                    'used' => $usedDays,
                    'pending' => $pendingDays,
                    'available' => $availableDays,
                ]);
                
                $leaveTypes[] = [
                    'id' => $leaveTypeId,
                    'full_name' => $assignment->leaveType->full_name,
                    'short_name' => $assignment->leaveType->short_name,
                    'assigned' => $assignedDays,
                    'used' => $usedDays,
                    'pending' => $pendingDays,
                    'remaining' => $availableDays, // Use 'remaining' for consistency with frontend
                    'available' => $availableDays,
                ];
            }

            // Debug: Log final result
            \Log::info('Leave Types API Response', [
                'employee_id' => $employee->id,
                'leave_types_count' => count($leaveTypes),
            ]);

            return response()->json([
                'success' => true,
                'leave_types' => $leaveTypes,
                'debug' => [
                    'employee_id' => $employee->id,
                    'assignments_count' => $leaveAssignments->count(),
                    'leave_types_count' => count($leaveTypes),
                ],
            ]);

        } catch (\Exception $e) {
            \Log::error('Get Employee Leave Types Error', [
                'error' => $e->getMessage(),
                'employee_id' => $request->employee_id,
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch leave types: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Calculate used leave days for an employee and leave type
     * Uses the same complex logic as LeaveController to handle early returns, extensions, etc.
     */
    private function calculateUsedLeaveDays($employeeId, $leaveTypeId, $shortName)
    {
        // Get all leave application IDs that have pivot entries for this leave type (to avoid double counting)
        $leaveApplicationIdsWithPivot = DB::table('leave_application_leave_types')
            ->where('leave_type_id', $leaveTypeId)
            ->pluck('leave_application_id')
            ->toArray();
        
        // Step 1: Get all approved leaves excluding parent leave/extensions AND early returns (if early return exists)
        $usedDaysExcludingParent = DB::table('leave_application_leave_types')
            ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
            ->leftJoin('leave_applications as base_leave', function($join) {
                $join->on(function($q) {
                    $q->whereColumn('base_leave.id', 'leave_applications.id')
                      ->where(function($q2) {
                          $q2->where('base_leave.leave_category', '=', 'regular')
                             ->orWhereNull('base_leave.leave_category');
                      });
                })->orOn(function($q) {
                    $q->whereColumn('base_leave.id', 'leave_applications.parent_leave_id')
                      ->where('leave_applications.leave_category', '=', 'extension');
                });
            })
            ->leftJoin('leave_applications as early_returns', function($join) {
                $join->on('early_returns.parent_leave_id', '=', 'base_leave.id')
                     ->where('early_returns.leave_category', '=', 'early_return')
                     ->where('early_returns.status', '=', 'approved');
            })
            ->leftJoin('leave_application_leave_types as early_return_types', function($join) use ($leaveTypeId) {
                $join->on('early_return_types.leave_application_id', '=', 'early_returns.id')
                     ->where('early_return_types.leave_type_id', '=', $leaveTypeId);
            })
            ->where('leave_applications.employee_id', $employeeId)
            ->where('leave_applications.status', 'approved')
            ->where('leave_application_leave_types.leave_type_id', $leaveTypeId)
            ->where(function($query) {
                // Include leave if: 
                // - (not a base leave/extension) OR (no early return) OR (early return exists but doesn't have this leave type)
                // AND
                // - (not an early return leave)
                $query->where(function($q) {
                    $q->whereNull('base_leave.id')
                      ->orWhereNull('early_returns.id')
                      ->orWhereNull('early_return_types.leave_application_id');
                })
                ->where(function($q) {
                    $q->where('leave_applications.leave_category', '!=', 'early_return')
                      ->orWhereNull('leave_applications.leave_category');
                });
            })
            ->sum('leave_application_leave_types.days');
        $usedDaysExcludingParent = (int)($usedDaysExcludingParent ?? 0);
        
        // Step 2: Get parent leave days (base + extensions) for this leave type
        $parentLeaveDays = DB::table('leave_application_leave_types')
            ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
            ->leftJoin('leave_applications as base_leave', function($join) {
                $join->on(function($q) {
                    $q->whereColumn('base_leave.id', 'leave_applications.id')
                      ->where(function($q2) {
                          $q2->where('base_leave.leave_category', '=', 'regular')
                             ->orWhereNull('base_leave.leave_category');
                      });
                })->orOn(function($q) {
                    $q->whereColumn('base_leave.id', 'leave_applications.parent_leave_id')
                      ->where('leave_applications.leave_category', '=', 'extension');
                });
            })
            ->leftJoin('leave_applications as early_returns', function($join) {
                $join->on('early_returns.parent_leave_id', '=', 'base_leave.id')
                     ->where('early_returns.leave_category', '=', 'early_return')
                     ->where('early_returns.status', '=', 'approved');
            })
            ->leftJoin('leave_application_leave_types as early_return_types', function($join) use ($leaveTypeId) {
                $join->on('early_return_types.leave_application_id', '=', 'early_returns.id')
                     ->where('early_return_types.leave_type_id', '=', $leaveTypeId);
            })
            ->where('leave_applications.employee_id', $employeeId)
            ->where('leave_applications.status', 'approved')
            ->where('leave_application_leave_types.leave_type_id', $leaveTypeId)
            ->whereNotNull('base_leave.id')
            ->whereNotNull('early_returns.id')
            ->whereNotNull('early_return_types.leave_application_id')
            ->sum('leave_application_leave_types.days');
        $parentLeaveDays = (int)($parentLeaveDays ?? 0);
        
        // Step 3: Get early return days (reduction amount)
        $earlyReturnDays = DB::table('leave_application_leave_types')
            ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
            ->where('leave_applications.employee_id', $employeeId)
            ->where('leave_applications.status', 'approved')
            ->where('leave_applications.leave_category', '=', 'early_return')
            ->where('leave_application_leave_types.leave_type_id', $leaveTypeId)
            ->sum('leave_application_leave_types.days');
        $earlyReturnDays = (int)($earlyReturnDays ?? 0);
        
        // Step 4: Calculate net used days
        // If early return exists: usedDays = (other leaves) + (parent leave days - early return days)
        // Otherwise: usedDays = all approved leaves
        if ($parentLeaveDays > 0 && $earlyReturnDays > 0) {
            $usedDays = $usedDaysExcludingParent + ($parentLeaveDays - $earlyReturnDays);
        } else {
            $usedDays = $usedDaysExcludingParent + $parentLeaveDays;
        }
        $usedDays = (int)($usedDays ?? 0);
        
        // Step 5: Add approved emergency/temporary leave days for this leave type
        $emergencyLeaveDays = EmployeeEmergencyLeave::where('employee_id', $employeeId)
            ->where('status', 'approved')
            ->where('leave_type', $shortName)
            ->count(); // Each emergency leave is 1 day
        $emergencyLeaveDays = (int)($emergencyLeaveDays ?? 0);
        
        // Add emergency leave days to used days
        $usedDays += $emergencyLeaveDays;
        
        // Step 6: Add manual leave entries from daily attendance
        // These are leaves marked directly in daily attendance (not through leave applications)
        // IMPORTANT: We need to exclude manual leaves that were created from approved leave applications
        // (because those are already counted in the pivot table above)
        
        // Get all dates that are covered by approved leave applications for this leave type
        $approvedLeaveDates = DB::table('leave_application_leave_types')
            ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
            ->where('leave_applications.employee_id', $employeeId)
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
        $allManualLeaves = EmployeeDailyAttendance::where('employee_id', $employeeId)
            ->where('is_leave', true)
            ->where('leave_type', $shortName)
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
        $manualLeaveDays = (int)($manualLeaveDays ?? 0);
        
        // Add manual leave days to used days
        $usedDays += $manualLeaveDays;
        
        // NOTE: We're NOT adding old format leaves (from leave_applications without pivot entries)
        // because if they exist, they should be migrated to use the pivot table system
        // The pivot table calculation above should handle all leave applications
        
        // Debug: Log final calculation
        \Log::info('Used Leave Days Calculation Breakdown', [
            'employee_id' => $employeeId,
            'leave_type_id' => $leaveTypeId,
            'short_name' => $shortName,
            'usedDaysExcludingParent' => $usedDaysExcludingParent,
            'parentLeaveDays' => $parentLeaveDays,
            'earlyReturnDays' => $earlyReturnDays,
            'calculated_from_pivot' => $usedDays - $emergencyLeaveDays - $manualLeaveDays,
            'emergencyLeaveDays' => $emergencyLeaveDays,
            'manualLeaveDays' => $manualLeaveDays,
            'total_used_days' => $usedDays,
        ]);
        
        // Ensure we return an integer
        return (int)$usedDays;
    }

    /**
     * Store manual attendance entry or leave
     */
    public function storeManualAttendance(Request $request)
    {
        // Check for hr permission
        $user = Auth::user();
        if (!$user || !$user->hasPermission('hr')) {
            abort(403, 'You do not have permission to create manual attendance.');
        }

        // Determine if this is a leave entry
        $isLeave = $request->input('entry_type') === 'leave';

        // Validation rules based on entry type
        $rules = [
            'employee_id' => ['required', 'exists:employees,id'],
            'attendance_date' => ['required', 'date'],
            'entry_type' => ['required', 'in:attendance,leave'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ];

        if ($isLeave) {
            $rules['leave_type_id'] = ['required', 'exists:leave_types,id'];
        } else {
            $rules['start_time'] = ['required', 'date_format:H:i'];
            $rules['end_time'] = ['required', 'date_format:H:i', 'after:start_time'];
            $rules['end_date'] = ['nullable', 'date', 'after_or_equal:attendance_date'];
        }

        $messages = [
            'employee_id.required' => 'Please select an employee.',
            'employee_id.exists' => 'Selected employee does not exist.',
            'attendance_date.required' => 'Please select a date.',
            'attendance_date.date' => 'Please select a valid date.',
            'entry_type.required' => 'Please select entry type.',
            'entry_type.in' => 'Invalid entry type selected.',
            'leave_type_id.required' => 'Please select a leave type.',
            'leave_type_id.exists' => 'Selected leave type does not exist.',
            'start_time.required' => 'Please enter start time.',
            'start_time.date_format' => 'Please enter a valid start time.',
            'end_time.required' => 'Please enter end time.',
            'end_time.date_format' => 'Please enter a valid end time.',
            'end_time.after' => 'End time must be after start time.',
            'end_date.after_or_equal' => 'End date must be after or equal to start date.',
        ];

        $request->validate($rules, $messages);

        try {
            $employee = Employee::findOrFail($request->employee_id);
            $startDate = Carbon::parse($request->attendance_date, 'Asia/Kolkata');
            
            // For leave, always treat as single day as per user preference
            if ($isLeave) {
                $endDate = $startDate->copy();
            } else {
                $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date'), 'Asia/Kolkata') : $startDate;
            }

            // Create array of dates to process
            $dates = [];
            $tempDate = $startDate->copy();
            while ($tempDate->lte($endDate)) {
                $dates[] = $tempDate->copy();
                $tempDate->addDay();
            }

            $createdCount = 0;
            $skippedCount = 0;
            $lastCreatedAttendance = null;

            DB::beginTransaction();

            foreach ($dates as $date) {
                $dateStr = $date->format('Y-m-d');

                // Check if attendance or leave already exists
                $existing = EmployeeDailyAttendance::where('employee_id', $employee->id)
                    ->where('date', $dateStr)
                    ->first();

                if ($existing) {
                    $skippedCount++;
                    continue;
                }

                if ($isLeave) {
                    // Start of Leave Logic (Original Logic preserved)
                    $leaveType = LeaveType::findOrFail($request->leave_type_id);
                    $leaveAssignment = LeaveAssignment::where('employee_id', $employee->id)
                        ->where('leave_type_id', $leaveType->id)
                        ->first();

                    if (!$leaveAssignment) {
                        throw new \Exception("Leave type not assigned to the selected employee for {$dateStr}");
                    }

                    // Check leave balance
                    $assignedDays = $leaveAssignment->days;
                    $usedDays = $this->calculateUsedLeaveDays($employee->id, $leaveType->id, $leaveType->short_name);
                    
                    $pendingDays = DB::table('leave_application_leave_types')
                        ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
                        ->where('leave_applications.employee_id', $employee->id)
                        ->where('leave_applications.status', 'pending')
                        ->where('leave_application_leave_types.leave_type_id', $leaveType->id)
                        ->sum('leave_application_leave_types.days');
                    
                    $pendingEmergencyLeaveDays = EmployeeEmergencyLeave::where('employee_id', $employee->id)
                        ->where('status', 'pending')
                        ->where('leave_type', $leaveType->short_name)
                        ->count();
                    
                    $pendingDays += $pendingEmergencyLeaveDays;
                    $availableDays = max(0, $assignedDays - $usedDays - $pendingDays);

                    if ($availableDays <= 0) {
                        throw new \Exception("Insufficient leave balance for {$dateStr}. Available: {$availableDays} days.");
                    }

                    // Create manual leave record
                    $attendance = EmployeeDailyAttendance::create([
                        'employee_id' => $employee->id,
                        'date' => $date,
                        'is_leave' => true,
                        'leave_type' => $leaveType->short_name,
                        'status' => 'pending',
                        'remarks' => $request->remarks ? $request->remarks . "\n[Manually entered by " . $user->name . "]" : "[Manually entered by " . $user->name . "]",
                    ]);

                    // Create LeaveApplication record
                    $leaveApplication = LeaveApplication::create([
                        'employee_id' => $employee->id,
                        'start_date' => $date,
                        'end_date' => $date,
                        'leave_type' => $leaveType->short_name,
                        'reason' => $request->remarks ?: "[Manual Entry]",
                        'status' => 'pending',
                        'leave_category' => 'regular',
                        'total_days' => 1,
                        'is_editable' => false,
                    ]);

                    // Pivot table entry
                    DB::table('leave_application_leave_types')->insert([
                        'leave_application_id' => $leaveApplication->id,
                        'leave_type_id' => $leaveType->id,
                        'days' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $this->updateMonthlyAttendance($attendance);
                    $createdCount++;
                    $lastCreatedAttendance = $attendance;
                    // End of Leave Logic
                } else {
                    // Start of Attendance Logic
                    $attendance = EmployeeDailyAttendance::create([
                        'employee_id' => $employee->id,
                        'date' => $date,
                        'start_time' => $request->start_time . ':00',
                        'end_time' => $request->end_time . ':00',
                        'is_leave' => false,
                        'status' => 'approved',
                        'approved_by' => $user->id,
                        'approved_at' => Carbon::now('Asia/Kolkata'),
                        'remarks' => $request->remarks ? $request->remarks . "\n[Manually entered by " . $user->name . "]" : "[Manually entered by " . $user->name . "]",
                    ]);

                    // Calculate OT automatically
                    $this->calculateAndStoreOvertime($attendance);

                    // Update monthly attendance summary
                    $this->updateMonthlyAttendance($attendance);
                    
                    $createdCount++;
                    $lastCreatedAttendance = $attendance;
                    // End of Attendance Logic
                }
            }

            DB::commit();

            if ($createdCount === 0 && $skippedCount > 0) {
                return back()->with('error', "No records created. Attendance already exists for all selected dates.")->withInput();
            }

            $successMsg = "Successfully created attendance for {$createdCount} day(s).";
            if ($skippedCount > 0) {
                $successMsg .= " (Skipped {$skippedCount} existing records)";
            }

            return redirect()->route('hr.attendance.manual')->with('success', $successMsg);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Manual Attendance Range Error', [
                'error' => $e->getMessage(),
                'user_id' => Auth::id(),
                'request' => $request->all()
            ]);
            return back()->with('error', 'An error occurred: ' . $e->getMessage())->withInput();
        }
    }
}

