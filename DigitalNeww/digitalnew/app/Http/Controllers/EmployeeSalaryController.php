<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeSalary;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmployeeSalaryController extends Controller
{
    public function index()
    {
        $this->ensureHrAccess();

        $employees = Employee::with(['department', 'location'])
            ->orderBy('name')
            ->get();

        $latestSalaries = EmployeeSalary::whereIn('employee_id', $employees->pluck('id'))
            ->whereNull('effective_to')
            ->get()
            ->keyBy('employee_id');

        return view('hr.employees.salary-index', compact('employees', 'latestSalaries'));
    }

    public function edit(Employee $employee)
    {
        $this->ensureHrAccess();

        $employee->load(['location', 'department']);
        $currentSalary = $employee->latestSalary();
        $history = EmployeeSalary::where('employee_id', $employee->id)
            ->with('changedBy')
            ->orderByDesc('effective_from')
            ->get();

        return view('hr.employees.salary', compact('employee', 'currentSalary', 'history'));
    }

    public function store(Request $request, Employee $employee)
    {
        $this->ensureHrAccess();

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0'],
            'total_amount' => ['required', 'numeric', 'min:0', 'gte:amount'],
            'effective_from' => ['required', 'date'],
            'ot_applicable' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'total_amount.gte' => 'Total salary must be greater than or equal to basic salary.',
        ]);

        DB::transaction(function () use ($employee, $validated) {
            $effectiveFrom = Carbon::parse($validated['effective_from'])->startOfDay();

            $activeSalary = $employee->salaryHistories()->whereNull('effective_to')->first();
            if ($activeSalary) {
                $endDate = $effectiveFrom->copy()->subDay();
                $activeSalary->update([
                    'effective_to' => $endDate->isBefore($activeSalary->effective_from) ? $activeSalary->effective_from : $endDate,
                ]);
            }

            EmployeeSalary::create([
                'employee_id' => $employee->id,
                'amount' => $validated['amount'],
                'total_amount' => $validated['total_amount'],
                'effective_from' => $effectiveFrom,
                'changed_by' => Auth::id(),
                'ot_applicable' => $validated['ot_applicable'] ?? false,
                'notes' => $validated['notes'] ?? null,
            ]);

            // Store total salary on employee record for quick reference
            $employee->update(['salary' => $validated['total_amount']]);
        });

        return redirect()
            ->route('hr.employees.salary.edit', $employee)
            ->with('success', 'Basic salary updated successfully.');
    }

    private function ensureHrAccess(): void
    {
        $user = Auth::user();
        if (!$user || !$user->hasPermission('hr')) {
            abort(403, 'You do not have permission to manage employee salaries.');
        }
    }
}

