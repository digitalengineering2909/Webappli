<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeOvertime;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class OvertimeApprovalController extends Controller
{
    private ?Collection $managedEmployeeIds = null;

    public function index(Request $request)
    {
        $this->ensureAccess();

        $month = $request->input('month', now()->format('Y-m'));
        $monthDate = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        $start = $monthDate->copy();
        $end = $monthDate->copy()->endOfMonth();

        $baseQuery = EmployeeOvertime::with(['employee', 'managerApprover', 'approver'])
            ->whereBetween('ot_date', [$start, $end])
            ->orderByDesc('ot_date');

        $pendingManagerEntries = $this->applyManagerScope(
            (clone $baseQuery)->where('manager_approved', false)
        )->get();

        // Pending HR Approval - Only visible to HR/Admin, not to managers
        $pendingHrEntries = collect();
        if ($this->canHrApprove()) {
            $pendingHrEntries = (clone $baseQuery)
                ->where('manager_approved', true)
                ->where('is_approved', false)
                ->get();
        }

        // HR Approved Entries - Only visible to HR/Admin, not to managers
        $approvedEntries = collect();
        if ($this->canHrApprove()) {
            $approvedEntries = (clone $baseQuery)
                ->where('is_approved', true)
                ->get();
        }

        return view('hr.overtime.approvals', [
            'monthDate' => $monthDate,
            'pendingManagerEntries' => $pendingManagerEntries,
            'pendingHrEntries' => $pendingHrEntries,
            'approvedEntries' => $approvedEntries,
            'canManagerApprove' => $this->canManagerApprove(),
            'canHrApprove' => $this->canHrApprove(),
        ]);
    }

    public function approveManager(Request $request)
    {
        $this->ensureAccess('manager');

        $data = $request->validate([
            'entry_ids' => ['required', 'array'],
            'entry_ids.*' => ['exists:employee_overtimes,id'],
        ]);

        $query = EmployeeOvertime::whereIn('id', $data['entry_ids'])
            ->where('manager_approved', false);

        $entries = $this->applyManagerScope($query)->get();

        if ($entries->isEmpty()) {
            return redirect()->back()->with('info', 'No pending entries to approve.');
        }

        foreach ($entries as $entry) {
            $entry->update([
                'manager_approved' => true,
                'manager_approved_by' => Auth::id(),
                'manager_approved_at' => now(),
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Selected overtime entries approved by manager.');
    }

    public function approve(Request $request)
    {
        $this->ensureAccess('hr');

        $data = $request->validate([
            'entry_ids' => ['required', 'array'],
            'entry_ids.*' => ['exists:employee_overtimes,id'],
        ]);

        $entries = EmployeeOvertime::whereIn('id', $data['entry_ids'])
            ->where('manager_approved', true)
            ->where('is_approved', false)
            ->get();

        if ($entries->isEmpty()) {
            return redirect()->back()->with('info', 'No manager-approved entries found to process.');
        }

        foreach ($entries as $entry) {
            $entry->update([
                'is_approved' => true,
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);
        }

        return redirect()
            ->back()
            ->with('success', 'Selected overtime entries approved by HR.');
    }

    public function updateHours(Request $request, EmployeeOvertime $entry)
    {
        $this->ensureEditable($entry);

        $data = $request->validate([
            'hours' => ['required', 'numeric', 'min:0.01'],
        ]);

        $hours = round($data['hours'], 2);
        
        // Recalculate amount using same logic as EmployeeAttendanceController
        $employee = $entry->employee;
        $otDate = Carbon::parse($entry->ot_date);
        
        // Get employee salary for the OT date
        $salaryForDate = $employee->getSalaryForDate($otDate);
        $totalSalary = null;
        
        if ($salaryForDate) {
            // Priority: total_amount from salary history
            $totalSalaryRaw = $salaryForDate->total_amount;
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
        
        $totalSalary = (float) $totalSalary;
        
        // Get employee's shift for the OT date to calculate actual working hours
        $activeShift = $employee->getActiveShiftForDate($otDate);
        $actualWorkingHours = 8; // Default to 8 hours if no shift found
        
        if ($activeShift) {
            $totalWorkingHours = is_numeric($activeShift->total_working_hours) 
                ? (float) $activeShift->total_working_hours 
                : floatval(str_replace(',', '', (string) $activeShift->total_working_hours));
            
            $restHours = is_numeric($activeShift->rest_hours ?? 0) 
                ? (float) $activeShift->rest_hours 
                : floatval(str_replace(',', '', (string) ($activeShift->rest_hours ?? 0)));
            
            // Calculate actual working hours (total - rest)
            $actualWorkingHours = $totalWorkingHours - $restHours;
            if ($actualWorkingHours <= 0) {
                $actualWorkingHours = 8; // Fallback to 8 hours if invalid
            }
        }
        
        // Calculate OT rate and amount using same logic
        $otRate = null;
        $amount = null;
        
        if ($totalSalary > 0 && $actualWorkingHours > 0) {
            // Monthly hours = actual working hours per day × 30 days
            $monthlyHours = $actualWorkingHours * 30;
            
            // Hourly rate = monthly salary / monthly hours
            $hourlyRate = $totalSalary / $monthlyHours;
            
            // OT rate = hourly rate × 1.5
            $otRate = $hourlyRate * 1.5;
            
            // OT amount = OT hours × OT rate
            $amount = round($hours * $otRate, 2);
        } else {
            // Fallback to existing rate if calculation fails
            $rate = $entry->rate;
            if (!$rate && $entry->hours > 0 && $entry->amount) {
                $rate = $entry->amount / max($entry->hours, 0.01);
            }
            $otRate = $rate;
            $amount = $rate ? round($hours * $rate, 2) : $entry->amount;
        }

        $entry->update([
            'hours' => $hours,
            'rate' => $otRate,
            'amount' => $amount,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Overtime hours and amount updated successfully.');
    }

    public function revoke(EmployeeOvertime $entry)
    {
        $this->ensureAccess('hr');

        if (!$entry->is_approved) {
            return redirect()->back()->with('info', 'Entry is not HR approved yet.');
        }

        $entry->update([
            'is_approved' => false,
            'approved_by' => null,
            'approved_at' => null,
        ]);

        return redirect()->back()->with('success', 'HR approval revoked for the selected entry.');
    }

    private function ensureEditable(EmployeeOvertime $entry): void
    {
        if ($entry->is_approved) {
            abort(403, 'Final HR approved entries cannot be edited.');
        }

        if ($this->canHrApprove()) {
            return;
        }

        if (!$this->canManagerApprove()) {
            abort(403, 'You do not have permission to edit this overtime entry.');
        }

        if (!$this->entryBelongsToManager($entry)) {
            abort(403, 'You are not assigned as the manager for this employee.');
        }

        if ($entry->manager_approved) {
            abort(403, 'Only HR can edit entries after manager approval.');
        }
    }

    private function ensureAccess(?string $stage = null): void
    {
        $user = Auth::user();
        if (!$user) {
            abort(403);
        }

        $canManager = $this->canManagerApprove();
        $canHr = $this->canHrApprove();

        if ($stage === 'manager') {
            if (!$canManager) {
                abort(403, 'You do not have permission to approve at manager level.');
            }

            return;
        }

        if ($stage === 'hr') {
            if (!$canHr) {
                abort(403, 'You do not have permission to approve at HR level.');
            }

            return;
        }

        if (!$canManager && !$canHr) {
            abort(403, 'You do not have permission to access OT approvals.');
        }
    }

    private function canManagerApprove(): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        // If user has HR permission, they can approve as manager too
        if ($user->hasPermission('hr')) {
            return true;
        }

        // If user has approve_ot_manager permission, they can approve
        if ($user->hasPermission('approve_ot_manager')) {
            return true;
        }

        // If user is assigned as manager (has managed employees), they can approve
        $managedEmployeeIds = $this->getManagedEmployeeIds();
        if ($managedEmployeeIds->isNotEmpty()) {
            return true;
        }

        return false;
    }

    private function canHrApprove(): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        // ONLY HR/Admin can see HR sections (Pending HR Approval and HR Approved Entries)
        // Normal managers should NEVER see HR sections, even if they have hr permission
        
        // Check if user is admin
        if ($user->isAdmin()) {
            return true; // Admin can see all sections
        }
        
        // Check if user has HR permission
        // Only users with hr permission (not approve_overtime) or admin can see HR sections
        return $user->hasPermission('hr');
    }

    private function applyManagerScope(Builder $query): Builder
    {
        if ($this->canHrApprove()) {
            return $query;
        }

        if (!$this->canManagerApprove()) {
            return $query->whereRaw('1 = 0');
        }

        $employeeIds = $this->getManagedEmployeeIds();
        if ($employeeIds->isEmpty()) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereIn('employee_id', $employeeIds);
    }

    private function getManagedEmployeeIds(): Collection
    {
        if ($this->managedEmployeeIds !== null) {
            return $this->managedEmployeeIds;
        }

        $user = Auth::user();
        if (!$user) {
            return $this->managedEmployeeIds = collect();
        }

        // Get employee IDs of employees managed by this user
        $ids = Employee::whereHas('activeManagerAssignments', function ($query) use ($user) {
            $query->where('manager_id', $user->id);
        })->pluck('id');

        // Also include manager's own employee ID if they are an employee
        if ($user->employee && $user->employee->id) {
            $ids = $ids->push($user->employee->id)->unique();
        }

        return $this->managedEmployeeIds = $ids;
    }

    private function entryBelongsToManager(EmployeeOvertime $entry): bool
    {
        $ids = $this->getManagedEmployeeIds();
        if ($ids->isEmpty()) {
            return false;
        }

        return $ids->contains($entry->employee_id);
    }
}

