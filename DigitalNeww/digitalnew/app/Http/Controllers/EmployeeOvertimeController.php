<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeOvertime;
use App\Models\OtSetting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeOvertimeController extends Controller
{
    public function index(Request $request)
    {
        // Check for manage_overtime permission or hr permission (backward compatibility)
        $user = Auth::user();
        if (!$user || (!$user->hasPermission('manage_overtime') && !$user->hasPermission('hr'))) {
            abort(403, 'You do not have permission to manage overtime.');
        }

        $employees = Employee::orderBy('name')->get();
        
        // Get month filter (default to current month)
        $month = $request->get('month', now()->format('Y-m'));
        $startDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m', $month)->endOfMonth();
        
        $entries = EmployeeOvertime::with(['employee'])
            ->whereBetween('ot_date', [$startDate, $endDate])
            ->orderBy('ot_date', 'desc')
            ->orderBy('employee_id')
            ->get();

        $otSettings = OtSetting::getSettings();

        return view('hr.overtime.index', compact('employees', 'entries', 'month', 'otSettings'));
    }

    public function store(Request $request)
    {
        // Check for manage_overtime permission or hr permission (backward compatibility)
        $user = Auth::user();
        if (!$user || (!$user->hasPermission('manage_overtime') && !$user->hasPermission('hr'))) {
            abort(403, 'You do not have permission to manage overtime.');
        }

        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'ot_date' => ['required', 'date'],
            'hours' => ['required', 'numeric', 'min:0.01'],
            'rate' => ['nullable', 'numeric', 'min:0'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        // Auto-calc amount if rate provided but amount missing
        if (empty($validated['amount']) && !empty($validated['rate'])) {
            $validated['amount'] = round($validated['hours'] * $validated['rate'], 2);
        }

        // Check if entry already exists for this employee and date
        $existingOt = EmployeeOvertime::where('employee_id', $validated['employee_id'])
            ->where('ot_date', $validated['ot_date'])
            ->first();

        if ($existingOt) {
            // Update existing entry (especially if it was auto-calculated from daily attendance)
            $existingOt->update([
                'hours' => $validated['hours'],
                'rate' => $validated['rate'] ?? $existingOt->rate,
                'amount' => $validated['amount'] ?? ($validated['rate'] ? round($validated['hours'] * $validated['rate'], 2) : $existingOt->amount),
                'description' => $validated['description'] ?? $existingOt->description,
            ]);

            return redirect()
                ->route('hr.overtime.index')
                ->with('success', 'Overtime entry updated successfully.');
        } else {
            // Create new entry
            EmployeeOvertime::create(array_merge($validated, [
                'created_by' => Auth::id(),
            ]));

            return redirect()
                ->route('hr.overtime.index')
                ->with('success', 'Overtime entry saved.');
        }
    }

    public function getEmployeeSalary(Request $request, Employee $employee)
    {
        // Check for manage_overtime permission or hr permission (backward compatibility)
        $user = Auth::user();
        if (!$user || (!$user->hasPermission('manage_overtime') && !$user->hasPermission('hr'))) {
            abort(403, 'You do not have permission to access this feature.');
        }

        $request->validate([
            'date' => ['required', 'date'],
        ]);

        $otDate = Carbon::parse($request->date);

        // Get salary effective on the OT date from employee_salary_histories table
        $salaryForDate = $employee->getSalaryForDate($otDate);
        
        // If no salary found for that date, try to get latest salary from history
        if (!$salaryForDate) {
            $currentSalary = $employee->latestSalary();
            if ($currentSalary) {
                $basicSalary = $currentSalary->amount;
                $totalSalary = $currentSalary->total_amount ?? $currentSalary->amount;
                $effectiveFrom = $currentSalary->effective_from;
            } else {
                // No salary history at all - return zero
                $basicSalary = 0;
                $totalSalary = 0;
                $effectiveFrom = null;
            }
        } else {
            $basicSalary = $salaryForDate->amount;
            $totalSalary = $salaryForDate->total_amount ?? $salaryForDate->amount;
            $effectiveFrom = $salaryForDate->effective_from;
        }

        // Get employee's shift for this date to calculate actual working hours
        $activeShift = $employee->getActiveShiftForDate($otDate);
        $actualWorkingHours = 8; // Default to 8 hours if no shift found
        
        if ($activeShift) {
            $totalWorkingHours = is_numeric($activeShift->total_working_hours) 
                ? (float) $activeShift->total_working_hours 
                : floatval(str_replace(',', '', (string) $activeShift->total_working_hours));
            
            $restHours = is_numeric($activeShift->rest_hours ?? 0) 
                ? (float) $activeShift->rest_hours 
                : floatval(str_replace(',', '', (string) ($activeShift->rest_hours ?? 0)));
            
            // Calculate actual working hours (total - rest) for amount calculation
            $actualWorkingHours = $totalWorkingHours - $restHours;
            if ($actualWorkingHours <= 0) {
                $actualWorkingHours = 8; // Fallback to 8 hours if invalid
            }
        }

        // Calculate hourly rate: Monthly salary / (actual working hours * 30 days)
        // Use actual working hours (total - rest) for amount calculation
        $monthlyHours = $actualWorkingHours * 30; // actual working hours per day * 30 days
        $hourlyRate = $totalSalary > 0 ? ($totalSalary / $monthlyHours) : 0;

        // OT rate is 1.5x hourly rate
        $otRate = $hourlyRate * 1.5;

        // Check if OT hours already exist for this date (from daily attendance)
        $existingOt = EmployeeOvertime::where('employee_id', $employee->id)
            ->where('ot_date', $otDate->format('Y-m-d'))
            ->first();

        $otHours = null;
        if ($existingOt && $existingOt->hours) {
            $otHours = (float) $existingOt->hours;
        }

        return response()->json([
            'basic_salary' => $basicSalary,
            'total_salary' => $totalSalary,
            'hourly_rate' => round($hourlyRate, 2),
            'ot_rate' => round($otRate, 2),
            'effective_from' => $effectiveFrom ? $effectiveFrom->format('d M Y') : null,
            'ot_hours' => $otHours, // Return OT hours if calculated from daily attendance
        ]);
    }

    public function getSettings()
    {
        // Check for manage_overtime permission or hr permission
        $user = Auth::user();
        if (!$user || (!$user->hasPermission('manage_overtime') && !$user->hasPermission('hr'))) {
            abort(403, 'You do not have permission to access this feature.');
        }

        $settings = OtSetting::getSettings();
        return response()->json($settings);
    }

    public function updateSettings(Request $request)
    {
        // Check for manage_overtime permission or hr permission
        $user = Auth::user();
        if (!$user || (!$user->hasPermission('manage_overtime') && !$user->hasPermission('hr'))) {
            abort(403, 'You do not have permission to access this feature.');
        }

        $validated = $request->validate([
            'auto_calculate_rate' => ['nullable', 'numeric', 'min:0'],
            'variable_time_minutes' => ['required', 'integer', 'min:0'],
        ]);

        $settings = OtSetting::getSettings();
        $settings->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'OT settings updated successfully.',
            'settings' => $settings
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

