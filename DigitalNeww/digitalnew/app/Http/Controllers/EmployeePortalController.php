<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeDailyAttendance;
use App\Models\EmployeeAttendanceSummary;
use App\Models\LeaveAssignment;
use App\Models\LeaveApplication;
use App\Models\EmployeeEmergencyLeave;
use App\Models\HolidayCalendar;
use App\Models\ProfileUpdateRequest;
use App\Models\EmployeeHoliday;
use App\Models\WorkItemEmployeeAssignment;
use App\Models\EmployeeDailyReport;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EmployeePortalController extends Controller
{
    /**
     * Display the employee portal dashboard.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();

        if (!$employee) {
            return redirect()->back()->with('error', 'Employee record not found.');
        }

        $now = Carbon::now('Asia/Kolkata');
        
        // Handle attendance month filtering
        $selectedMonth = $request->query('month') 
            ? Carbon::createFromFormat('Y-m', $request->query('month'), 'Asia/Kolkata')->startOfMonth()
            : $now->copy()->startOfMonth();
            
        $monthStr = $selectedMonth->format('Y-m');

        // 1. Attendance Summary (For Selected Month)
        $attendanceSummary = EmployeeAttendanceSummary::where('employee_id', $employee->id)
            ->where('month', $selectedMonth->format('Y-m-d'))
            ->first();
        
        $presentDays = $this->calculatePresentDays($employee->id, $selectedMonth);
        $totalDays = $attendanceSummary ? $attendanceSummary->total_days : $selectedMonth->daysInMonth;

        // 2. Leave Summary (Total Balance)
        $leaveSummary = $this->getLeaveSummary($employee->id);

        // 3. Holiday Summary (Upcoming & All Year)
        // Get holidays assigned to this employee via EmployeeHoliday
        $assignedHolidayIds = EmployeeHoliday::where('employee_id', $employee->id)
            ->pluck('holiday_calendar_id');

        $upcomingHolidays = HolidayCalendar::whereIn('id', $assignedHolidayIds)
            ->where('holiday_date', '>=', $now->format('Y-m-d'))
            ->with('holiday')
            ->orderBy('holiday_date')
            ->limit(5)
            ->get();
            
        $allYearHolidays = HolidayCalendar::whereIn('id', $assignedHolidayIds)
            ->whereYear('holiday_date', $now->year)
            ->with('holiday')
            ->orderBy('holiday_date')
            ->get();

        // 4. Attendance Logs (Filtered by Selected Month)
        $attendanceLogs = EmployeeDailyAttendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$selectedMonth, $selectedMonth->copy()->endOfMonth()])
            ->orderBy('date', 'desc')
            ->get();

        // 5. Overtime (OT) Details - if applicable
        $salaryForMonth = $employee->getSalaryForDate($selectedMonth);
        $otApplicable = $salaryForMonth ? (bool)$salaryForMonth->ot_applicable : false;
        $otData = [
            'applicable' => $otApplicable,
            'total_hours' => 0,
            'total_amount' => 0,
            'logs' => collect()
        ];

        if ($otApplicable) {
            $otLogs = \App\Models\EmployeeOvertime::where('employee_id', $employee->id)
                ->whereBetween('ot_date', [$selectedMonth, $selectedMonth->copy()->endOfMonth()])
                ->orderBy('ot_date', 'desc')
                ->get();
            
            $otData['logs'] = $otLogs;
            $otData['total_hours'] = $otLogs->sum('hours');
            $otData['total_amount'] = $otLogs->sum('amount');
        }

        // Count total edited purchases (for admin view)
        $editedPurchasesCount = \App\Models\PurchaseRequestEdit::count();

        return view('employee.portal.dashboard', compact(
            'employee',
            'presentDays',
            'totalDays',
            'leaveSummary',
            'upcomingHolidays',
            'allYearHolidays',
            'attendanceLogs',
            'selectedMonth',
            'otData',
            'editedPurchasesCount'
        ));
    }

    /**
     * Display the employee's detailed profile.
     */
    public function show()
    {
        $employee = Employee::where('user_id', Auth::id())
            ->with(['department', 'location', 'role', 'manager'])
            ->first();

        if (!$employee) {
            return redirect()->back()->with('error', 'Employee record not found.');
        }

        return view('employee.portal.show', compact('employee'));
    }

    /**
     * Show the profile edit page.
     */
    public function profile()
    {
        $employee = Employee::where('user_id', Auth::id())->first();
        
        // Get the latest request (of any status)
        $latestRequest = ProfileUpdateRequest::where('employee_id', $employee->id)
            ->latest()
            ->first();
        
        $pendingRequest = ($latestRequest && $latestRequest->status === 'pending') ? $latestRequest : null;
        $rejectedRequest = ($latestRequest && $latestRequest->status === 'rejected') ? $latestRequest : null;

        return view('employee.portal.profile', compact('employee', 'pendingRequest', 'rejectedRequest'));
    }

    /**
     * Submit a profile update request.
     */
    public function updateProfile(Request $request)
    {
        $employee = Employee::where('user_id', Auth::id())->first();

        // Check for existing pending request
        if (ProfileUpdateRequest::where('employee_id', $employee->id)->where('status', 'pending')->exists()) {
            return redirect()->back()->with('error', 'You already have a pending update request.');
        }

        $validated = $request->validate([
            'phone' => 'nullable|string|max:20',
            'present_address' => 'nullable|string|max:500',
            'permanent_address' => 'nullable|string|max:500',
            'emergency_contact' => 'nullable|string|max:255',
            'emergency_phone' => 'nullable|string|max:20',
            'pan_number' => 'nullable|string|max:20',
            'aadhar_number' => 'nullable|string|max:20',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_name' => 'nullable|string|max:100',
            'ifsc_code' => 'nullable|string|max:20',
            'qualification' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'nominee_name' => 'nullable|string|max:255',
            'nominee_relation' => 'nullable|string|max:100',
            'nominee_aadhar' => 'nullable|string|max:20',
            'passport_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Only include fields that actually changed
        $requestedData = [];
        $currentData = [];

        // Handle photo upload separately since it's a file
        if ($request->hasFile('passport_photo')) {
            $file = $request->file('passport_photo');
            $path = $file->store('passport_photos', 'public');
            $requestedData['passport_photo'] = $path;
            $currentData['passport_photo'] = $employee->passport_photo;
        }

        foreach ($validated as $key => $value) {
            if ($key === 'passport_photo') continue; // Handled above
            if ($employee->$key != $value) {
                $requestedData[$key] = $value;
                $currentData[$key] = $employee->$key;
            }
        }

        if (empty($requestedData)) {
            return redirect()->back()->with('info', 'No changes were detected.');
        }

        ProfileUpdateRequest::create([
            'employee_id' => $employee->id,
            'requested_data' => $requestedData,
            'current_data' => $currentData,
            'status' => 'pending',
        ]);

        return redirect()->route('employee.portal.profile')->with('success', 'Your profile update request has been submitted for HR approval.');
    }

    /**
     * Helper to calculate present days.
     */
    private function calculatePresentDays($employeeId, Carbon $month)
    {
        $monthEnd = $month->copy()->endOfMonth();
        return EmployeeDailyAttendance::where('employee_id', $employeeId)
            ->whereBetween('date', [$month, $monthEnd])
            ->whereNotNull('start_time')
            ->whereNotNull('end_time')
            ->count();
    }

    /**
     * Helper to get leave summary.
     */
    private function getLeaveSummary($employeeId)
    {
        $leaveAssignments = LeaveAssignment::where('employee_id', $employeeId)->with('leaveType')->get();
        $summary = [
            'total_assigned' => 0,
            'total_used' => 0,
            'total_balance' => 0,
        ];

        foreach ($leaveAssignments as $assignment) {
            $used = $this->calculateUsedLeaves($employeeId, $assignment->leave_type_id, $assignment->leaveType->short_name);
            $summary['total_assigned'] += $assignment->days;
            $summary['total_used'] += $used;
            $summary['total_balance'] += max(0, $assignment->days - $used);
        }

        return $summary;
    }

    /**
     * Simplified used leave calculation (borrowed logic from LeaveController).
     */
    private function calculateUsedLeaves($employeeId, $leaveTypeId, $shortName)
    {
        // 1. Regular approved leaves
        $regularUsed = DB::table('leave_application_leave_types')
            ->join('leave_applications', 'leave_application_leave_types.leave_application_id', '=', 'leave_applications.id')
            ->where('leave_applications.employee_id', $employeeId)
            ->where('leave_applications.status', 'approved')
            ->where('leave_application_leave_types.leave_type_id', $leaveTypeId)
            ->sum('leave_application_leave_types.days');

        // 2. Emergency leaves
        $emergencyUsed = EmployeeEmergencyLeave::where('employee_id', $employeeId)
            ->where('status', 'approved')
            ->where('leave_type', $shortName)
            ->count();

        // 3. Manual daily attendance leaves
        $manualUsed = EmployeeDailyAttendance::where('employee_id', $employeeId)
            ->where('is_leave', true)
            ->where('leave_type', $shortName)
            ->where('status', 'approved')
            ->count();

        return $regularUsed + $emergencyUsed + $manualUsed;
    }

    /**
     * Display work assigned to the employee
     */
    public function workAssigned(Request $request)
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();

        if (!$employee && !$user->isAdmin()) {
            return redirect()->back()->with('error', 'Employee record not found.');
        }

        // Build query based on user role
        $query = WorkItemEmployeeAssignment::with(['workItem', 'quotationItem', 'employee']);

        // If admin, show all assignments
        // If employee, show only their assignments
        if (!$user->isAdmin()) {
            $query->where('employee_id', $user->id);
        }

        // Optional: Filter by employee (for admin)
        if ($user->isAdmin() && $request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Optional: Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $assignments = $query->orderBy('created_at', 'desc')->paginate(20);

        // Fetch daily reports with advanced filtering
        $drQuery = EmployeeDailyReport::with(['employee.employee.location', 'workAssignment.workItem']);
        
        if (!$user->isAdmin()) {
            $drQuery->where('employee_id', $user->id);
        } else {
            // Admin Filter: Employee
            if ($request->filled('dr_employee_id')) {
                $drQuery->where('employee_id', $request->dr_employee_id);
            }
            
            // Admin Filter: Location (via employee table)
            if ($request->filled('location_id')) {
                $drQuery->whereHas('employee.employee', function($q) use ($request) {
                    $q->where('location_id', $request->location_id);
                });
            }
        }
        
        // Date Filter (Applied for both Admin and Employee)
        if ($request->filled('report_date')) {
            $drQuery->whereDate('report_date', $request->report_date);
        } elseif ($request->filled('month')) {
            $month = Carbon::createFromFormat('Y-m', $request->month);
            $drQuery->whereYear('report_date', $month->year)
                    ->whereMonth('report_date', $month->month);
        }

        $dailyReports = $drQuery->orderBy('report_date', 'desc')->paginate(10, ['*'], 'dr_page');

        // Get counts by status (based on user role)
        $baseQuery = WorkItemEmployeeAssignment::query();
        
        if (!$user->isAdmin()) {
            $baseQuery->where('employee_id', $user->id);
        }

        $pendingCount = (clone $baseQuery)->where('status', 'pending')->count();
        $inProgressCount = (clone $baseQuery)->where('status', 'in_progress')->count();
        $completedCount = (clone $baseQuery)->where('status', 'completed')->count();

        $employees = [];
        $locations = [];
        if ($user->isAdmin()) {
            $employees = Employee::with('user')
                ->orderBy('name')
                ->get();
            $locations = \App\Models\Location::orderBy('name')->get();
        }

        return view('employee.portal.work-assigned', compact(
            'assignments',
            'pendingCount',
            'inProgressCount',
            'completedCount',
            'employees',
            'dailyReports',
            'locations'
        ));
    }

    /**
     * Submit a daily report (for when no work is assigned or general reporting)
     */
    public function submitDailyReport(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'report_date' => 'required|date',
            'report_content' => 'required|string|max:2000',
            'work_assignment_id' => 'nullable|exists:work_item_employee_assignments,id'
        ]);

        EmployeeDailyReport::create([
            'employee_id' => $user->id,
            'report_date' => $validated['report_date'],
            'report_content' => $validated['report_content'],
            'work_assignment_id' => $validated['work_assignment_id'] ?? null,
        ]);

        return redirect()->back()->with('success', 'Daily report submitted successfully!');
    }

    /**
     * Submit completion remarks (for employee)
     */
    public function submitCompletionRemarks(Request $request, $assignmentId)
    {
        $user = Auth::user();
        
        $assignment = WorkItemEmployeeAssignment::where('id', $assignmentId)
            ->where('employee_id', $user->id)
            ->firstOrFail();

        $validated = $request->validate([
            'completion_remarks' => 'required|string|max:1000'
        ]);

        $timestamp = now()->format('d-m-Y H:i');
        $newRemark = "[$timestamp] " . $user->name . ": " . $validated['completion_remarks'];
        $oldRemarks = $assignment->completion_remarks;
        $combinedRemarks = $oldRemarks ? $oldRemarks . "\n\n" . $newRemark : $newRemark;

        $assignment->update([
            'completion_remarks' => $combinedRemarks,
            'status' => 'in_progress' // Change to in_progress when remarks submitted
        ]);

        return redirect()->back()->with('success', 'Remarks submitted successfully!');
    }

    /**
     * Approve work (for admin/location head only)
     */
    public function approveWork(Request $request, $assignmentId)
    {
        $user = Auth::user();
        
        $assignment = WorkItemEmployeeAssignment::with(['workItem.quotationItem'])->findOrFail($assignmentId);

        // Check if user is admin
        if ($user->isAdmin()) {
            // Admin can approve anything
        } else {
            // Check if user is Location Head
            $locationHeadLocations = $user->getLocationHeadLocationIds();
            
            if (empty($locationHeadLocations)) {
                return redirect()->back()->with('error', 'You do not have permission to approve work.');
            }

            // Get the quotation for this work item
            $quotation = $assignment->workItem->quotationItem;
            
            // Get company city
            $company = $quotation->company;
            
            if (!$company || !$company->city_id) {
                return redirect()->back()->with('error', 'Company city not found. Cannot verify approval authority.');
            }

            // Check if Location Head's location matches company's city
            if (!in_array($company->city_id, $locationHeadLocations)) {
                return redirect()->back()->with('error', 'You can only approve work for companies in your assigned location(s).');
            }
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,in_progress,completed'
        ]);

        $updateData = [
            'status' => $validated['status']
        ];

        // If marking as completed, set completed_at timestamp
        if ($validated['status'] === 'completed') {
            $updateData['completed_at'] = now();
        }

        $assignment->update($updateData);

        return redirect()->back()->with('success', 'Work status updated successfully!');
    }
}
