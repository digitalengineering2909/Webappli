<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use App\Models\HolidayCalendar;
use App\Models\Employee;
use App\Models\EmployeeHoliday;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HolidayCalendarController extends Controller
{
    /**
     * Display a listing of holiday calendars (yearly assignments).
     */
    public function index(Request $request)
    {
        $this->ensureHrAccess();

        $year = $request->get('year', Carbon::now()->year);
        $year = (int) $year;

        $holidayCalendars = HolidayCalendar::with(['holiday', 'createdBy'])
            ->where('year', $year)
            ->orderBy('holiday_date', 'asc')
            ->get();

        // Get available years
        $availableYears = HolidayCalendar::selectRaw('DISTINCT year')
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        return view('hr.holidays.calendar.index', compact('holidayCalendars', 'year', 'availableYears'));
    }

    /**
     * Show the form for creating/editing holiday calendar for a year.
     */
    public function create(Request $request)
    {
        $this->ensureHrAccess();

        $year = $request->get('year', Carbon::now()->year);
        $year = (int) $year;

        // Get all holidays from master list
        $holidays = Holiday::orderBy('holiday_name')->get();

        // Get existing holiday calendar entries for this year
        $existingCalendars = HolidayCalendar::where('year', $year)
            ->with('holiday')
            ->get()
            ->keyBy('holiday_id');

        // Get holiday limit (should be same for all entries in a year, or get the first one)
        $holidayLimit = HolidayCalendar::where('year', $year)->first()?->holiday_limit;

        return view('hr.holidays.calendar.create', compact('holidays', 'year', 'existingCalendars', 'holidayLimit'));
    }

    /**
     * Store holiday calendar assignments for a year.
     */
    public function store(Request $request)
    {
        $this->ensureHrAccess();

        $validated = $request->validate([
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'holiday_limit' => ['nullable', 'integer', 'min:0'],
            'holidays' => ['required', 'array'],
            'holidays.*.holiday_id' => ['required', 'exists:holidays,id'],
            'holidays.*.holiday_date' => ['required', 'date'],
            'holidays.*.is_mandatory' => ['boolean'],
        ]);

        DB::transaction(function () use ($validated) {
            $year = $validated['year'];
            $holidayLimit = $validated['holiday_limit'] ?? null;

            // Delete existing entries for this year
            HolidayCalendar::where('year', $year)->delete();

            // Create new entries
            foreach ($validated['holidays'] as $holidayData) {
                $isMandatory = isset($holidayData['is_mandatory']) ? 1 : 0;

                $holidayCalendar = HolidayCalendar::create([
                    'year' => $year,
                    'holiday_id' => $holidayData['holiday_id'],
                    'holiday_date' => $holidayData['holiday_date'],
                    'is_mandatory' => $isMandatory,
                    'holiday_limit' => $holidayLimit,
                    'created_by' => Auth::id(),
                ]);

                // If mandatory, auto-assign to all employees
                if ($isMandatory) {
                    $employees = Employee::approved()->active()->get();
                    foreach ($employees as $employee) {
                        EmployeeHoliday::updateOrCreate(
                            [
                                'employee_id' => $employee->id,
                                'holiday_calendar_id' => $holidayCalendar->id,
                            ],
                            [
                                'is_mandatory' => 1,
                                'assigned_by' => Auth::id(),
                            ]
                        );
                    }
                }
            }
        });

        return redirect()
            ->route('hr.holidays.calendar.index', ['year' => $validated['year']])
            ->with('success', 'Holiday calendar updated successfully.');
    }

    /**
     * Remove the specified holiday calendar entry.
     */
    public function destroy(HolidayCalendar $holidayCalendar)
    {
        $this->ensureHrAccess();

        $year = $holidayCalendar->year;
        $holidayCalendar->delete();

        return redirect()
            ->route('hr.holidays.calendar.index', ['year' => $year])
            ->with('success', 'Holiday calendar entry deleted successfully.');
    }

    private function ensureHrAccess(): void
    {
        $user = Auth::user();
        if (!$user || !$user->hasPermission('hr')) {
            abort(403, 'You do not have permission to manage holiday calendars.');
        }
    }
}
