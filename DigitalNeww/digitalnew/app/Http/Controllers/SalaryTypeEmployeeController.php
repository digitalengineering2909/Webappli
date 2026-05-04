<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\SalaryType;
use App\Models\SalaryTypeEmployee;
use App\Models\SalaryRun;
use App\Models\SalaryRunItemComponent;
use App\Models\AddProject;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SalaryTypeEmployeeController extends Controller
{
    public function edit(Request $request, SalaryType $salaryType)
    {
        $this->ensureHrAccess();

        $minYears = max(0, (int)$request->get('min_years', 0));
        $monthParam = $request->get('month', 'always');
        $selectedProjectId = $request->get('project_id', null);
        
        // Handle "always" option - null for effective_month
        $isAlways = $monthParam === 'always';
        $selectedMonth = $isAlways ? null : Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth();

        // Get completed projects (status = 1)
        $completedProjects = AddProject::where('status', 1)
            ->orderBy('project_no', 'desc')
            ->get(['id', 'project_no', 'project_name']);

        $query = Employee::approved()->active();
        if ($minYears > 0) {
            $query->whereDate('date_of_joining', '<=', now()->subYears($minYears));
        }
        
        $employees = $query->orderBy('name')->get();

        // Calculate effective basic and total salary for employees
        $referenceMonth = $isAlways ? now()->startOfMonth() : $selectedMonth;
        foreach ($employees as $employee) {
            $salaryRecord = $employee->getSalaryForDate($referenceMonth);
            $employee->effective_basic_salary = $salaryRecord ? (float) $salaryRecord->amount : 0;
            $employee->effective_total_salary = $salaryRecord
                ? (float) ($salaryRecord->total_amount ?? $salaryRecord->amount)
                : 0;
        }
        
        // Get overrides based on selection
        $overrides = SalaryTypeEmployee::where('salary_type_id', $salaryType->id)
            ->where(function ($query) use ($isAlways, $selectedMonth, $selectedProjectId) {
                if ($isAlways) {
                    // For "always", get only null effective_month and null enabled_month
                    $query->whereNull('effective_month')->whereNull('enabled_month');
                } else {
                    // For specific month, get month-specific or null (always) overrides
                    // Check both effective_month and enabled_month for the selected month
                    $selectedMonthStr = $selectedMonth ? $selectedMonth->format('Y-m') : null;
                    $query->where(function($q) use ($selectedMonth, $selectedMonthStr) {
                        // Always override (null for both)
                        $q->where(function($subQ) {
                            $subQ->whereNull('effective_month')->whereNull('enabled_month');
                        })
                        // Month-specific override (either effective_month or enabled_month matches)
                        ->orWhere(function($subQ) use ($selectedMonth, $selectedMonthStr) {
                            if ($selectedMonth) {
                                $subQ->whereDate('effective_month', $selectedMonth->format('Y-m-d'))
                                     ->orWhere('enabled_month', $selectedMonthStr);
                            }
                        });
                    });
                }
                
                // Filter by project
                if ($selectedProjectId) {
                    $query->where('project_id', $selectedProjectId);
                } else {
                    $query->whereNull('project_id');
                }
            })
            ->get()
            ->groupBy('employee_id');

        $selectedMonthHasSalaryRun = false;
        if (!$isAlways && $selectedMonth) {
            $salaryRunForMonth = SalaryRun::forMonth($selectedMonth)->first();
            $selectedMonthHasSalaryRun = $salaryRunForMonth !== null;
        }

        $previousRunAmounts = [];
        if ($selectedMonthHasSalaryRun) {
            $items = $salaryRunForMonth->items()->select('id', 'employee_id')->get();
            $itemEmployeeMap = $items->pluck('employee_id', 'id');

            if ($itemEmployeeMap->isNotEmpty()) {
                $components = SalaryRunItemComponent::where('salary_type_id', $salaryType->id)
                    ->whereIn('salary_run_item_id', $itemEmployeeMap->keys())
                    ->get();

                foreach ($components as $component) {
                    $employeeId = $itemEmployeeMap[$component->salary_run_item_id] ?? null;
                    if ($employeeId) {
                        $previousRunAmounts[$employeeId] = ($previousRunAmounts[$employeeId] ?? 0) + (float) $component->amount;
                    }
                }
            }
        }

        return view('hr.salary-types.employees', [
            'salaryType' => $salaryType,
            'employees' => $employees,
            'overrides' => $overrides,
            'minYears' => $minYears,
            'selectedMonth' => $selectedMonth,
            'isAlways' => $isAlways,
            'monthParam' => $monthParam,
            'completedProjects' => $completedProjects,
            'selectedProjectId' => $selectedProjectId,
            'selectedMonthHasSalaryRun' => $selectedMonthHasSalaryRun,
            'previousRunAmounts' => $previousRunAmounts,
        ]);
    }

    public function update(Request $request, SalaryType $salaryType)
    {
        $this->ensureHrAccess();

        $data = $request->validate([
            'effective_month' => ['nullable', 'string'], // Can be 'always' or 'Y-m' format
            'project_id' => ['nullable', 'exists:add_project,id'],
            'employees' => ['array'],
            'employees.*.amount' => ['nullable', 'numeric', 'min:0'],
            'employees.*.is_enabled' => ['nullable', 'boolean'],
            'employees.*.amount_type' => ['nullable', 'in:basic,total'],
            'employees.*.percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $monthParam = $data['effective_month'] ?? 'always';
        $isAlways = $monthParam === 'always';
        $effectiveMonth = $isAlways ? null : Carbon::createFromFormat('Y-m', $monthParam)->startOfMonth();
        $projectId = $data['project_id'] ?? null;
        $employees = $request->input('employees', []);

        // Check if month has salary run (only for specific months, not "always")
        if (!$isAlways && $effectiveMonth && SalaryRun::forMonth($effectiveMonth)->exists()) {
            return redirect()
                ->back()
                ->with('error', 'Salary run already exists for ' . $effectiveMonth->format('F Y') . '. Overrides are locked.');
        }

        foreach ($employees as $employeeId => $payload) {
            // Get existing override for this employee in the EXACT mode we're saving to
            // This is important: we need to check if the override already exists for the target effective_month
            $targetEffectiveMonth = $effectiveMonth ? $effectiveMonth->format('Y-m-d') : null;
            $existingOverride = SalaryTypeEmployee::where('salary_type_id', $salaryType->id)
                ->where('employee_id', $employeeId)
                ->where('project_id', $projectId)
                ->where(function($query) use ($targetEffectiveMonth) {
                    if ($targetEffectiveMonth) {
                        // Month-specific mode: check for exact month match
                        $query->whereDate('effective_month', $targetEffectiveMonth);
                    } else {
                        // Always mode: check for null effective_month
                        $query->whereNull('effective_month');
                    }
                })
                ->first();
            
            $amount = $payload['amount'] ?? null;
            $amountType = $payload['amount_type'] ?? 'total'; // Default to total
            $percentage = isset($payload['percentage']) && $payload['percentage'] !== '' ? (float) $payload['percentage'] : null;
            
            // Handle is_enabled: if key exists and is array (multiple inputs), use the checked one
            // Otherwise use the value directly
            $isEnabled = true; // Default to enabled
            if (isset($payload['is_enabled'])) {
                if (is_array($payload['is_enabled'])) {
                    // Multiple inputs (checkbox and hidden), use the checked value (1) if exists
                    $isEnabled = in_array('1', $payload['is_enabled'], true);
                } else {
                    $isEnabled = (bool)$payload['is_enabled'];
                }
            }
            
            // Check if employee was actually edited by comparing with existing values
            // This is critical: we should only update/create if values actually changed
            $amountChanged = false;
            $enabledChanged = false;
            $percentageChanged = false;
            
            if ($existingOverride) {
                // Compare with existing values in the target mode
                $existingAmount = (float)($existingOverride->amount ?? 0);
                $submittedAmount = $amount !== null && $amount !== '' ? (float)$amount : 0;
                $amountChanged = abs($existingAmount - $submittedAmount) > 0.01; // Allow for floating point differences
                
                $existingEnabled = (bool)($existingOverride->is_enabled ?? true);
                $enabledChanged = $existingEnabled !== $isEnabled;
                
                // Compare percentage values
                $existingPercentage = $existingOverride->percentage !== null ? (float) $existingOverride->percentage : null;
                $percentageChanged = $existingPercentage !== $percentage; // Check if percentage changed (including null cases)
            } else {
                // No existing override in target mode - need to check if we should create one
                // IMPORTANT: If in month mode and employee has "always" override, 
                // don't create month-specific override unless value is different from "always"
                if (!$isAlways && $effectiveMonth) {
                    $alwaysOverride = SalaryTypeEmployee::where('salary_type_id', $salaryType->id)
                        ->where('employee_id', $employeeId)
                        ->where('project_id', $projectId)
                        ->whereNull('effective_month')
                        ->first();
                    
                    if ($alwaysOverride) {
                        // Employee has "always" override - only create month-specific if value is different
                        $alwaysAmount = (float)($alwaysOverride->amount ?? 0);
                        $alwaysEnabled = (bool)($alwaysOverride->is_enabled ?? true);
                        $alwaysPercentage = $alwaysOverride->percentage !== null ? (float) $alwaysOverride->percentage : null;
                        $submittedAmount = $amount !== null && $amount !== '' ? (float)$amount : 0;
                        
                        $amountChanged = abs($alwaysAmount - $submittedAmount) > 0.01;
                        $enabledChanged = $alwaysEnabled !== $isEnabled;
                        $percentageChanged = $alwaysPercentage !== $percentage; // Check if percentage changed
                        
                        // If values match "always" override, don't create month-specific override
                        if (!$amountChanged && !$enabledChanged && !$percentageChanged) {
                            continue; // Skip - no need to create duplicate month-specific override
                        }
                    } else {
                        // No "always" override either - check if values were provided
                        $submittedAmount = $amount !== null && $amount !== '' ? (float)$amount : 0;
                        $amountChanged = $submittedAmount > 0; // Only create if amount > 0
                        $enabledChanged = isset($payload['is_enabled']) && $payload['is_enabled'] !== '';
                        // Check if percentage was provided
                        $percentageChanged = ($percentage !== null && $percentage !== '');
                        
                        // If no values provided (amount, enabled, or percentage), skip (don't create empty override)
                        if (!$amountChanged && !$enabledChanged && !$percentageChanged) {
                            continue;
                        }
                    }
                } else {
                    // Always mode or no effective month - check if values were provided
                    $submittedAmount = $amount !== null && $amount !== '' ? (float)$amount : 0;
                    $amountChanged = $submittedAmount > 0; // Only create if amount > 0
                    $enabledChanged = isset($payload['is_enabled']) && $payload['is_enabled'] !== '';
                    // Check if percentage was provided
                    $percentageChanged = ($percentage !== null && $percentage !== '');
                    
                    // If no values provided (amount, enabled, or percentage), skip (don't create empty override)
                    if (!$amountChanged && !$enabledChanged && !$percentageChanged) {
                        continue;
                    }
                }
            }
            
            // Final check: Skip if nothing actually changed (including percentage)
            if (!$amountChanged && !$enabledChanged && !$percentageChanged) {
                continue;
            }
            
            // Set enabled_month based on mode
            // Always mode: enabled_month = NULL (applies to all months)
            // Specific month mode: enabled_month = selected month (only that month)
            $enabledMonth = $isAlways ? null : ($effectiveMonth ? $effectiveMonth->format('Y-m') : null);

            // For specific month mode: If creating a new month-specific override,
            // copy the amount and amount_type from "always" override (if exists) to preserve the value
            if (!$isAlways && $effectiveMonth) {
                // Check if month-specific override already exists
                $existingMonthOverride = SalaryTypeEmployee::where('salary_type_id', $salaryType->id)
                    ->where('employee_id', $employeeId)
                    ->where('project_id', $projectId)
                    ->whereDate('effective_month', $effectiveMonth->format('Y-m-d'))
                    ->first();
                
                // If month-specific override doesn't exist yet, copy from always override
                if (!$existingMonthOverride) {
                    $alwaysOverride = SalaryTypeEmployee::where('salary_type_id', $salaryType->id)
                        ->where('employee_id', $employeeId)
                        ->where('project_id', $projectId)
                        ->whereNull('effective_month')
                        ->first();
                    
                    if ($alwaysOverride && ($amount === null || $amount === '' || (float)$amount == 0)) {
                        // Copy amount and amount_type from always override only if amount wasn't provided
                        $amount = $alwaysOverride->amount;
                        $amountType = $alwaysOverride->amount_type ?? 'total';
                    }
                    
                    // Copy percentage from always override if percentage wasn't provided
                    if ($alwaysOverride && ($percentage === null || $percentage === '')) {
                        $percentage = $alwaysOverride->percentage;
                    }
                } else {
                    // If month-specific override exists but amount wasn't provided/changed in form,
                    // preserve existing amount (don't override with 0 or empty)
                    if (!$amountChanged && ($amount === null || $amount === '' || (float)$amount == 0)) {
                        $amount = $existingMonthOverride->amount;
                    }
                    
                    // Preserve existing percentage if percentage wasn't provided/changed
                    if (!$percentageChanged && ($percentage === null || $percentage === '')) {
                        $percentage = $existingMonthOverride->percentage;
                    }
                }
            }

            // If amount is still empty, set to 0
            if ($amount === null || $amount === '') {
                $amount = 0;
            }

            // Unique key: salary_type_id, employee_id, project_id, effective_month
            // This will create/update based on the selected mode (always or specific month)
            // IMPORTANT: Only update/create for employees that were actually edited
            SalaryTypeEmployee::updateOrCreate(
                [
                    'salary_type_id' => $salaryType->id,
                    'employee_id' => $employeeId,
                    'project_id' => $projectId,
                    'effective_month' => $effectiveMonth ? $effectiveMonth->format('Y-m-d') : null,
                ],
                [
                    'amount' => $amount,
                    'amount_type' => $amountType,
                    'percentage' => $percentage, // Store raw percentage value when percentage is entered
                    'is_enabled' => $isEnabled,
                    'enabled_month' => $enabledMonth,
                    'created_by' => Auth::id(),
                ]
            );
        }

        $redirectParams = [
            'salaryType' => $salaryType->id,
            'month' => $monthParam,
        ];
        if ($projectId) {
            $redirectParams['project_id'] = $projectId;
        }

        $successMessage = $isAlways 
            ? 'Overrides saved successfully (Always).'
            : 'Overrides saved successfully for ' . $effectiveMonth->format('F Y') . '.';
        
        if ($projectId) {
            $successMessage .= ' (Project: ' . AddProject::find($projectId)->project_no . ')';
        }

        return redirect()
            ->route('hr.salary-types.employees.edit', $redirectParams)
            ->with('success', $successMessage);
    }

    private function ensureHrAccess(): void
    {
        $user = Auth::user();
        if (!$user || !$user->hasPermission('hr')) {
            abort(403, 'You do not have permission to access HR functions.');
        }
    }
}

