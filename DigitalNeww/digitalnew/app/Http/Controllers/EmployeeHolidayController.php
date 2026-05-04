<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeHoliday;
use App\Models\HolidayCalendar;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmployeeHolidayController extends Controller
{
    /**
     * Display holiday assignments for employees.
     */
    public function index(Request $request)
    {
        $this->ensureHrAccess();

        $year = $request->get('year', Carbon::now()->year);
        $year = (int) $year;
        $employeeId = $request->get('employee_id');

        $query = EmployeeHoliday::with(['employee', 'holidayCalendar.holiday', 'assignedBy'])
            ->whereHas('holidayCalendar', function($q) use ($year) {
                $q->where('year', $year);
            });

        if ($employeeId) {
            $query->where('employee_id', $employeeId);
        }

        $employeeHolidays = $query->orderBy('created_at', 'desc')->paginate(50);

        // Get all employees for filter
        $employees = Employee::approved()->active()->orderBy('name')->get();

        // Get available years
        $availableYears = HolidayCalendar::selectRaw('DISTINCT year')
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        return view('hr.holidays.employee.index', compact('employeeHolidays', 'year', 'employeeId', 'employees', 'availableYears'));
    }

    /**
     * Show the form for assigning holidays to employees.
     */
    public function create(Request $request)
    {
        $this->ensureHrAccess();

        $year = $request->get('year', Carbon::now()->year);
        $year = (int) $year;
        $employeeId = $request->get('employee_id');

        // Get all employees
        $employees = Employee::approved()->active()->orderBy('name')->get();

        // Get all holiday calendars for this year
        $holidayCalendars = HolidayCalendar::with('holiday')
            ->where('year', $year)
            ->orderBy('holiday_date', 'asc')
            ->get();

        // Separate mandatory and optional holidays
        $mandatoryHolidays = $holidayCalendars->where('is_mandatory', true);
        $optionalHolidays = $holidayCalendars->where('is_mandatory', false);

        // Get holiday limit for this year
        $holidayLimit = HolidayCalendar::where('year', $year)->first()?->holiday_limit;

        // Get existing assignments if employee is selected
        $existingAssignments = [];
        $assignedMandatoryCount = 0;
        $assignedOptionalCount = 0;
        $selectedEmployee = null;

        if ($employeeId) {
            $selectedEmployee = Employee::find($employeeId);
            
            $existingAssignments = EmployeeHoliday::where('employee_id', $employeeId)
                ->whereHas('holidayCalendar', function($q) use ($year) {
                    $q->where('year', $year);
                })
                ->pluck('holiday_calendar_id')
                ->toArray();

            // Count mandatory and optional assignments
            $employeeHolidays = EmployeeHoliday::where('employee_id', $employeeId)
                ->whereHas('holidayCalendar', function($q) use ($year) {
                    $q->where('year', $year);
                })
                ->with('holidayCalendar')
                ->get();

            $assignedMandatoryCount = $employeeHolidays->where('holidayCalendar.is_mandatory', true)->count();
            $assignedOptionalCount = $employeeHolidays->where('holidayCalendar.is_mandatory', false)->count();
        }

        // Calculate remaining limit
        $remainingLimit = null;
        if ($holidayLimit !== null && $employeeId) {
            $totalAssigned = $assignedMandatoryCount + $assignedOptionalCount;
            $remainingLimit = max(0, $holidayLimit - $totalAssigned);
        }

        return view('hr.holidays.employee.create', compact(
            'employees', 
            'holidayCalendars',
            'mandatoryHolidays',
            'optionalHolidays',
            'year', 
            'employeeId',
            'existingAssignments', 
            'holidayLimit',
            'remainingLimit',
            'selectedEmployee',
            'assignedMandatoryCount',
            'assignedOptionalCount'
        ));
    }

    /**
     * Store employee holiday assignments.
     */
    public function store(Request $request)
    {
        $this->ensureHrAccess();

        $validated = $request->validate([
            'year' => ['required', 'integer'],
            'employee_id' => ['required', 'exists:employees,id'],
            'holiday_calendar_ids' => ['array'],
            'holiday_calendar_ids.*' => ['exists:holiday_calendars,id'],
        ]);

        DB::transaction(function () use ($validated) {
            $year = $validated['year'];
            $employeeId = $validated['employee_id'];
            $selectedHolidayIds = $validated['holiday_calendar_ids'] ?? [];

            // Get holiday limit for this year
            $holidayLimit = HolidayCalendar::where('year', $year)->first()?->holiday_limit;

            // Get all holiday calendars for this year
            $allHolidayCalendars = HolidayCalendar::where('year', $year)->get();
            $mandatoryCalendarIds = $allHolidayCalendars->where('is_mandatory', true)->pluck('id')->toArray();
            $optionalCalendarIds = $allHolidayCalendars->where('is_mandatory', false)->pluck('id')->toArray();

            // Count mandatory assignments (mandatory holidays are always included)
            $mandatoryCount = count($mandatoryCalendarIds);

            // Validate limit (including mandatory holidays)
            if ($holidayLimit !== null) {
                $selectedOptionalCount = count(array_intersect($selectedHolidayIds, $optionalCalendarIds));
                $totalSelected = $mandatoryCount + $selectedOptionalCount;

                if ($totalSelected > $holidayLimit) {
                    $remaining = $holidayLimit - $mandatoryCount;
                    throw new \Exception("Employee can only be assigned to {$holidayLimit} holidays (including {$mandatoryCount} mandatory). You can select maximum {$remaining} optional holidays, but you selected {$selectedOptionalCount}.");
                }
            }

            // Get all holiday calendar IDs for this year
            $allHolidayCalendarIds = $allHolidayCalendars->pluck('id')->toArray();

            // Ensure mandatory holidays are assigned (auto-assign if not already assigned)
            foreach ($mandatoryCalendarIds as $mandatoryId) {
                EmployeeHoliday::updateOrCreate(
                    [
                        'employee_id' => $employeeId,
                        'holiday_calendar_id' => $mandatoryId,
                    ],
                    [
                        'is_mandatory' => 1,
                        'assigned_by' => Auth::id(),
                    ]
                );
            }

            // Remove existing optional assignments for this employee for this year
            EmployeeHoliday::where('employee_id', $employeeId)
                ->whereIn('holiday_calendar_id', $optionalCalendarIds)
                ->delete();

            // Add new optional assignments
            foreach ($selectedHolidayIds as $holidayCalendarId) {
                $holidayCalendar = HolidayCalendar::find($holidayCalendarId);
                if ($holidayCalendar && !$holidayCalendar->is_mandatory) {
                    EmployeeHoliday::create([
                        'employee_id' => $employeeId,
                        'holiday_calendar_id' => $holidayCalendarId,
                        'is_mandatory' => 0,
                        'assigned_by' => Auth::id(),
                    ]);
                }
            }
        });

        return redirect()
            ->route('hr.holidays.employee.index', ['year' => $validated['year']])
            ->with('success', 'Employee holidays assigned successfully.');
    }

    /**
     * Remove employee holiday assignment.
     */
    public function destroy(EmployeeHoliday $employeeHoliday)
    {
        $this->ensureHrAccess();

        // Don't allow deletion of mandatory assignments
        if ($employeeHoliday->is_mandatory) {
            return redirect()->back()
                ->with('error', 'Cannot delete mandatory holiday assignment.');
        }

        $year = $employeeHoliday->holidayCalendar->year;
        $employeeHoliday->delete();

        return redirect()
            ->route('hr.holidays.employee.index', ['year' => $year])
            ->with('success', 'Employee holiday assignment removed successfully.');
    }

    private function ensureHrAccess(): void
    {
        $user = Auth::user();
        if (!$user || !$user->hasPermission('hr')) {
            abort(403, 'You do not have permission to manage employee holidays.');
        }
    }
}
