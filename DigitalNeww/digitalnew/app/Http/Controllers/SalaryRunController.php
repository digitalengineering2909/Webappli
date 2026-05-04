<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeAttendanceSummary;
use App\Models\EmployeeDailyAttendance;
use App\Models\EmployeeEmergencyLeave;
use App\Models\EmployeeShift;
use App\Models\LeaveType;
use App\Models\EmployeeOvertime;
use App\Models\EmployeeHoliday;
use App\Models\HolidayCalendar;
use App\Models\LeaveApplication;
use App\Models\OtSetting;
use App\Models\SalaryRun;
use App\Models\SalaryRunItem;
use App\Models\SalaryRunItemComponent;
use App\Models\SalaryType;
use App\Models\SalaryTypeEmployee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SalaryRunController extends Controller
{
    public function index()
    {
        $this->ensureHrAccess();

        $runs = SalaryRun::orderByDesc('run_month')->paginate(15);

        return view('hr.salary-runs.index', compact('runs'));
    }

    public function create()
    {
        $this->ensureHrAccess();
        return view('hr.salary-runs.create');
    }

    public function preview(Request $request)
    {
        $this->ensureHrAccess();

        // Get run_month from request (POST from create form or GET query param after save)
        $runMonthInput = $request->input('run_month');
        
        if (!$runMonthInput) {
            // If no run_month in request, redirect to create page
            return redirect()
                ->route('hr.salary-runs.create')
                ->with('error', 'Please select a month to preview salary draft.');
        }
        
        $validated = $request->validate([
            'run_month' => ['required', 'date_format:Y-m'],
        ]);
        $runMonth = Carbon::createFromFormat('Y-m', $validated['run_month'])->startOfMonth();

        // Don't redirect - allow preview even if salary run exists
        // User can still view the draft/preview to see all employees
        // The preview page will show which employees have already been run
        
        // Check if draft exists and load its values, otherwise calculate fresh
        $existingDraft = SalaryRun::where('run_month', $runMonth)
            ->where('status', 'draft')
            ->with(['items.employee', 'items.components'])
            ->first();
        
        if ($existingDraft) {
            // Load existing draft data - merge with calculated data to show current values
            $calculatedDraft = $this->calculateDraftData($runMonth);
            
            // Get fresh attendance summaries to ensure we use latest saved values (NOT old calculated values from meta)
            $start = $runMonth->copy()->startOfMonth();
            $freshAttendanceSummaries = EmployeeAttendanceSummary::whereIn('employee_id', $existingDraft->items->pluck('employee_id'))
                ->whereBetween('month', [$start, $start])
                ->get()
                ->keyBy('employee_id');
            
            // Map existing draft items to calculated draft format
            $draftItems = [];
            foreach ($calculatedDraft['items'] as $calcItem) {
                $existingItem = $existingDraft->items->where('employee_id', $calcItem['employee_id'])->first();
                
                if ($existingItem) {
                    // Use existing draft values (the user's edits)
                    $meta = $existingItem->calculation_meta ?? [];
                    
                    // Get present days from daily attendance table (approved, non-leave records)
                    $employee = Employee::find($calcItem['employee_id']);
                    $dailyAttendances = 0;
                    $totalDailyAttendances = 0;
                    if ($employee) {
                        // Count all records in the date range first
                        $totalDailyAttendances = EmployeeDailyAttendance::where('employee_id', $employee->id)
                            ->whereBetween('date', [$start, $end])
                            ->count();
                        
                        // Count only approved, non-leave records with start_time and end_time
                        $dailyAttendances = EmployeeDailyAttendance::where('employee_id', $employee->id)
                            ->whereBetween('date', [$start, $end])
                            ->where('status', 'approved')
                            ->where(function($query) {
                                $query->where('is_leave', false)
                                      ->orWhereNull('is_leave');
                            })
                            ->whereNotNull('start_time')
                            ->whereNotNull('end_time')
                            ->count();
                    }
                    
                    // ALWAYS use daily attendance count if records exist in the table (even if 0)
                    // Only fallback to EmployeeAttendanceSummary if NO records exist in daily attendance table
                    $freshAttendance = $freshAttendanceSummaries->get($calcItem['employee_id']);
                    if ($totalDailyAttendances > 0) {
                        // Use daily attendance count (even if it's 0 due to conditions)
                        $savedPresentDays = $dailyAttendances;
                    } else {
                        // No records in daily attendance table, fallback to summary
                        $savedPresentDays = $freshAttendance && $freshAttendance->present_days !== null 
                            ? (float) $freshAttendance->present_days 
                            : ($calcItem['present_days'] ?? 0);
                    }
                    $savedTotalDays = $freshAttendance && $freshAttendance->total_days !== null
                        ? (float) $freshAttendance->total_days 
                        : ($calcItem['total_days'] ?? $start->daysInMonth);
                    
                    // Always use calculated values from $calcItem which are based on actual calendar days
                    // This ensures basic and total are calculated correctly using the actual month's calendar days (28/29/30/31)
                    // User can still manually edit these values in the UI if needed
                    $draftItems[] = [
                        'employee_id' => $calcItem['employee_id'],
                        'employee' => $calcItem['employee'],
                        'present_days' => $savedPresentDays, // Always use fresh saved value from EmployeeAttendanceSummary
                        'total_days' => $start->daysInMonth, // Always use actual calendar days
                        'leave_days' => $calcItem['leave_days'],
                        'payable_leave_days' => $calcItem['payable_leave_days'] ?? 0,
                        'non_payable_leave_days' => $calcItem['non_payable_leave_days'] ?? 0,
                        'leave_details' => $calcItem['leave_details'] ?? [],
                        'leave_deduction_amount' => $calcItem['leave_deduction_amount'] ?? 0,
                        'emergency_leave_days' => $calcItem['emergency_leave_days'],
                        'holiday_days' => $calcItem['holiday_days'],
                        'ot_hours' => $existingItem->ot_hours ?? $calcItem['ot_hours'],
                        'ot_amount' => $existingItem->ot_amount ?? $calcItem['ot_amount'],
                        'original_basic' => $meta['original_basic'] ?? $calcItem['original_basic'],
                        'original_total' => $meta['original_total'] ?? $calcItem['original_total'],
                        'basic' => $calcItem['basic'], // Use recalculated value based on actual calendar days
                        'total' => $calcItem['total'], // Use recalculated value based on actual calendar days
                        'credits_total' => $existingItem->credits_total ?? $calcItem['credits_total'],
                        'debits_total' => $existingItem->debits_total ?? $calcItem['debits_total'],
                        'gross' => $existingItem->gross_amount ?? $calcItem['gross'],
                        'net' => $existingItem->net_amount ?? $calcItem['net'],
                        'ratio' => $calcItem['ratio'],
                        'components' => $meta['components'] ?? $calcItem['components'],
                        'is_complete' => $calcItem['is_complete'] ?? true,
                        'total_accounted_days' => $calcItem['total_accounted_days'] ?? 0,
                    ];
                } else {
                    // New employee added since draft - use calculated values
                    $draftItems[] = $calcItem;
                }
            }
            
            $draftData = [
                'items' => $draftItems,
                'total_employees' => count($draftItems),
            ];
        } else {
            // Calculate fresh draft data
            $draftData = $this->calculateDraftData($runMonth);
        }

        // Get enabled salary types for display in calculation details
        $enabledSalaryTypes = SalaryType::where('is_selected', true)
            ->orderBy('entry_type')
            ->orderBy('name')
            ->get();

        // Get all overrides for the month to show actual amounts
        $start = $runMonth->copy()->startOfMonth();
        $allOverrides = SalaryTypeEmployee::whereIn('salary_type_id', $enabledSalaryTypes->pluck('id'))
            ->where(function ($query) use ($start) {
                $query->whereNull('effective_month')
                      ->orWhereDate('effective_month', $start->format('Y-m-d'));
            })
            ->where('is_enabled', true)
            ->get()
            ->groupBy(['salary_type_id', 'employee_id']);

        // Get count of salary runs for this month (excluding draft)
        // Use same format as forMonth scope - direct comparison with formatted date string
        $runMonthFormatted = $runMonth->copy()->startOfMonth()->format('Y-m-d');
        $runCount = SalaryRun::where('run_month', $runMonthFormatted)
            ->where('status', '!=', 'draft')
            ->count();
        
        // Get list of employee IDs that have already been run (excluding draft)
        // Use same format as forMonth scope for consistent comparison
        $runEmployeeIds = SalaryRunItem::whereHas('run', function($query) use ($runMonthFormatted) {
                $query->where('run_month', $runMonthFormatted)
                      ->where('status', '!=', 'draft');
            })
            ->pluck('employee_id')
            ->unique()
            ->toArray();

        return view('hr.salary-runs.preview', compact('draftData', 'runMonth', 'enabledSalaryTypes', 'allOverrides', 'start', 'runCount', 'runEmployeeIds'));
    }

    public function store(Request $request)
    {
        $this->ensureHrAccess();

        $validated = $request->validate([
            'run_month' => ['required', 'date_format:Y-m'],
            'employees' => ['required', 'array'],
            'employees.*.employee_id' => ['required', 'exists:employees,id'],
            'employees.*.basic_amount' => ['nullable', 'numeric', 'min:0'],
            'employees.*.total_amount' => ['nullable', 'numeric', 'min:0'],
            'employees.*.ot_hours' => ['nullable', 'numeric', 'min:0'],
            'employees.*.ot_amount' => ['nullable', 'numeric', 'min:0'],
            'employees.*.present_days' => ['nullable', 'numeric', 'min:0'],
            'employees.*.is_skipped' => ['nullable', 'boolean'],
            'action' => ['nullable', 'in:save_draft,generate'],
        ]);

        $runMonth = Carbon::createFromFormat('Y-m', $validated['run_month'])->startOfMonth();
        $action = $validated['action'] ?? 'generate';

        $salaryRun = null;

        DB::transaction(function () use (&$salaryRun, $runMonth, $validated, $action) {
            // Check if draft already exists for this month
            $existingDraft = SalaryRun::where('run_month', $runMonth)
                ->where('status', 'draft')
                ->first();

            // Check if approved run exists for this month
            $existingApprovedRun = SalaryRun::forMonth($runMonth)
                ->where('status', '!=', 'draft')
                ->first();

            if ($existingDraft) {
                // Update existing draft
                $salaryRun = $existingDraft;
                
                // Delete existing items and their components
                $salaryRun->items->each(function ($item) {
                    $item->components()->delete();
                });
                $salaryRun->items()->delete();
                
                $this->generateItemsForRunWithEdits($salaryRun, $validated['employees'], $action);
                
                // Update status if generating
                if ($action === 'generate') {
                    $salaryRun->update(['status' => 'approved']);
                }
                
                $salaryRun->touch(); // Update timestamp
            } elseif ($existingApprovedRun && $action === 'generate') {
                // If approved run exists, add new items to it (only for employees not already run)
                // The generateItemsForRunWithEdits method will skip already run employees
                $salaryRun = $existingApprovedRun;
                $this->generateItemsForRunWithEdits($salaryRun, $validated['employees'], $action);
            } else {
                // Create new run
                $salaryRun = SalaryRun::create([
                    'run_month' => $runMonth,
                    'status' => $action === 'generate' ? 'approved' : 'draft', // Set status based on action
                    'created_by' => Auth::id(),
                ]);

                $this->generateItemsForRunWithEdits($salaryRun, $validated['employees'], $action);
            }
        });
        
        // Update status after generation if action is 'generate' (only if not already approved)
        if ($action === 'generate' && $salaryRun->status === 'draft') {
            $salaryRun->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);
        }

        if ($action === 'save_draft') {
            // Redirect back to preview page with run_month to continue editing
            // Use GET request with query parameter
            return redirect()
                ->route('hr.salary-runs.preview', ['run_month' => $validated['run_month']])
                ->with('success', 'Draft saved successfully. You can continue editing or generate the salary run later.');
        }

        return redirect()
            ->route('hr.salary-runs.show', $salaryRun)
            ->with('success', 'Salary run generated successfully.');
    }

    public function show(SalaryRun $salaryRun)
    {
        $this->ensureHrAccess();
        $salaryRun->load(['items.employee.department', 'items.components.salaryType']);
        
        // Load attendance summaries for the run month
        $startDate = $salaryRun->run_month->copy()->startOfMonth();
        $endDate = $salaryRun->run_month->copy()->endOfMonth();
        $attendanceSummaries = EmployeeAttendanceSummary::whereIn('employee_id', $salaryRun->items->pluck('employee_id'))
            ->where('month', $startDate->format('Y-m-d'))
            ->get()
            ->keyBy('employee_id');

        // Get leaves and emergency leaves for completeness check
        $leaves = LeaveApplication::where('status', 'approved')
            ->whereIn('employee_id', $salaryRun->items->pluck('employee_id'))
            ->where(function($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                      ->orWhereBetween('end_date', [$startDate, $endDate])
                      ->orWhere(function($q) use ($startDate, $endDate) {
                          $q->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                      });
            })
            ->with('leaveTypes')
            ->get()
            ->groupBy('employee_id');

        $emergencyLeaves = EmployeeEmergencyLeave::where('status', 'approved')
            ->whereIn('employee_id', $salaryRun->items->pluck('employee_id'))
            ->whereBetween('leave_date', [$startDate, $endDate])
            ->get()
            ->groupBy('employee_id');

        // Since we already filter for complete employees when generating salary run,
        // we should show all processed items. However, if needed, we can still filter here.
        // For now, show all items that were processed (they are already complete since we filtered during generation)
        // No need to filter again - show all items that were successfully processed

        // Get enabled salary types for display
        $enabledSalaryTypes = SalaryType::where('is_selected', true)
            ->orderBy('entry_type')
            ->orderBy('name')
            ->get();

        return view('hr.salary-runs.show', compact('salaryRun', 'attendanceSummaries', 'enabledSalaryTypes', 'startDate', 'endDate'));
    }

    public function toggleItem(SalaryRun $salaryRun, SalaryRunItem $item)
    {
        $this->ensureHrAccess();
        $this->ensureRunUnlocked($salaryRun);

        if ($item->salary_run_id !== $salaryRun->id) {
            abort(404);
        }

        $item->update(['is_skipped' => !$item->is_skipped]);
        $this->refreshRunTotals($salaryRun);

        return back()->with('success', 'Employee status updated.');
    }

    public function approve(SalaryRun $salaryRun)
    {
        $this->ensureHrAccess();
        $this->ensureRunUnlocked($salaryRun);

        if ($salaryRun->items()->where('is_skipped', false)->count() === 0) {
            return back()->with('error', 'Cannot approve an empty salary run.');
        }

        $salaryRun->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Salary run approved.');
    }

    public function lock(SalaryRun $salaryRun)
    {
        $this->ensureHrAccess();

        if (!$salaryRun->isApproved()) {
            return back()->with('error', 'Salary run must be approved before locking.');
        }

        $salaryRun->update([
            'status' => 'locked',
            'locked_at' => now(),
        ]);

        return back()->with('success', 'Salary run locked.');
    }

    public function exportCsv(SalaryRun $salaryRun): StreamedResponse
    {
        $this->ensureHrAccess();

        $filename = 'salary-run-' . $salaryRun->run_month->format('Y-m') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $columns = [
            'Employee ID', 'Employee Name', 'Basic', 'Total', 'OT Hours', 'OT Amount',
            'Credits', 'Debits', 'PF', 'ESI', 'Gross', 'Net',
        ];

        $callback = function () use ($salaryRun, $columns) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $columns);

            foreach ($salaryRun->items()->with('employee')->get() as $item) {
                fputcsv($handle, [
                    $item->employee->employee_id ?? '',
                    $item->employee->name ?? '',
                    $item->basic_amount,
                    $item->total_amount,
                    $item->ot_hours,
                    $item->ot_amount,
                    $item->credits_total,
                    $item->debits_total,
                    $item->pf_amount,
                    $item->esi_amount,
                    $item->gross_amount,
                    $item->net_amount,
                ]);
            }

            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, $headers);
    }

    public function exportPdf(SalaryRun $salaryRun)
    {
        $this->ensureHrAccess();
        $salaryRun->load(['items.employee', 'items.components.salaryType']);
        
        // Load attendance summaries for the run month
        $startDate = $salaryRun->run_month->copy()->startOfMonth();
        $attendanceSummaries = EmployeeAttendanceSummary::whereIn('employee_id', $salaryRun->items->pluck('employee_id'))
            ->where('month', $startDate->format('Y-m-d'))
            ->get()
            ->keyBy('employee_id');

        $html = view('hr.salary-runs.export-pdf', compact('salaryRun', 'attendanceSummaries'))->render();

        // Generate PDF filename
        $filename = 'salary-run-' . $salaryRun->run_month->format('Y-m') . '.pdf';
        
        // Check if DomPDF is available
        $dompdfAvailable = false;
        $pdf = null;
        
        // Check if facade class exists
        if (class_exists('\Barryvdh\DomPDF\Facade\Pdf')) {
            $dompdfAvailable = true;
            try {
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
                $pdf->setPaper('a4', 'landscape');
                $pdf->setOption('enable-local-file-access', true);
            } catch (\Exception $e) {
                \Log::error('DomPDF Facade Error: ' . $e->getMessage());
                $pdf = null;
            }
        }
        // Check if service container has dompdf.wrapper
        elseif (app()->bound('dompdf.wrapper')) {
            $dompdfAvailable = true;
            try {
                $pdf = app('dompdf.wrapper');
                $pdf->loadHTML($html);
                $pdf->setPaper('a4', 'landscape');
            } catch (\Exception $e) {
                \Log::error('DomPDF Service Error: ' . $e->getMessage());
                $pdf = null;
            }
        }
        
        // If PDF object created successfully, force download
        if ($pdf && $dompdfAvailable) {
            try {
                $pdfContent = $pdf->output();
                
                return response($pdfContent, 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                    'Content-Length' => strlen($pdfContent),
                    'Content-Transfer-Encoding' => 'binary',
                    'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
                    'Pragma' => 'public',
                    'Expires' => '0',
                ]);
            } catch (\Exception $e) {
                \Log::error('PDF Output Error: ' . $e->getMessage());
            }
        }

        // Fallback: DomPDF not available - return HTML with auto print dialog
        // No alert/error message, directly open print dialog
        $htmlWithPrint = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Salary Run - ' . $salaryRun->run_month->format('F Y') . '</title>
            <style>
                @media print {
                    @page { margin: 0.5cm; size: A4 landscape; }
                    body { margin: 0; padding: 10px; }
                    table { page-break-inside: avoid; font-size: 8px; }
                }
            </style>
        </head>
        <body>
            ' . $html . '
            <script>
                // Auto-trigger print dialog immediately (no alert)
                window.onload = function() {
                    setTimeout(function() {
                        window.print();
                    }, 500);
                };
            </script>
        </body>
        </html>';
        
        return response($htmlWithPrint, 200, [
            'Content-Type' => 'text/html; charset=utf-8',
            'Content-Disposition' => 'inline; filename="salary-run-' . $salaryRun->run_month->format('Y-m') . '.html"',
        ]);
    }

    private function generateItemsForRun(SalaryRun $salaryRun): void
    {
        $start = $salaryRun->run_month->copy()->startOfMonth();
        $end = $salaryRun->run_month->copy()->endOfMonth();

        $employees = Employee::approved()->active()->with('department')->get();
        $salaryTypes = SalaryType::where('is_selected', true)->get();
        $overrides = SalaryTypeEmployee::whereIn('salary_type_id', $salaryTypes->pluck('id'))
            ->where(function ($query) use ($start) {
                $query->whereNull('effective_month')
                      ->orWhereDate('effective_month', $start->format('Y-m-d'));
            })
            ->with('project') // Load project relationship
            ->orderByRaw('CASE WHEN effective_month IS NULL THEN 1 ELSE 0 END')
            ->get()
            ->groupBy('salary_type_id');
        $attendanceSummaries = EmployeeAttendanceSummary::whereIn('employee_id', $employees->pluck('id'))
            ->whereBetween('month', [$start, $start])
            ->get()
            ->keyBy('employee_id');

        $itemsInserted = 0;

        foreach ($employees as $employee) {
            $salaryRecord = $employee->getSalaryForDate($start);
            if (!$salaryRecord) {
                continue;
            }

            // Get attendance - ONLY use saved days from EmployeeAttendanceSummary table (NO auto-calculation)
            $attendance = $attendanceSummaries->get($employee->id);
            
            // Calculate salary ratio using SAVED present_days from database (manually entered by HR)
            // Use actual calendar days of the month (28, 29, 30, or 31) instead of stored total_days
            $ratio = 1;
            if ($attendance && $attendance->present_days !== null) {
                // Use saved present_days (NOT auto-calculated from daily attendance)
                $savedPresentDays = (float) $attendance->present_days;
                $actualCalendarDays = $start->daysInMonth;
                $ratio = min($savedPresentDays / $actualCalendarDays, 1);
            }

            $originalBasic = (float) $salaryRecord->amount;
            $originalTotal = (float) ($salaryRecord->total_amount ?? $salaryRecord->amount);
            
            // Calculate basic and total salary based on saved present_days ratio
            $basic = round($originalBasic * $ratio, 2);
            $total = round($originalTotal * $ratio, 2);


            // Get salary type components (credits and debits) - no hardcoded calculations
            // Credits calculate with original basic, debits calculate with new basic (attendance-adjusted)
            // Credits are adjusted by attendance ratio (present days / total days)
            $components = $this->buildComponentsForEmployee($employee, $salaryTypes, $overrides, $start, $basic, $originalBasic, $ratio);

            // Calculate gross for ESIC recalculation (matching preview JavaScript)
            $creditsTotal = $components['credits'];
            $otherAllowance = round($total - ($basic + $creditsTotal), 2);
            $gross = round($basic + $creditsTotal + $otherAllowance, 2);


            // Filter out ESIC for employees with original_total > 21000
            $filteredBreakdown = [];
            foreach ($components['breakdown'] as $comp) {
                $typeNameLower = strtolower($comp['name'] ?? '');
                $isESIC = (strpos($typeNameLower, 'esic') !== false) && 
                         (strpos($typeNameLower, 'employee contribution') !== false || 
                          strpos($typeNameLower, 'emp contribution') !== false ||
                          strpos($typeNameLower, 'contribution') !== false);
                
                // Skip ESIC if original total salary > 21000
                if ($isESIC && $originalTotal > 21000) {
                    continue; // Don't include ESIC in calculations
                }
                
                $filteredBreakdown[] = $comp;
            }
            
            // Recalculate credits and debits from filtered breakdown
            $creditsTotal = 0;
            $debitsTotal = 0;
            foreach ($filteredBreakdown as $comp) {
                if ($comp['entry_type'] === 'credit') {
                    $creditsTotal += $comp['amount'];
                } else {
                    $debitsTotal += $comp['amount'];
                }
            }
            $creditsTotal = round($creditsTotal, 2);
            $debitsTotal = round($debitsTotal, 2);

            // Recalculate EPF based on adjusted basic (matching preview JavaScript logic)
            // EPF should be calculated as 12% of adjusted basic salary
            foreach ($filteredBreakdown as &$comp) {
                $typeNameLower = strtolower($comp['name'] ?? '');
                $isEPF = (strpos($typeNameLower, 'epf') !== false ||
                         strpos($typeNameLower, 'provident fund') !== false) &&
                        (strpos($typeNameLower, 'employee contribution') !== false ||
                         strpos($typeNameLower, 'emp contribution') !== false ||
                         strpos($typeNameLower, 'contribution') !== false);

                if ($isEPF && $basic > 0) {
                    // Recalculate EPF using adjusted basic (matching preview logic: 12% of adjustedBasic)
                    $comp['amount'] = round($basic * (12 / 100), 2);

                    \Log::info('EPF Recalculation for Preview', [
                        'employee_id' => $employee->id,
                        'adjusted_basic' => $basic,
                        'recalculated_epf' => $comp['amount']
                    ]);
                }
            }

            // Update components breakdown to use filtered version
            $components['breakdown'] = $filteredBreakdown;
            $components['credits'] = $creditsTotal;
            $components['debits'] = $debitsTotal;

            $otData = $this->calculateOvertimeForEmployee($employee, $start, $end, $total);

            // Calculate OTHER ALLOWANCE = total - (basic + credits_total)
            // Using attendance-adjusted values: total and basic (not original)
            // Credits total is already in original form, but we use it directly without adjustment
            $otherAllowance = round($total - ($basic + $creditsTotal), 2);
            // OTHER ALLOWANCE is already attendance-adjusted (since total and basic are adjusted)
            $adjustedOtherAllowance = $otherAllowance;

            // Calculate leave days, emergency leave days, and holidays
            $leaves = LeaveApplication::where('status', 'approved')
                ->where('employee_id', $employee->id)
                ->where(function($query) use ($start, $end) {
                    $query->whereBetween('start_date', [$start, $end])
                          ->orWhereBetween('end_date', [$start, $end])
                          ->orWhere(function($q) use ($start, $end) {
                              $q->where('start_date', '<=', $start)
                                ->where('end_date', '>=', $end);
                          });
                })
                ->get();
            
            $leaveDays = 0;
            foreach ($leaves as $leave) {
                $leaveStart = max($leave->start_date, $start);
                $leaveEnd = min($leave->end_date, $end);
                $daysInMonth = $leaveStart->diffInDays($leaveEnd) + 1;
                $leaveDays += $daysInMonth;
            }
            
            $emergencyLeaves = EmployeeEmergencyLeave::where('status', 'approved')
                ->where('employee_id', $employee->id)
                ->whereBetween('leave_date', [$start, $end])
                ->get();
            $emergencyLeaveDays = $emergencyLeaves->count();
            
            $holidayCalendars = HolidayCalendar::whereBetween('holiday_date', [$start, $end])->get();
            $employeeHolidays = EmployeeHoliday::whereIn('holiday_calendar_id', $holidayCalendars->pluck('id'))
                ->where('employee_id', $employee->id)
                ->get();
            $holidayDays = $employeeHolidays->count();
            
            $presentDays = $attendance ? (float) $attendance->present_days : 0;
            $totalDays = $start->daysInMonth;
            $leaveDeductionAmount = 0; // Leave deduction is not subtracted from net, but stored for reference

            // Gross = Adjusted Basic + Sum of all Credit amounts + OTHER ALLOWANCE (all adjusted by attendance ratio)
            $gross = round($basic + $creditsTotal + $adjustedOtherAllowance);
            // Net = Gross - Debits + OT Amount - Attendance Deduction (round to nearest whole number)
            // Note: Leave Deduction is NOT subtracted from net because all calculations are already based on present days
            // Attendance Deduction IS subtracted from net (based on actual working hours shortfall)
            $net = round($gross - $debitsTotal + $otData['amount'] - $attendanceDeductionAmount);

            // Extract individual component amounts from the components breakdown
            $componentAmounts = $this->extractComponentAmounts($components['breakdown']);

            $item = SalaryRunItem::create([
                'salary_run_id' => $salaryRun->id,
                'employee_id' => $employee->id,
                'present_days' => $presentDays,
                'total_days' => $totalDays,
                'leave_days' => $leaveDays,
                'emergency_leave_days' => $emergencyLeaveDays,
                'holiday_days' => $holidayDays,
                'leave_deduction_amount' => $leaveDeductionAmount,
                'basic_amount' => $basic,
                'hra_amount' => $componentAmounts['hra_amount'],
                'conveyance_amount' => $componentAmounts['conveyance_amount'],
                'medical_amount' => $componentAmounts['medical_amount'],
                'mobile_recharge_amount' => $componentAmounts['mobile_recharge_amount'],
                'fooding_allowance_amount' => $componentAmounts['fooding_allowance_amount'],
                'outstation_allowance_amount' => $componentAmounts['outstation_allowance_amount'],
                'other_allowance_amount' => $adjustedOtherAllowance,
                'total_amount' => $total,
                'credits_total' => $creditsTotal,
                'debits_total' => $debitsTotal,
                'ot_hours' => $otData['hours'],
                'ot_amount' => $otData['amount'],
                'pf_amount' => $componentAmounts['pf_amount'],
                'esi_amount' => $componentAmounts['esi_amount'],
                'professional_tax_amount' => $componentAmounts['professional_tax_amount'],
                'gross_amount' => $gross,
                'net_amount' => $net,
                'calculation_meta' => [
                    'original_basic' => $originalBasic,
                    'original_total' => $originalTotal,
                    'attendance_cut_total' => max($originalTotal - $total, 0),
                    'components' => $components['breakdown'],
                    'ot_entries' => $otData['entries']->pluck('id')->all(),
                    'attendance' => [
                        'present_days' => $presentDays,
                        'total_days' => $totalDays,
                        'ratio' => $ratio,
                    ],
                ],
            ]);

            $this->storeComponentLines($item, $components['breakdown'], 0, 0, 0, $otData['amount'], $total);
            $itemsInserted++;
        }

        $salaryRun->update([
            'total_employees' => $employees->count(),
            'processed_employees' => $itemsInserted,
            'total_gross' => $salaryRun->items()->sum('gross_amount'),
            'total_net' => $salaryRun->items()->sum('net_amount'),
        ]);
    }

    private function buildComponentsForEmployee(Employee $employee, Collection $salaryTypes, Collection $overrides, Carbon $runMonth, float $basicSalary = 0, float $originalBasicSalary = null, float $attendanceRatio = 1): array
    {
        $breakdown = [];
        $credits = 0;
        $debits = 0;
        $runMonthStr = $runMonth->format('Y-m');
        
        // For credits: Percentage-based credits use NEW basic (attendance-adjusted) with percentage from database
        //              Fixed amount credits use original basic (with attendance ratio applied)
        // For debits: Always use new basic (attendance-adjusted)
        // Percentage-based credits calculate on new basic (attendance-adjusted), not original basic
        // If basicSalary is 0 or not set, calculate it from originalBasicSalary and attendanceRatio
        if ($basicSalary <= 0 && $originalBasicSalary !== null) {
            $basicSalary = round($originalBasicSalary * $attendanceRatio, 2);
        }
        $creditBasicSalary = $basicSalary > 0 ? $basicSalary : ($originalBasicSalary ?? 0); // New basic (attendance-adjusted) for percentage-based credits
        $debitBasicSalary = $basicSalary > 0 ? $basicSalary : ($originalBasicSalary ?? 0); // New basic (attendance-adjusted) for all debits


        foreach ($salaryTypes as $type) {
            // Get all overrides for this employee and salary type
            $employeeOverrides = collect();
            if (isset($overrides[$type->id])) {
                $overrideCollection = $overrides[$type->id];
                $employeeOverrides = $overrideCollection->filter(function ($item) use ($employee) {
                    return $item->employee_id === $employee->id;
                });
            }
            
            // Priority logic for amount (matching Employee Settings page exactly):
            // 1. If specific month, first check for month-specific override by effective_month
            // 2. If not found, check for "always" override (null effective_month)
            $amountOverride = null;
            if ($employeeOverrides->isNotEmpty()) {
                $runMonthStr = $runMonth->format('Y-m');
                
                // Check for month-specific override by effective_month
                $amountOverride = $employeeOverrides->first(function($item) use ($runMonthStr) {
                    if (is_null($item->effective_month)) {
                        return false;
                    }
                    // Handle both Carbon instance and date string
                    $effectiveMonthStr = $item->effective_month instanceof Carbon 
                        ? $item->effective_month->format('Y-m')
                        : Carbon::parse($item->effective_month)->format('Y-m');
                    return $effectiveMonthStr === $runMonthStr;
                });
                
                // If no month-specific override, check for "always" override
                if (!$amountOverride) {
                    $amountOverride = $employeeOverrides->first(function($item) {
                        return is_null($item->effective_month);
                    });
                }
            }
            
            // Calculate amount for this salary type
            // Priority: Non-project override first, then project-based overrides, then global
            $amount = 0;
            $source = 'global';
            $percentage = null; // Track if this is percentage-based
            $isPercentageBased = false;
            
            if ($employeeOverrides->isNotEmpty()) {
                // First check for non-project override (project_id = NULL) - matching Employee Settings logic
                // If non-project override exists, use ONLY that (don't mix with project-based ones)
                
                // Find non-project amount override (by effective_month priority)
                // Priority: 1. Month-specific override (effective_month === runMonthStr)
                //           2. Always override (effective_month === null)
                $nonProjectAmountOverride = null;
                
                // First, check for month-specific override
                $nonProjectAmountOverride = $employeeOverrides->first(function($item) use ($runMonthStr) {
                    if (!is_null($item->project_id)) {
                        return false;
                    }
                    if (is_null($item->effective_month)) {
                        return false; // Skip always overrides for now
                    }
                    $effectiveMonthStr = $item->effective_month instanceof Carbon 
                        ? $item->effective_month->format('Y-m')
                        : Carbon::parse($item->effective_month)->format('Y-m');
                    return $effectiveMonthStr === $runMonthStr;
                });
                
                // If no month-specific override found, check for always override
                if (!$nonProjectAmountOverride) {
                    $nonProjectAmountOverride = $employeeOverrides->first(function($item) {
                        return is_null($item->project_id) && is_null($item->effective_month);
                    });
                }
                
                if ($nonProjectAmountOverride && $nonProjectAmountOverride->amount > 0) {
                    // Check if non-project override is enabled (by enabled_month priority, separate from amount)
                    $nonProjectEnabledOverride = $employeeOverrides->first(function($item) use ($runMonthStr) {
                        if (!is_null($item->project_id)) {
                            return false;
                        }
                        return $item->enabled_month === $runMonthStr;
                    });
                    
                    // If no month-specific, check for always non-project enabled override
                    if (!$nonProjectEnabledOverride) {
                        $nonProjectEnabledOverride = $employeeOverrides->first(function($item) {
                            return is_null($item->project_id) && is_null($item->enabled_month);
                        });
                    }
                    
                    // Determine if non-project override is enabled
                    $isNonProjectEnabled = true; // Default
                    if ($nonProjectEnabledOverride) {
                        $isNonProjectEnabled = (bool) $nonProjectEnabledOverride->is_enabled;
                    }
                    
                    if ($isNonProjectEnabled) {
                        // Check if percentage is set, if yes calculate from basic salary, otherwise use direct amount
                        // For credits: If percentage-based, use NEW basic (attendance-adjusted); otherwise use original basic for fixed amount
                        // For debits: Always use new basic
                        if ($nonProjectAmountOverride->percentage !== null && $nonProjectAmountOverride->percentage > 0) {
                            // Percentage-based: For credits, use NEW basic (attendance-adjusted); for debits, use new basic
                            $basicToUse = $type->entry_type === 'credit' ? $creditBasicSalary : $debitBasicSalary;
                            // Calculate amount from percentage: (Basic Salary * percentage) / 100
                            $percentage = (float) $nonProjectAmountOverride->percentage;
                            $isPercentageBased = true;
                            $amount = round(($basicToUse * $percentage) / 100, 2);
                            
                            // Debug: Log percentage-based credit calculation
                            if ($type->entry_type === 'credit') {
                                \Log::info('Percentage Credit Calculation', [
                                    'employee_id' => $employee->id,
                                    'salary_type_id' => $type->id,
                                    'salary_type_name' => $type->name,
                                    'basicSalary_param' => $basicSalary,
                                    'originalBasicSalary_param' => $originalBasicSalary,
                                    'attendanceRatio' => $attendanceRatio,
                                    'creditBasicSalary' => $creditBasicSalary,
                                    'basicToUse' => $basicToUse,
                                    'percentage' => $percentage,
                                    'calculated_amount' => $amount,
                                    'formula' => "($basicToUse * $percentage) / 100 = $amount",
                                ]);
                            }
                        } else {
                            // Fixed amount: For credits, use original basic (with attendance ratio); for debits, use new basic
                            // Note: Fixed amount credits still use original basic, only percentage-based use new basic
                            $basicToUse = $type->entry_type === 'credit' ? ($originalBasicSalary ?? $basicSalary) : $debitBasicSalary;
                            // Use direct amount when percentage is NULL
                            $amount = (float) $nonProjectAmountOverride->amount;
                            $isPercentageBased = false;
                        }
                        $source = 'override';
                    }
                }
                
                // If no non-project override found or it's disabled, check for project-based overrides
                if ($amount == 0) {
                    // Get all project-based overrides for the month/always
                    $projectBasedOverrides = $employeeOverrides->filter(function($item) use ($runMonthStr) {
                        // Must have a project_id (exclude non-project)
                        if (is_null($item->project_id)) {
                            return false;
                        }
                        
                        // Check if effective_month matches the run month or is null (always)
                        $monthMatches = false;
                        if (is_null($item->effective_month)) {
                            $monthMatches = true; // Always override
                        } else {
                            $effectiveMonthStr = $item->effective_month instanceof Carbon 
                                ? $item->effective_month->format('Y-m')
                                : Carbon::parse($item->effective_month)->format('Y-m');
                            $monthMatches = $effectiveMonthStr === $runMonthStr;
                        }
                        
                        if (!$monthMatches) {
                            return false;
                        }
                        
                        // Check if this project override is enabled for the current month
                        // Priority: Check if enabled_month matches current month, then check is_enabled
                        $projectEnabledOverride = null;
                        // First check for month-specific enabled override for this project
                        $projectEnabledOverride = $employeeOverrides->first(function($override) use ($item, $runMonthStr) {
                            return $override->project_id == $item->project_id 
                                && $override->enabled_month === $runMonthStr;
                        });
                        
                        // If no month-specific, check for always enabled override for this project
                        if (!$projectEnabledOverride) {
                            $projectEnabledOverride = $employeeOverrides->first(function($override) use ($item) {
                                return $override->project_id == $item->project_id 
                                    && is_null($override->enabled_month);
                            });
                        }
                        
                        // Determine enabled status
                        $isProjectOverrideEnabled = true; // Default
                        if ($projectEnabledOverride) {
                            // Use the enabled override's is_enabled status
                            $isProjectOverrideEnabled = (bool) $projectEnabledOverride->is_enabled;
                        } elseif ($item->enabled_month === $runMonthStr || is_null($item->enabled_month)) {
                            // This override's enabled_month applies to current month, use its is_enabled
                            $isProjectOverrideEnabled = (bool) $item->is_enabled;
                        }
                        // If enabled_month doesn't match and no always override, default to enabled (true)
                        
                        return $monthMatches && $isProjectOverrideEnabled && $item->amount > 0;
                    });
                    
                    if ($projectBasedOverrides->isNotEmpty()) {
                        // Sum all project-based overrides (employee can work on multiple projects)
                        // For each override, check if percentage is set, calculate from basic salary, otherwise use direct amount
                        // For credits: If percentage-based, use ORIGINAL basic; otherwise use original basic for fixed amount
                        // For debits: Always use new basic
                        $amount = 0;
                        $totalPercentage = 0;
                        $hasPercentage = false;
                        foreach ($projectBasedOverrides as $projectOverride) {
                            if ($projectOverride->percentage !== null && $projectOverride->percentage > 0) {
                                // Percentage-based: For credits, use NEW basic (attendance-adjusted); for debits, use new basic
                                $basicToUse = $type->entry_type === 'credit' ? $creditBasicSalary : $debitBasicSalary;
                                // Calculate amount from percentage: (Basic Salary * percentage) / 100
                                $totalPercentage += (float) $projectOverride->percentage;
                                $hasPercentage = true;
                                $calculatedAmount = round(($basicToUse * (float) $projectOverride->percentage) / 100, 2);
                                $amount += $calculatedAmount;
                                
                                // Debug: Log percentage-based credit calculation for project overrides
                                if ($type->entry_type === 'credit') {
                                    \Log::info('Percentage Credit Calculation (Project Override)', [
                                        'employee_id' => $employee->id,
                                        'salary_type_id' => $type->id,
                                        'salary_type_name' => $type->name,
                                        'project_id' => $projectOverride->project_id,
                                        'creditBasicSalary' => $creditBasicSalary,
                                        'basicToUse' => $basicToUse,
                                        'percentage' => $projectOverride->percentage,
                                        'calculated_amount' => $calculatedAmount,
                                        'formula' => "($basicToUse * {$projectOverride->percentage}) / 100 = $calculatedAmount",
                                    ]);
                                }
                            } else {
                                // Fixed amount: For credits, use original basic (with attendance ratio); for debits, use new basic
                                // Note: Fixed amount credits still use original basic, only percentage-based use new basic
                                $basicToUse = $type->entry_type === 'credit' ? ($originalBasicSalary ?? $basicSalary) : $debitBasicSalary;
                                // Use direct amount when percentage is NULL
                                $amount += (float) $projectOverride->amount;
                            }
                        }
                        if ($hasPercentage) {
                            $percentage = $totalPercentage;
                            $isPercentageBased = true;
                        }
                        $source = 'override';
                    }
                }
            }
            
            // If still no amount found and salary type has global amount, use it
            // Check if there's a global percentage set (in case no override exists but percentage is set globally)
            // Note: Global percentage would be in overrides with no employee_id, but we're checking employee-specific overrides above
            // So if amount is still 0, check for global fixed amount
            if ($amount == 0 && ($type->amount ?? 0) > 0) {
                $amount = (float) ($type->amount ?? 0);
                $source = 'global';
                $isPercentageBased = false; // Global amount is fixed, not percentage
            }
            
            // Apply attendance ratio to fixed amounts (Global and Override)
            // Percentage-based amounts are already calculated on adjusted basic, 
            // but fixed amounts took the full value. We must adjust them here.
            if (!$isPercentageBased && $amount > 0) {
                // Apply ratio to fixed credits and debits to ensure they stay proportional to attendance
                $amount = $amount * $attendanceRatio;
            }
            
            // Always include in breakdown (even if 0) so it shows in preview
            $breakdown[] = [
                'salary_type_id' => $type->id,
                'name' => $type->name,
                'entry_type' => $type->entry_type,
                'amount' => round($amount, 2),
                'source' => $source,
                'project_name' => null, // We sum all projects, so no specific project name
                'percentage' => $percentage,
                'is_percentage_based' => $isPercentageBased,
            ];
        }
        
        // Calculate credits and debits from breakdown array
        foreach ($breakdown as $component) {
            if ($component['entry_type'] === 'credit') {
                $credits += $component['amount'];
            } else {
                $debits += $component['amount'];
            }
        }

        return [
            'breakdown' => $breakdown,
            'credits' => round($credits, 2),
            'debits' => round($debits, 2),
        ];
    }

    /**
     * Calculate attendance-based deduction for an employee
     * 
     * @param Employee $employee
     * @param Carbon $start Start of month
     * @param Carbon $end End of month
     * @param float $totalSalary Total salary for daily rate calculation
     * @param float $otHours Total OT hours for the month
     * @param float $payableLeaveDays Payable leave days to add to present days for expected hours calculation
     * @return array ['deduction_hours' => float, 'deduction_amount' => float, 'present_days' => int, 'expected_hours' => float, 'actual_hours' => float]
     */
    private function calculateAttendanceDeduction(Employee $employee, Carbon $start, Carbon $end, float $totalSalary, float $otHours = 0, float $payableLeaveDays = 0, float $totalLeaveDays = 0): array
    {
        // Get holidays for the employee first (needed to exclude from present days)
        $holidayCalendars = HolidayCalendar::whereBetween('holiday_date', [$start, $end])->get();
        $employeeHolidayIds = EmployeeHoliday::where('employee_id', $employee->id)
            ->whereIn('holiday_calendar_id', $holidayCalendars->pluck('id'))
            ->pluck('holiday_calendar_id')
            ->toArray();
        $employeeHolidays = $holidayCalendars->whereIn('id', $employeeHolidayIds)
            ->keyBy(function($holiday) {
                return $holiday->holiday_date->format('Y-m-d');
            });
        
        // Get approved attendances for the month (non-leave)
        // Exclude Sundays AND Holidays from present days count since we handle them separately
        $attendances = EmployeeDailyAttendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$start, $end])
            ->where('status', 'approved')
            ->where(function($query) {
                $query->where('is_leave', false)
                      ->orWhereNull('is_leave');
            })
            ->whereNotNull('start_time')
            ->whereNotNull('end_time')
            ->get()
            ->filter(function($attendance) use ($employeeHolidays) {
                $date = $attendance->date;
                $attendanceDateStr = null;
                
                // Parse date to get string format
                if ($date instanceof \Carbon\Carbon) {
                    $attendanceDateStr = $date->format('Y-m-d');
                    $isSunday = $date->dayOfWeek === Carbon::SUNDAY;
                } elseif (is_string($date)) {
                    try {
                        $carbonDate = Carbon::parse($date);
                        $attendanceDateStr = $carbonDate->format('Y-m-d');
                        $isSunday = $carbonDate->dayOfWeek === Carbon::SUNDAY;
                    } catch (\Exception $e) {
                        return true; // Include if can't parse
                    }
                } else {
                    return true; // Include if unknown format
                }
                
                // Exclude Sundays from present days count
                if ($isSunday) {
                    return false;
                }
                
                // Exclude holidays from present days count (holidays are counted separately in holidays_count)
                // Note: Sunday holidays are already excluded above, so we only need to check non-Sunday holidays
                if ($employeeHolidays->has($attendanceDateStr)) {
                    return false; // Exclude holiday (will be counted in holidays_count)
                }
                
                return true; // Include normal working days
            });

        // Count present days (excluding Sundays and Holidays)
        // Note: If employee is present on a holiday, that day is NOT counted here (will be counted in holidays_count)
        // Note: If employee is present on a Sunday, that day is NOT counted here (will be counted in sundays_count)
        $presentDays = $attendances->count();
        
        // Get Sunday attendances separately for OT calculation
        // First get all attendances, then filter for Sundays
        $allAttendances = EmployeeDailyAttendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$start, $end])
            ->where('status', 'approved')
            ->where(function($query) {
                $query->where('is_leave', false)
                      ->orWhereNull('is_leave');
            })
            ->whereNotNull('start_time')
            ->whereNotNull('end_time')
            ->get();
        
        // Filter for Sundays - handle both Carbon instances and date strings
        $sundayAttendances = $allAttendances->filter(function($attendance) {
            $date = $attendance->date;
            if ($date instanceof \Carbon\Carbon) {
                return $date->dayOfWeek === Carbon::SUNDAY;
            } elseif (is_string($date)) {
                $carbonDate = Carbon::parse($date);
                return $carbonDate->dayOfWeek === Carbon::SUNDAY;
            }
            return false;
        });

        // Get shift for the month (use start date, but handle shift changes)
        // For simplicity, use the shift active at the start of the month
        $activeShift = $employee->getActiveShiftForDate($start);
        
        if (!$activeShift) {
            // No shift found, return zero deduction
            return [
                'deduction_hours' => 0,
                'deduction_amount' => 0,
                'present_days' => $presentDays,
                'expected_hours' => 0,
                'actual_hours' => 0,
                'actual_net_hours' => 0,
                'shortfall_hours' => 0,
                'sunday_ot_amount' => 0,
                'sundays_count' => 0,
                'sundays_present_count' => 0,
            ];
        }
        
        // Don't return early if presentDays is 0 - we still need to calculate Sundays
        // Even if there are no non-Sunday present days, Sundays should still be counted

        $workingHours = (float) $activeShift->total_working_hours;
        $bufferTime = (float) ($activeShift->buffer_time ?? 0);

        // Calculate expected hours
        // Base expected days: present days (excluding Sundays/holidays) + payable leave days
        // Sundays and holidays will be added separately only if they're NOT on leave
        // If they're on leave, they're already in payableLeaveDays
        $baseExpectedDays = $presentDays + $payableLeaveDays;
        $baseExpectedHours = $baseExpectedDays * $workingHours;

        // Calculate actual hours from attendance records
        $actualHours = 0;
        foreach ($attendances as $attendance) {
            // Parse date and time properly - start_time and end_time are TIME strings (H:i:s format)
            $dateStr = $attendance->date->format('Y-m-d');
            
            // Get time strings - Laravel TIME columns return strings like "09:00:00"
            $startTimeStr = $attendance->start_time;
            $endTimeStr = $attendance->end_time;
            
            // Ensure they are strings (in case of any casting issues)
            if (is_object($startTimeStr)) {
                $startTimeStr = $startTimeStr->format('H:i:s');
            } else {
                $startTimeStr = (string) $startTimeStr;
            }
            
            if (is_object($endTimeStr)) {
                $endTimeStr = $endTimeStr->format('H:i:s');
            } else {
                $endTimeStr = (string) $endTimeStr;
            }
            
            // Create Carbon instances with proper timezone
            // Format: "2026-02-01 09:00:00"
            $startTime = Carbon::createFromFormat('Y-m-d H:i:s', $dateStr . ' ' . $startTimeStr, 'Asia/Kolkata');
            $endTime = Carbon::createFromFormat('Y-m-d H:i:s', $dateStr . ' ' . $endTimeStr, 'Asia/Kolkata');
            
            // Handle next day scenario (if end_time is before start_time, it's next day)
            if ($endTime->lt($startTime)) {
                $endTime->addDay();
            }
            
            // Calculate hours with decimal precision
            // diffInSeconds always returns positive value (absolute difference)
            // We want: end_time - start_time, so ensure endTime > startTime
            $diffInSeconds = $endTime->diffInSeconds($startTime, false); // false = signed difference
            $hours = $diffInSeconds / 3600; // Convert seconds to hours
            
            // If hours is negative, it means end_time was before start_time (shouldn't happen for same day)
            // But we already handled next day scenario above, so this should be positive
            if ($hours < 0) {
                // This shouldn't happen, but if it does, make it positive
                $hours = abs($hours);
            }
            
            $actualHours += $hours;
        }
        
        // Add total leave days' working hours to actual hours
        // Since all leaves (payable + non-payable) are considered as "present" for actual hours calculation
        // Use total leave days if provided, otherwise use payable leave days (backward compatibility)
        $leaveDaysForActual = $totalLeaveDays > 0 ? $totalLeaveDays : $payableLeaveDays;
        $payableLeaveHours = $leaveDaysForActual * $workingHours;
        $actualHours += $payableLeaveHours;

        // Calculate Sundays in the month and handle them
        $sundays = $this->getSundaysInMonth($start, $end);
        
        // Debug: Log Sundays found
        \Log::info('Sundays Found', [
            'employee_id' => $employee->id,
            'start' => $start->format('Y-m-d'),
            'end' => $end->format('Y-m-d'),
            'sundays_count' => $sundays->count(),
            'sundays' => $sundays->map(function($s) { return $s->format('Y-m-d'); })->toArray(),
        ]);
        
        $sundayHours = 0;
        $sundayOTAmount = 0;
        $sundaysCountForExpected = 0; // Count Sundays that should be included in expected hours
        $sundaysPresentCount = 0; // Count Sundays where employee is actually present (for OT rate calculation)
        
        // Get leave data for the month first (needed for holidays and Sundays calculation)
        $employeeLeaves = LeaveApplication::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->where(function($query) use ($start, $end) {
                $query->whereBetween('start_date', [$start, $end])
                      ->orWhereBetween('end_date', [$start, $end])
                      ->orWhere(function($q) use ($start, $end) {
                          $q->where('start_date', '<=', $start)
                            ->where('end_date', '>=', $end);
                      });
            })
            ->get();
        
        $employeeEmergencyLeaves = EmployeeEmergencyLeave::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->whereBetween('leave_date', [$start, $end])
            ->get()
            ->keyBy(function($leave) {
                return $leave->leave_date->format('Y-m-d');
            });
        
        // Holidays are already fetched at the beginning of the function (needed for filtering attendances)
        // No need to fetch again here
        
        // Get OT settings for holiday OT rate calculation
        $otSettings = OtSetting::getSettings();
        $otRate = $otSettings->auto_calculate_rate;
        
        // Check if OT is applicable for this employee
        $salaryForDate = $employee->getSalaryForDate($start);
        $isOtApplicable = false;
        if ($salaryForDate) {
            $isOtApplicable = (bool) $salaryForDate->ot_applicable;
        }
        
        // Count holidays that should be included in expected hours
        // IMPORTANT: Count ONLY holidays assigned to this employee (excluding Sunday holidays)
        // Sunday holidays are already counted in sundays_count, so we skip them to prevent double-counting
        $holidaysCount = 0; // Total holidays to count (for base calculation)
        $holidaysPresentCount = 0; // Holidays where employee is actually present (for OT rate calculation)
        $holidayOTAmount = 0; // OT amount for holidays when employee is present
        
        foreach ($employeeHolidays as $holidayDateStr => $holiday) {
            $holidayDate = $holiday->holiday_date instanceof \Carbon\Carbon 
                ? $holiday->holiday_date 
                : Carbon::parse($holiday->holiday_date);
            
            // IMPORTANT: Check if holiday falls on a Sunday (already counted in sundays_count)
            // If a Sunday is also a holiday, it should only be counted once (in sundays_count, not in holidays_count)
            // This prevents double-counting when calculating total_present_days
            if ($holidayDate->dayOfWeek === Carbon::SUNDAY) {
                continue; // Skip if it's a Sunday (already counted in Sundays, prevents double-counting)
            }
            
            // Count ALL assigned holidays (not on Sunday) - no other conditions
            // This ensures that only holidays assigned to the employee are counted
            $holidaysCount++;
            
            // Check if employee has attendance record for this holiday (actually present)
            // Only calculate OT if employee is actually present on holiday
            // Only count if employee has an approved attendance record with start_time and end_time
            $holidayAttendance = $allAttendances->first(function($attendance) use ($holidayDate) {
                // Only consider approved attendances with start_time and end_time
                if ($attendance->status !== 'approved' || !$attendance->start_time || !$attendance->end_time) {
                    return false;
                }
                
                // Check if it's not a leave
                if ($attendance->is_leave === true) {
                    return false;
                }
                
                $attendanceDate = $attendance->date;
                if ($attendanceDate instanceof \Carbon\Carbon) {
                    return $attendanceDate->isSameDay($holidayDate);
                } elseif (is_string($attendanceDate)) {
                    try {
                        $parsedDate = Carbon::parse($attendanceDate);
                        return $parsedDate->isSameDay($holidayDate);
                    } catch (\Exception $e) {
                        return false;
                    }
                } else {
                    try {
                        $parsedDate = Carbon::parse($attendanceDate);
                        return $parsedDate->isSameDay($holidayDate);
                    } catch (\Exception $e) {
                        return false;
                    }
                }
            });
            
            // Debug: Log holiday check
            \Log::info('Holiday Attendance Check', [
                'employee_id' => $employee->id,
                'holiday' => $holidayDate->format('Y-m-d'),
                'has_attendance' => $holidayAttendance ? true : false,
                'holiday_attendance_status' => $holidayAttendance ? $holidayAttendance->status : 'none',
                'holiday_attendance_is_leave' => $holidayAttendance ? $holidayAttendance->is_leave : 'none',
                'is_ot_applicable' => $isOtApplicable,
            ]);
            
            if ($holidayAttendance) {
                // Employee is actually present on holiday - count this holiday for OT rate calculation
                $holidaysPresentCount++;
                
                // Calculate OT amount for holiday using OT rate (only if OT is applicable)
                // IMPORTANT: Only calculate OT if employee is actually present AND OT is applicable
                if ($isOtApplicable) {
                    // Calculate daily rate and hourly rate
                    $dailyRate = $totalSalary / $start->daysInMonth;
                    $hourlyRate = $dailyRate / $workingHours;
                    
                    // Calculate OT multiplier from OT settings
                    $otMultiplier = 1.5; // Default
                    if ($otRate && $otRate > 0 && $hourlyRate > 0) {
                        $calculatedMultiplier = $otRate / $hourlyRate;
                        // If calculated multiplier is less than 0.5, OT rate is likely a direct multiplier
                        if ($calculatedMultiplier < 0.5) {
                            $otMultiplier = $otRate;
                        } else {
                            $otMultiplier = $calculatedMultiplier;
                        }
                    }
                    // Ensure multiplier is at least 1.0
                    $otMultiplier = max($otMultiplier, 1.0);
                    
                    // Calculate holiday extra amount: (OT multiplier - 1) × daily rate
                    // This is the extra amount that should be added to OT amount column
                    // Example: If daily rate = ₹600 and OT multiplier = 1.5, then extra = (1.5 - 1) × 600 = ₹300
                    $holidayExtraAmount = ($otMultiplier - 1) * $dailyRate;
                    $holidayOTAmount += $holidayExtraAmount;
                    
                    \Log::info('Holiday OT Amount Calculation', [
                        'employee_id' => $employee->id,
                        'holiday' => $holidayDate->format('Y-m-d'),
                        'total_salary' => $totalSalary,
                        'days_in_month' => $start->daysInMonth,
                        'daily_rate' => $dailyRate,
                        'ot_rate_from_settings' => $otRate,
                        'ot_multiplier' => $otMultiplier,
                        'holiday_extra_amount' => $holidayExtraAmount,
                        'total_holiday_ot_amount' => $holidayOTAmount,
                    ]);
                }
            }
        }
        
        // OT settings and OT applicable check already done above (before holidays loop)
        
        foreach ($sundays as $sunday) {
            $sundayDateStr = $sunday->format('Y-m-d');
            
            // Check if employee is on non-payable leave on this Sunday
            $isOnNonPayableLeave = false;
            foreach ($employeeLeaves as $leave) {
                // Use Carbon's between method with inclusive boundaries
                $leaveStart = $leave->start_date instanceof \Carbon\Carbon ? $leave->start_date : Carbon::parse($leave->start_date);
                $leaveEnd = $leave->end_date instanceof \Carbon\Carbon ? $leave->end_date : Carbon::parse($leave->end_date);
                
                if ($sunday->between($leaveStart, $leaveEnd)) {
                    $leaveType = LeaveType::where('short_name', $leave->leave_type)->first();
                    \Log::info('Sunday leave check', [
                        'employee_id' => $employee->id,
                        'sunday' => $sundayDateStr,
                        'leave_start' => $leaveStart->format('Y-m-d'),
                        'leave_end' => $leaveEnd->format('Y-m-d'),
                        'leave_type' => $leave->leave_type,
                        'is_payable' => $leaveType ? $leaveType->is_payable : 'null',
                    ]);
                    if ($leaveType && !$leaveType->is_payable) {
                        $isOnNonPayableLeave = true;
                        break;
                    }
                }
            }
            
            // Check emergency leave for non-payable
            if (!$isOnNonPayableLeave && $employeeEmergencyLeaves->has($sundayDateStr)) {
                $emergencyLeave = $employeeEmergencyLeaves->get($sundayDateStr);
                $leaveType = LeaveType::where('short_name', $emergencyLeave->leave_type)->first();
                \Log::info('Sunday emergency leave check', [
                    'employee_id' => $employee->id,
                    'sunday' => $sundayDateStr,
                    'leave_type' => $emergencyLeave->leave_type,
                    'is_payable' => $leaveType ? $leaveType->is_payable : 'null',
                ]);
                if ($leaveType && !$leaveType->is_payable) {
                    $isOnNonPayableLeave = true;
                }
            }
            
            // Check if Sunday falls during any leave (payable or non-payable)
            $isOnAnyLeave = $isOnNonPayableLeave;
            if (!$isOnAnyLeave) {
                // Check if Sunday falls during payable leave
                foreach ($employeeLeaves as $leave) {
                    $leaveStart = $leave->start_date instanceof \Carbon\Carbon ? $leave->start_date : Carbon::parse($leave->start_date);
                    $leaveEnd = $leave->end_date instanceof \Carbon\Carbon ? $leave->end_date : Carbon::parse($leave->end_date);
                    if ($sunday->between($leaveStart, $leaveEnd)) {
                        $leaveType = LeaveType::where('short_name', $leave->leave_type)->first();
                        if ($leaveType && $leaveType->is_payable) {
                            $isOnAnyLeave = true;
                            break;
                        }
                    }
                }
            }
            
            // Check emergency leave
            if (!$isOnAnyLeave && $employeeEmergencyLeaves->has($sundayDateStr)) {
                $emergencyLeave = $employeeEmergencyLeaves->get($sundayDateStr);
                $leaveType = LeaveType::where('short_name', $emergencyLeave->leave_type)->first();
                if ($leaveType && $leaveType->is_payable) {
                    $isOnAnyLeave = true;
                }
            }
            
            // If on non-payable leave, skip this Sunday (don't add to expected or actual hours)
            if ($isOnNonPayableLeave) {
                \Log::info('Sunday skipped - non-payable leave', [
                    'employee_id' => $employee->id,
                    'sunday' => $sundayDateStr,
                ]);
                continue;
            }
            
            // If Sunday falls during payable leave, don't count it separately (it's already in payableLeaveDays)
            // Only count Sundays that are NOT on any leave
            if (!$isOnAnyLeave) {
                // This Sunday should be counted in expected hours
                $sundaysCountForExpected++;
                \Log::info('Sunday counted', [
                    'employee_id' => $employee->id,
                    'sunday' => $sundayDateStr,
                    'sundaysCountForExpected' => $sundaysCountForExpected,
                ]);
            } else {
                // FALLBACK: If we are struggling with completeness, we might need to count this Sunday 
                // but we must be careful not to double count.
                // For now, we trust the leave count.
                \Log::info('Sunday skipped - on payable leave (already counted in leave days)', [
                    'employee_id' => $employee->id,
                    'sunday' => $sundayDateStr,
                ]);
            }
            
            // Check if employee has attendance record for this Sunday (actually present)
            // Use the pre-filtered Sunday attendances collection
            // Compare dates properly using Carbon's isSameDay method
            $sundayAttendance = $sundayAttendances->first(function($attendance) use ($sunday) {
                $attendanceDate = $attendance->date;
                if ($attendanceDate instanceof \Carbon\Carbon) {
                    return $attendanceDate->isSameDay($sunday);
                } elseif (is_string($attendanceDate)) {
                    try {
                        $parsedDate = Carbon::parse($attendanceDate);
                        return $parsedDate->isSameDay($sunday);
                    } catch (\Exception $e) {
                        return false;
                    }
                } else {
                    // Try to convert to Carbon and compare
                    try {
                        $parsedDate = Carbon::parse($attendanceDate);
                        return $parsedDate->isSameDay($sunday);
                    } catch (\Exception $e) {
                        return false;
                    }
                }
            });
            
            if ($sundayAttendance) {
                // Employee is actually present on Sunday - count this Sunday for OT rate calculation
                $sundaysPresentCount++;
                
                // Calculate actual hours and OT amount
                $startTimeStr = is_object($sundayAttendance->start_time) 
                    ? $sundayAttendance->start_time->format('H:i:s') 
                    : (string) $sundayAttendance->start_time;
                $endTimeStr = is_object($sundayAttendance->end_time) 
                    ? $sundayAttendance->end_time->format('H:i:s') 
                    : (string) $sundayAttendance->end_time;
                
                $startTime = Carbon::createFromFormat('Y-m-d H:i:s', $sundayDateStr . ' ' . $startTimeStr, 'Asia/Kolkata');
                $endTime = Carbon::createFromFormat('Y-m-d H:i:s', $sundayDateStr . ' ' . $endTimeStr, 'Asia/Kolkata');
                
                if ($endTime->lt($startTime)) {
                    $endTime->addDay();
                }
                
                $diffInSeconds = $endTime->diffInSeconds($startTime, false);
                $sundayActualHours = abs($diffInSeconds) / 3600;
                
                $sundayHours += $sundayActualHours;
                
                \Log::info('Sunday present - hours added', [
                    'employee_id' => $employee->id,
                    'sunday' => $sundayDateStr,
                    'sunday_actual_hours' => $sundayActualHours,
                    'total_sunday_hours' => $sundayHours,
                ]);
                
                // Calculate Sunday OT amount ONLY if OT is applicable for this employee
                if ($isOtApplicable) {
                    // Calculate daily rate and hourly rate
                    $dailyRate = $totalSalary / $start->daysInMonth;
                    $hourlyRate = $dailyRate / $workingHours;
                    
                    // Calculate OT multiplier from OT settings
                    $otMultiplier = 1.5; // Default
                    if ($otRate && $otRate > 0 && $hourlyRate > 0) {
                        $calculatedMultiplier = $otRate / $hourlyRate;
                        // If calculated multiplier is less than 0.5, OT rate is likely a direct multiplier
                        if ($calculatedMultiplier < 0.5) {
                            $otMultiplier = $otRate;
                        } else {
                            $otMultiplier = $calculatedMultiplier;
                        }
                    }
                    // Ensure multiplier is at least 1.0
                    $otMultiplier = max($otMultiplier, 1.0);
                    
                    // Calculate Sunday extra amount: (OT multiplier - 1) × daily rate
                    // This is the extra amount that should be added to OT amount column
                    // Example: If daily rate = ₹600 and OT multiplier = 1.5, then extra = (1.5 - 1) × 600 = ₹300
                    $sundayExtraAmount = ($otMultiplier - 1) * $dailyRate;
                    $sundayOTAmount += $sundayExtraAmount;
                    
                    \Log::info('Sunday OT Amount Calculation', [
                        'employee_id' => $employee->id,
                        'sunday' => $sundayDateStr,
                        'total_salary' => $totalSalary,
                        'days_in_month' => $start->daysInMonth,
                        'daily_rate' => $dailyRate,
                        'ot_rate_from_settings' => $otRate,
                        'ot_multiplier' => $otMultiplier,
                        'sunday_extra_amount' => $sundayExtraAmount,
                        'total_sunday_ot_amount' => $sundayOTAmount,
                    ]);
                }
            } else {
                // Check if employee is on payable leave on this Sunday
                $isOnPayableLeave = false;
                foreach ($employeeLeaves as $leave) {
                    if ($sunday->between($leave->start_date, $leave->end_date)) {
                        $leaveType = LeaveType::where('short_name', $leave->leave_type)->first();
                        if ($leaveType && $leaveType->is_payable) {
                            $isOnPayableLeave = true;
                            break;
                        }
                    }
                }
                
                // Check emergency leave
                if (!$isOnPayableLeave && $employeeEmergencyLeaves->has($sundayDateStr)) {
                    $emergencyLeave = $employeeEmergencyLeaves->get($sundayDateStr);
                    $leaveType = LeaveType::where('short_name', $emergencyLeave->leave_type)->first();
                    if ($leaveType && $leaveType->is_payable) {
                        $isOnPayableLeave = true;
                    }
                }
                
                // Only add Sunday hours if NOT on payable leave
                // If Sunday is on payable leave, it's already counted in payableLeaveDays
                if (!$isOnPayableLeave) {
                    // Sunday not on leave - treat as present and add working hours
                    $sundayHours += $workingHours;
                    
                    \Log::info('Sunday not present - working hours added', [
                        'employee_id' => $employee->id,
                        'sunday' => $sundayDateStr,
                        'working_hours' => $workingHours,
                        'total_sunday_hours' => $sundayHours,
                    ]);
                } else {
                    \Log::info('Sunday skipped - on payable leave', [
                        'employee_id' => $employee->id,
                        'sunday' => $sundayDateStr,
                    ]);
                }
            }
        }
        
        // Add Sunday hours and holiday hours to expected and actual hours
        // Calculate expected days first, then multiply by working hours
        // IMPORTANT: Use total leave days (payable + non-payable) for expected days calculation
        // Total leave days are calendar days (includes Sundays/holidays that fall during leave)
        // So we only add Sundays and holidays that are NOT on leave
        // Expected days = present days + total leave days (calendar, includes payable + non-payable) + Sundays NOT on leave + Holidays NOT on leave
        // This correctly counts all days without double-counting
        // If totalLeaveDays is provided, use it; otherwise use payableLeaveDays (backward compatibility)
        $leaveDaysForExpected = $totalLeaveDays > 0 ? $totalLeaveDays : $payableLeaveDays;
        $calculatedExpectedDays = $presentDays + $leaveDaysForExpected + $sundaysCountForExpected + $holidaysCount;
        $totalDaysInMonth = $start->daysInMonth;
        $expectedDays = min($calculatedExpectedDays, $totalDaysInMonth); // Cap to month days
        $expectedHours = $expectedDays * $workingHours;
        
        // Debug: Log expected days calculation
        \Log::info('Expected Days Calculation', [
            'employee_id' => $employee->id,
            'present_days' => $presentDays,
            'payable_leave_days' => $payableLeaveDays,
            'sundays_count_for_expected' => $sundaysCountForExpected,
            'holidays_count' => $holidaysCount,
            'calculated_expected_days' => $calculatedExpectedDays,
            'total_days_in_month' => $totalDaysInMonth,
            'expected_days' => $expectedDays,
            'working_hours' => $workingHours,
            'expected_hours' => $expectedHours,
        ]);
        
        // Add Sunday hours to actual hours
        // Only add Sunday hours if employee was actually present on that Sunday
        // If Sunday is on leave, it's already counted in payableLeaveDays
        // Note: $sundayHours already contains actual hours worked on Sundays (from attendance records)
        // So we only add the actual hours worked, not working hours for all Sundays
        $actualHours += $sundayHours;
        
        // Add holiday hours to actual hours
        // Only add holidays that are NOT on leave (if on leave, already in payableLeaveDays)
        // For holidays: if employee is present, hours are already in $actualHours from attendance records
        // If employee is NOT present on holiday, add working hours (holidays are treated as present)
        // $holidaysCount = total holidays NOT on leave
        // $holidaysPresentCount = holidays where employee is actually present (hours already in $actualHours)
        // So we only add working hours for holidays where employee is NOT present
        $holidaysNotPresentCount = $holidaysCount - $holidaysPresentCount;
        $actualHours += ($holidaysNotPresentCount * $workingHours);
        
        // Debug: Log actual hours calculation
        // Calculate attendance hours before adding leave/Sunday/holiday hours
        $attendanceHoursOnly = $actualHours - $payableLeaveHours - $sundayHours - ($holidaysNotPresentCount * $workingHours);
        \Log::info('Actual Hours Calculation', [
            'employee_id' => $employee->id,
            'present_days' => $presentDays,
            'attendance_hours_only' => $attendanceHoursOnly,
            'payable_leave_hours' => $payableLeaveHours,
            'sunday_hours' => $sundayHours,
            'sundays_count_for_expected' => $sundaysCountForExpected,
            'sundays_present_count' => $sundaysPresentCount,
            'holidays_count' => $holidaysCount,
            'holidays_present_count' => $holidaysPresentCount,
            'holidays_not_present_count' => $holidaysNotPresentCount,
            'holiday_hours' => ($holidaysNotPresentCount * $workingHours),
            'working_hours' => $workingHours,
            'total_actual_hours' => $actualHours,
        ]);

        // Subtract OT hours from actual hours (but keep Sunday hours as they are already calculated)
        $actualNetHours = max(0, $actualHours - $otHours);

        // Calculate shortfall
        $shortfallHours = max(0, $expectedHours - $actualNetHours);

        // Apply buffer time
        $deductionHours = max(0, $shortfallHours - $bufferTime);

        // Calculate deduction amount
        // Daily rate = total salary / total days in month
        $totalDaysInMonth = $start->daysInMonth;
        $dailyRate = $totalSalary / $totalDaysInMonth;
        $hourlyRate = $dailyRate / $workingHours;
        $deductionAmount = round($deductionHours * $hourlyRate, 2);

        return [
            'deduction_hours' => round($deductionHours, 2),
            'deduction_amount' => $deductionAmount,
            'present_days' => $presentDays,
            'expected_days' => $expectedDays, // Total expected days (present + total leave + sundays not on leave + holidays not on leave)
            'expected_hours' => round($expectedHours, 2), // Calculated from capped expected_days to ensure consistency
            'actual_hours' => round($actualHours, 2),
            'actual_net_hours' => round($actualNetHours, 2),
            'shortfall_hours' => round($shortfallHours, 2),
            'sunday_ot_amount' => round($sundayOTAmount, 2), // OT amount for Sundays when employee is present
            'sundays_count' => $sundaysCountForExpected, // Count of Sundays included in expected hours
            'sundays_present_count' => $sundaysPresentCount, // Count of Sundays where employee is actually present (for OT rate in basic/total)
            'holidays_count' => $holidaysCount, // Count of holidays included in expected hours
            'holidays_present_count' => $holidaysPresentCount, // Count of holidays where employee is actually present (for OT rate in basic/total)
            'holiday_ot_amount' => round($holidayOTAmount, 2), // OT amount for holidays when employee is present
        ];
    }

    /**
     * Get all Sundays in the given month range
     * 
     * @param Carbon $start Start of month
     * @param Carbon $end End of month
     * @return Collection Collection of Carbon dates for all Sundays
     */
    private function getSundaysInMonth(Carbon $start, Carbon $end): Collection
    {
        $sundays = collect();
        $current = $start->copy()->startOfDay();
        
        // Iterate through each day of the month to find Sundays
        while ($current->lte($end)) {
            // Check for Sunday using both numeric (0) and constant
            if ($current->dayOfWeek === 0 || $current->dayOfWeek === Carbon::SUNDAY) {
                $sundays->push($current->copy());
            }
            $current->addDay();
        }
        
        return $sundays;
    }

    private function calculateOvertimeForEmployee(Employee $employee, Carbon $start, Carbon $end, float $totalSalary): array
    {
        $entries = EmployeeOvertime::where('employee_id', $employee->id)
            ->whereBetween('ot_date', [$start, $end])
            ->where('is_approved', true)
            ->get();

        if ($entries->isEmpty()) {
            return ['hours' => 0, 'amount' => 0, 'entries' => $entries];
        }

        $hours = $entries->sum('hours');
        $amount = $entries->sum(function ($entry) use ($totalSalary) {
            if ($entry->amount) {
                return $entry->amount;
            }

            $hourlyRate = $totalSalary / 240;
            $rate = $entry->rate ?: $hourlyRate * 1.5;

            return $entry->hours * $rate;
        });

        return [
            'hours' => round($hours, 2),
            'amount' => round($amount, 2),
            'entries' => $entries,
        ];
    }

    private function extractComponentAmounts(array $components): array
    {
        \Log::info('Extract Component Amounts Called', [
            'component_count' => count($components),
            'component_names' => collect($components)->pluck('name')->toArray(),
            'component_amounts' => collect($components)->pluck('amount')->toArray()
        ]);

        $amounts = [
            'hra_amount' => 0,
            'conveyance_amount' => 0,
            'medical_amount' => 0,
            'mobile_recharge_amount' => 0,
            'fooding_allowance_amount' => 0,
            'outstation_allowance_amount' => 0,
            'pf_amount' => 0,
            'esi_amount' => 0,
            'professional_tax_amount' => 0,
        ];

        foreach ($components as $component) {
            $typeNameLower = strtolower($component['name'] ?? '');
            $typeName = $component['name'] ?? '';


            // Extract individual amounts based on component names
            // Check more specific patterns first to avoid conflicts
            if (strpos($typeNameLower, 'esic') !== false && strpos($typeNameLower, 'employee contribution') !== false) {
                $amounts['esi_amount'] = $component['amount'];
                \Log::info('Extracted ESIC', ['name' => $typeName, 'amount' => $component['amount']]);
            } elseif (strpos($typeNameLower, 'epf') !== false || strpos($typeNameLower, 'provident fund') !== false) {
                $amounts['pf_amount'] = $component['amount'];
                \Log::info('Extracted EPF', ['name' => $typeName, 'amount' => $component['amount']]);
            } elseif (strpos($typeNameLower, 'professional tax') !== false) {
                $amounts['professional_tax_amount'] = $component['amount'];
            } elseif (strpos($typeNameLower, 'hra') !== false) {
                $amounts['hra_amount'] = $component['amount'];
            } elseif (strpos($typeNameLower, 'conveyance') !== false) {
                $amounts['conveyance_amount'] = $component['amount'];
            } elseif (strpos($typeNameLower, 'medical') !== false) {
                $amounts['medical_amount'] = $component['amount'];
            } elseif (strpos($typeNameLower, 'mobile') !== false) {
                $amounts['mobile_recharge_amount'] = $component['amount'];
            } elseif (strpos($typeNameLower, 'fooding') !== false) {
                $amounts['fooding_allowance_amount'] = $component['amount'];
            } elseif (strpos($typeNameLower, 'out station') !== false || strpos($typeNameLower, 'outstation') !== false) {
                $amounts['outstation_allowance_amount'] = $component['amount'];
            }
        }

        \Log::info('Extract Component Amounts Result', [
            'esi_amount' => $amounts['esi_amount'],
            'pf_amount' => $amounts['pf_amount'],
            'professional_tax_amount' => $amounts['professional_tax_amount']
        ]);

        return $amounts;
    }

    private function storeComponentLines(SalaryRunItem $item, array $components, float $pf, float $esi, float $professionalTax, float $otAmount, float $totalSalary = 0): void
    {
        // Get original total from calculation_meta to check ESIC eligibility
        $meta = $item->calculation_meta ?? [];
        $originalTotal = $meta['original_total'] ?? 0;
        
        foreach ($components as $component) {
            // Check if this is ESIC-EMPLOYEE CONTRIBUTION
            $typeNameLower = strtolower($component['name'] ?? '');
            $isESIC = (strpos($typeNameLower, 'esic') !== false) && 
                     (strpos($typeNameLower, 'employee contribution') !== false || 
                      strpos($typeNameLower, 'emp contribution') !== false ||
                      strpos($typeNameLower, 'contribution') !== false);
            
            // Skip ESIC if original total salary > 21000
            if ($isESIC && $originalTotal > 21000) {
                continue; // Don't store ESIC for employees with original_total > 21000
            }
            
            // Include project name in label if available
            $label = $component['name'];
            if (!empty($component['project_name'])) {
                $label .= ' (' . $component['project_name'] . ')';
            }
            
            SalaryRunItemComponent::create([
                'salary_run_item_id' => $item->id,
                'salary_type_id' => $component['salary_type_id'],
                'entry_type' => $component['entry_type'],
                'amount' => $component['amount'],
                'source' => $component['source'],
                'label' => $label,
            ]);
        }

        if ($otAmount > 0) {
            SalaryRunItemComponent::create([
                'salary_run_item_id' => $item->id,
                'entry_type' => 'credit',
                'amount' => $otAmount,
                'source' => 'ot',
                'label' => 'Overtime',
            ]);
        }

        // Note: PF, ESI, Professional Tax and other deductions should be created as Salary Types
        // and will be included in the $components array above
    }

    private function refreshRunTotals(SalaryRun $salaryRun): void
    {
        $salaryRun->update([
            'processed_employees' => $salaryRun->items()->where('is_skipped', false)->count(),
            'skipped_employees' => $salaryRun->items()->where('is_skipped', true)->count(),
            'total_gross' => $salaryRun->items()->where('is_skipped', false)->sum('gross_amount'),
            'total_net' => $salaryRun->items()->where('is_skipped', false)->sum('net_amount'),
        ]);
    }

    public function salarySlip(SalaryRun $salaryRun, SalaryRunItem $item)
    {
        $this->ensureHrAccess();

        // Verify item belongs to this salary run
        if ($item->salary_run_id !== $salaryRun->id) {
            abort(404, 'Salary slip not found.');
        }

        // Load relationships
        $item->load(['employee', 'components.salaryType']);
        $salaryRun->load('creator');

        // Get company information
        $company = \App\Models\CompanyGst::first();
        $companyMain = $company ? $company->companyMain : null;

        // Get attendance data
        $attendance = EmployeeAttendanceSummary::where('employee_id', $item->employee_id)
            ->where('month', $salaryRun->run_month->startOfMonth()->format('Y-m-d'))
            ->first();

        // Get calculation meta
        $meta = $item->calculation_meta ?? [];
        $components = $item->components ?? collect();
        
        // Separate earnings and deductions
        $creditComponents = $components->where('entry_type', 'credit');
        $debitComponents = $components->where('entry_type', 'debit');

        // Get original amounts from meta
        $originalBasic = $meta['original_basic'] ?? $item->basic_amount;
        $originalTotal = $meta['original_total'] ?? $item->total_amount;

        // Calculate earnings breakdown - only Basic and Overtime (all other earnings come from salary types)
        $earnings = [
            'basic' => $item->basic_amount ?? 0,
            'overtime_pay' => $item->ot_amount ?? 0,
        ];
        
        // Get GST type components (if any) - checking for GST-related credits
        $gstTypeCredits = [];
        
        // Store salary type credits separately (non-GST credits) - these will be displayed before Other Allowance
        $salaryTypeCredits = [];

        // Store project-based components separately for display in salary slip
        $projectBasedCredits = [];
        $projectBasedDebits = [];
        
        // Process credit components (GST type and other credits)
        foreach ($creditComponents as $comp) {
            $compSource = $comp->source ?? '';
            $compName = strtolower($comp->label ?? ($comp->salaryType->name ?? ''));
            $compLabel = $comp->label ?? ($comp->salaryType->name ?? '');
            
            // Skip overtime component - it's already displayed separately
            if ($compSource === 'ot') {
                continue;
            }
            
            // Check if this component has a project name in the label (format: "Name (Project No - Project Name)")
            if (preg_match('/\(([^)]+)\)/', $compLabel, $matches)) {
                $projectBasedCredits[] = [
                    'name' => $comp->salaryType->name ?? 'Credit',
                    'amount' => $comp->amount,
                    'project' => $matches[1],
                ];
            }
            
            // Check for GST type components
            if (strpos($compName, 'gst') !== false) {
                $gstTypeCredits[] = [
                    'name' => $comp->salaryType->name ?? 'GST',
                    'amount' => $comp->amount,
                ];
            } else {
                // Store salary type credits separately (will be displayed before Other Allowance)
                // Don't add to other_allowance - display them separately
                $salaryTypeCredits[] = [
                    'name' => $comp->salaryType->name ?? 'Credit',
                    'amount' => $comp->amount,
                    'label' => $compLabel, // Include full label with project info if available
                ];
            }
        }
        
        // Store project-based debits
        foreach ($debitComponents as $comp) {
            $compLabel = $comp->label ?? ($comp->salaryType->name ?? '');
            
            // Check if this component has a project name in the label
            if (preg_match('/\(([^)]+)\)/', $compLabel, $matches)) {
                $projectBasedDebits[] = [
                    'name' => $comp->salaryType->name ?? 'Debit',
                    'amount' => $comp->amount,
                    'project' => $matches[1],
                ];
            }
        }

        // Total Earnings = Basic + Salary Type Credits + GST Type + Project Credits + Overtime + OTHER ALLOWANCE
        $totalEarnings = ($earnings['basic'] ?? 0) + ($earnings['overtime_pay'] ?? 0) + ($item->other_allowance_amount ?? 0);

        // Add salary type credits if any
        if (isset($salaryTypeCredits) && count($salaryTypeCredits) > 0) {
            foreach ($salaryTypeCredits as $salaryTypeCredit) {
                $totalEarnings += $salaryTypeCredit['amount'];
            }
        }

        // Add GST type credits if any
        if (isset($gstTypeCredits) && count($gstTypeCredits) > 0) {
            foreach ($gstTypeCredits as $gstCredit) {
                $totalEarnings += $gstCredit['amount'];
            }
        }

        // Add project-based credits if any
        if (isset($projectBasedCredits) && count($projectBasedCredits) > 0) {
            foreach ($projectBasedCredits as $projectCredit) {
                $totalEarnings += $projectCredit['amount'];
            }
        }

        // Calculate deductions breakdown - salary types (debits) + Attendance Deduction
        $totalDeductions = 0;

        // Calculate from debit components
        foreach ($debitComponents as $comp) {
            $totalDeductions += $comp->amount;
        }

        // Add project-based debits if any
        if (isset($projectBasedDebits) && count($projectBasedDebits) > 0) {
            foreach ($projectBasedDebits as $projectDebit) {
                $totalDeductions += $projectDebit['amount'];
            }
        }

        // Add Attendance Deduction if greater than 0
        $attendanceDeductionAmount = $item->attendance_deduction_amount ?? 0;
        if ($attendanceDeductionAmount > 0) {
            $totalDeductions += $attendanceDeductionAmount;
        }

        // Create deductions array for backward compatibility (if needed)
        $deductions = [
            'other_deduction' => $totalDeductions,
        ];

        // Net pay = Total Earnings - Total Deductions
        $netPay = $totalEarnings - $totalDeductions;

        // Convert amount to words (simple function)
        $amountInWords = $this->numberToWords($netPay);

        return view('hr.salary-runs.salary-slip', compact(
            'salaryRun', 'item', 'company', 'companyMain', 'attendance',
            'earnings', 'deductions', 'totalEarnings', 'totalDeductions', 
            'netPay', 'amountInWords', 'projectBasedCredits', 'projectBasedDebits',
            'gstTypeCredits', 'salaryTypeCredits', 'debitComponents', 'creditComponents',
            'attendanceDeductionAmount'
        ));
    }

    public function printAllSalarySlips(SalaryRun $salaryRun)
    {
        $this->ensureHrAccess();

        // Load all items with relationships
        $salaryRun->load(['items.employee', 'items.components.salaryType', 'creator']);
        
        // Get company information
        $company = \App\Models\CompanyGst::first();
        $companyMain = $company ? $company->companyMain : null;

        // Load attendance summaries for the run month
        $startDate = $salaryRun->run_month->copy()->startOfMonth();
        $attendanceSummaries = EmployeeAttendanceSummary::whereIn('employee_id', $salaryRun->items->pluck('employee_id'))
            ->where('month', $startDate->format('Y-m-d'))
            ->get()
            ->keyBy('employee_id');

        // Prepare data for all items
        $allSlipsData = [];
        
        foreach ($salaryRun->items()->where('is_skipped', false)->orderBy('id')->get() as $item) {
            // Get attendance data
            $attendance = $attendanceSummaries->get($item->employee_id);

            // Get calculation meta
            $meta = $item->calculation_meta ?? [];
            $components = $item->components ?? collect();
            
            // Separate earnings and deductions
            $creditComponents = $components->where('entry_type', 'credit');
            $debitComponents = $components->where('entry_type', 'debit');

            // Calculate earnings breakdown - only Basic and Overtime (all other earnings come from salary types)
            $earnings = [
                'basic' => $item->basic_amount ?? 0,
                'overtime_pay' => $item->ot_amount ?? 0,
            ];
            
            // Get GST type components
            $gstTypeCredits = [];
            $salaryTypeCredits = [];
            $projectBasedCredits = [];
            $projectBasedDebits = [];
            
            // Process credit components
            foreach ($creditComponents as $comp) {
                $compSource = $comp->source ?? '';
                $compName = strtolower($comp->label ?? ($comp->salaryType->name ?? ''));
                $compLabel = $comp->label ?? ($comp->salaryType->name ?? '');
                
                if ($compSource === 'ot') {
                    continue;
                }
                
                if (preg_match('/\(([^)]+)\)/', $compLabel, $matches)) {
                    $projectBasedCredits[] = [
                        'name' => $comp->salaryType->name ?? 'Credit',
                        'amount' => $comp->amount,
                        'project' => $matches[1],
                    ];
                }
                
                if (strpos($compName, 'gst') !== false) {
                    $gstTypeCredits[] = [
                        'name' => $comp->salaryType->name ?? 'GST',
                        'amount' => $comp->amount,
                    ];
                } else {
                    $salaryTypeCredits[] = [
                        'name' => $comp->salaryType->name ?? 'Credit',
                        'amount' => $comp->amount,
                        'label' => $compLabel,
                    ];
                }
            }
            
            // Store project-based debits
            foreach ($debitComponents as $comp) {
                $compLabel = $comp->label ?? ($comp->salaryType->name ?? '');
                if (preg_match('/\(([^)]+)\)/', $compLabel, $matches)) {
                    $projectBasedDebits[] = [
                        'name' => $comp->salaryType->name ?? 'Debit',
                        'amount' => $comp->amount,
                        'project' => $matches[1],
                    ];
                }
            }

            // Calculate total earnings - Basic + Salary Type Credits + GST Type + Project Credits + Overtime + OTHER ALLOWANCE
            $totalEarnings = ($earnings['basic'] ?? 0) + ($earnings['overtime_pay'] ?? 0) + ($item->other_allowance_amount ?? 0);

            foreach ($salaryTypeCredits as $salaryTypeCredit) {
                $totalEarnings += $salaryTypeCredit['amount'];
            }

            foreach ($gstTypeCredits as $gstCredit) {
                $totalEarnings += $gstCredit['amount'];
            }

            // Add project-based credits if any
            foreach ($projectBasedCredits as $projectCredit) {
                $totalEarnings += $projectCredit['amount'];
            }

            // Calculate deductions - salary types (debits) + Attendance Deduction
            $totalDeductions = 0;

            foreach ($debitComponents as $comp) {
                $totalDeductions += $comp->amount;
            }

            // Add project-based debits if any
            foreach ($projectBasedDebits as $projectDebit) {
                $totalDeductions += $projectDebit['amount'];
            }

            // Add Attendance Deduction if greater than 0
            $attendanceDeductionAmount = $item->attendance_deduction_amount ?? 0;
            if ($attendanceDeductionAmount > 0) {
                $totalDeductions += $attendanceDeductionAmount;
            }

            // Create deductions array for backward compatibility
            $deductions = [
                'other_deduction' => $totalDeductions,
            ];

            // Net pay = Total Earnings - Total Deductions
            $netPay = $totalEarnings - $totalDeductions;
            $amountInWords = $this->numberToWords($netPay);

            $allSlipsData[] = [
                'item' => $item,
                'attendance' => $attendance,
                'earnings' => $earnings,
                'deductions' => $deductions,
                'totalEarnings' => $totalEarnings,
                'totalDeductions' => $totalDeductions,
                'netPay' => $netPay,
                'amountInWords' => $amountInWords,
                'projectBasedCredits' => $projectBasedCredits,
                'projectBasedDebits' => $projectBasedDebits,
                'gstTypeCredits' => $gstTypeCredits,
                'salaryTypeCredits' => $salaryTypeCredits,
                'debitComponents' => $debitComponents,
                'creditComponents' => $creditComponents,
                'attendanceDeductionAmount' => $attendanceDeductionAmount,
            ];
        }

        return view('hr.salary-runs.print-all-salary-slips', compact(
            'salaryRun', 'company', 'companyMain', 'allSlipsData'
        ));
    }

    private function numberToWords($number)
    {
        // Simple number to words conversion for Indian currency
        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 
                 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 
                 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
        
        $rupees = floor($number);
        $paise = round(($number - $rupees) * 100);
        
        $result = '';
        
        if ($rupees >= 10000000) {
            $crores = floor($rupees / 10000000);
            $result .= $this->convertHundreds($crores) . ' Crore ';
            $rupees = $rupees % 10000000;
        }
        
        if ($rupees >= 100000) {
            $lakhs = floor($rupees / 100000);
            $result .= $this->convertHundreds($lakhs) . ' Lakh ';
            $rupees = $rupees % 100000;
        }
        
        if ($rupees >= 1000) {
            $thousands = floor($rupees / 1000);
            $result .= $this->convertHundreds($thousands) . ' Thousand ';
            $rupees = $rupees % 1000;
        }
        
        if ($rupees > 0) {
            $result .= $this->convertHundreds($rupees);
        }
        
        $result = trim($result) . ' Rupees';
        
        if ($paise > 0) {
            $result .= ' and ' . $this->convertHundreds($paise) . ' Paise';
        }
        
        return $result . ' Only';
    }

    private function convertHundreds($number)
    {
        $ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 
                 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 
                 'Seventeen', 'Eighteen', 'Nineteen'];
        $tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
        
        $result = '';
        
        if ($number >= 100) {
            $result .= $ones[floor($number / 100)] . ' Hundred ';
            $number = $number % 100;
        }
        
        if ($number >= 20) {
            $result .= $tens[floor($number / 10)] . ' ';
            $number = $number % 10;
        }
        
        if ($number > 0) {
            $result .= $ones[$number] . ' ';
        }
        
        return trim($result);
    }

    /**
     * Calculate unique leave days handling overlaps, extensions, and early returns
     * 
     * @param Collection $employeeLeaves All leaves for the employee from LeaveApplication
     * @param Collection $emergencyLeaves Emergency leaves (Temporary) from EmployeeEmergencyLeave
     * @param Carbon $start Start of month
     * @param Carbon $end End of month
     * @return array ['leaveDays' => int, 'payableLeaveDays' => float, 'nonPayableLeaveDays' => float, 'leaveDetails' => array]
     */
    private function calculateUniqueLeaveDays(Collection $employeeLeaves, Collection $emergencyLeaves, Carbon $start, Carbon $end): array
    {
        // Get all leave types to check payable status for emergency leaves
        $leaveTypes = LeaveType::all()->keyBy('short_name');
        
        // Separate leaves by category
        $regularLeaves = collect();
        $extensionLeaves = collect();
        $earlyReturnLeaves = collect();

        foreach ($employeeLeaves as $leave) {
            if ($leave->leave_category === 'early_return') {
                $earlyReturnLeaves->push($leave);
            } elseif ($leave->leave_category === 'extension') {
                $extensionLeaves->push($leave);
            } else {
                $regularLeaves->push($leave);
            }
        }

        // Collect all effective date ranges (base leaves with extensions and early returns applied)
        $dateRanges = [];
        $processedLeaves = collect();
        
        // Debug: Log all leaves being processed
        \Log::info('Processing leaves for calculation', [
            'total_leaves' => $employeeLeaves->count(),
            'regular_leaves' => $regularLeaves->count(),
            'extension_leaves' => $extensionLeaves->count(),
            'early_return_leaves' => $earlyReturnLeaves->count(),
            'leave_ids' => $employeeLeaves->pluck('id')->toArray(),
        ]);

        // Process base leaves with their extensions and early returns
        foreach ($regularLeaves as $baseLeave) {
            if ($processedLeaves->contains($baseLeave->id)) {
                continue;
            }

            // Get all extensions for this base leave
            $extensions = $extensionLeaves->filter(function($ext) use ($baseLeave) {
                return $ext->parent_leave_id == $baseLeave->id;
            });

            // Get all early returns for this base leave
            $earlyReturns = $earlyReturnLeaves->filter(function($er) use ($baseLeave) {
                return $er->parent_leave_id == $baseLeave->id;
            });

            // Calculate effective start date (base leave start)
            $effectiveStart = Carbon::parse($baseLeave->start_date);
            
            // Calculate effective end date (latest extension or base leave end date)
            $effectiveEnd = Carbon::parse($baseLeave->end_date);
            foreach ($extensions as $ext) {
                $extEnd = Carbon::parse($ext->end_date);
                if ($extEnd > $effectiveEnd) {
                    $effectiveEnd = $extEnd;
                }
            }

            // Apply early return reduction (reduce from end date)
            $reductionDays = 0;
            foreach ($earlyReturns as $er) {
                if ($er->leaveTypes && $er->leaveTypes->count() > 0) {
                    foreach ($er->leaveTypes as $leaveType) {
                        $reductionDays += $leaveType->pivot->days ?? 0;
                    }
                }
            }

            // Calculate final end date after early return reduction
            $finalEnd = $effectiveEnd->copy()->subDays($reductionDays);

            // Clamp dates to month boundaries
            $leaveStart = max($effectiveStart, $start);
            $leaveEnd = min($finalEnd, $end);

            if ($leaveEnd >= $leaveStart) {
                // Debug: Log when adding base leave to dateRanges
                \Log::info('Adding base leave to dateRanges', [
                    'leave_id' => $baseLeave->id,
                    'start_date' => $baseLeave->start_date,
                    'end_date' => $baseLeave->end_date,
                    'range_start' => $leaveStart->format('Y-m-d'),
                    'range_end' => $leaveEnd->format('Y-m-d'),
                ]);
                
                $dateRanges[] = [
                    'start' => $leaveStart,
                    'end' => $leaveEnd,
                    'leave' => $baseLeave,
                ];
                $processedLeaves->push($baseLeave->id);
            }
        }

        // Add standalone leaves (leaves without extensions/early returns)
        // IMPORTANT: Only add leaves that haven't been processed yet
        foreach ($regularLeaves as $leave) {
            // Skip if already processed in base leaves section
            if ($processedLeaves->contains($leave->id)) {
                continue;
            }

            // Check if this leave is a parent of any extension or early return
            $hasChildren = $extensionLeaves->contains(function($ext) use ($leave) {
                return $ext->parent_leave_id == $leave->id;
            }) || $earlyReturnLeaves->contains(function($er) use ($leave) {
                return $er->parent_leave_id == $leave->id;
            });

            // Only add if it's a standalone leave (no children) and not already processed
            if (!$hasChildren) {
                $leaveStart = max(Carbon::parse($leave->start_date), $start);
                $leaveEnd = min(Carbon::parse($leave->end_date), $end);
                
                if ($leaveEnd >= $leaveStart) {
                    // Double-check: Make sure this leave hasn't been added already
                    // This prevents duplicate entries if somehow processedLeaves check fails
                    $alreadyInRanges = false;
                    foreach ($dateRanges as $existingRange) {
                        if (isset($existingRange['leave']) && $existingRange['leave'] && $existingRange['leave']->id === $leave->id) {
                            $alreadyInRanges = true;
                            break;
                        }
                    }
                    
                    if (!$alreadyInRanges) {
                        // Debug: Log when adding standalone leave to dateRanges
                        \Log::info('Adding standalone leave to dateRanges', [
                            'leave_id' => $leave->id,
                            'start_date' => $leave->start_date,
                            'end_date' => $leave->end_date,
                            'range_start' => $leaveStart->format('Y-m-d'),
                            'range_end' => $leaveEnd->format('Y-m-d'),
                        ]);
                        
                        $dateRanges[] = [
                            'start' => $leaveStart,
                            'end' => $leaveEnd,
                            'leave' => $leave,
                        ];
                        $processedLeaves->push($leave->id);
                    } else {
                        // Debug: Log when skipping duplicate leave
                        \Log::warning('Skipping duplicate leave in dateRanges', [
                            'leave_id' => $leave->id,
                            'start_date' => $leave->start_date,
                            'end_date' => $leave->end_date,
                        ]);
                    }
                }
            }
        }

        // Add emergency leaves (Temporary leaves) as separate date ranges
        // Each emergency leave is a single day
        foreach ($emergencyLeaves as $emergencyLeave) {
            $leaveDate = Carbon::parse($emergencyLeave->leave_date);
            
            // Only include if within month boundaries
            if ($leaveDate >= $start && $leaveDate <= $end) {
                $dateRanges[] = [
                    'start' => $leaveDate,
                    'end' => $leaveDate,
                    'leave' => null, // Emergency leaves don't have LeaveApplication
                    'is_emergency' => true,
                    'emergency_leave' => $emergencyLeave,
                ];
            }
        }

        // Merge ONLY overlapping ranges (not adjacent - adjacent leaves should be counted separately)
        usort($dateRanges, function($a, $b) {
            return $a['start'] <=> $b['start'];
        });

        // Debug: Log all dateRanges before merging
        \Log::info('DateRanges before merging', [
            'total_ranges' => count($dateRanges),
            'ranges' => array_map(function($range) {
                return [
                    'start' => $range['start']->format('Y-m-d'),
                    'end' => $range['end']->format('Y-m-d'),
                    'leave_id' => $range['leave']->id ?? null,
                    'is_emergency' => isset($range['is_emergency']) && $range['is_emergency'],
                ];
            }, $dateRanges),
        ]);

        $mergedRanges = [];
        $processedRangeIndices = []; // Track which dateRanges have been processed
        
        foreach ($dateRanges as $rangeIndex => $range) {
            // Skip if this range was already merged into another range
            if (in_array($rangeIndex, $processedRangeIndices)) {
                \Log::warning('Skipping already processed range', [
                    'range_index' => $rangeIndex,
                    'start' => $range['start']->format('Y-m-d'),
                    'end' => $range['end']->format('Y-m-d'),
                    'leave_id' => $range['leave']->id ?? null,
                ]);
                continue;
            }
            
            // Debug: Log each range being processed
            \Log::info('Processing range in merge loop', [
                'range_index' => $rangeIndex,
                'start' => $range['start']->format('Y-m-d'),
                'end' => $range['end']->format('Y-m-d'),
                'leave_id' => $range['leave']->id ?? null,
                'is_emergency' => isset($range['is_emergency']) && $range['is_emergency'],
            ]);
            
            $merged = false;
            foreach ($mergedRanges as $mergedRangeIndex => &$mergedRange) {
                // Check if ranges actually overlap (not just adjacent)
                // Two ranges overlap if: range1.start <= range2.end AND range1.end >= range2.start
                // But don't merge emergency leaves with regular leaves - they should be separate
                $rangeIsEmergency = isset($range['is_emergency']) && $range['is_emergency'];
                $mergedIsEmergency = isset($mergedRange['is_emergency']) && $mergedRange['is_emergency'];
                
                // Only merge if both are same type (both emergency or both regular)
                // IMPORTANT: Only merge if ranges actually OVERLAP (not just adjacent)
                // Two ranges overlap if: range1.start <= range2.end AND range1.end >= range2.start
                // But we should NOT merge adjacent ranges (e.g., 2026-01-15 and 2026-01-17 should NOT merge)
                $rangesOverlap = $range['start'] <= $mergedRange['end'] && $range['end'] >= $mergedRange['start'];
                
                if ($rangeIsEmergency === $mergedIsEmergency && $rangesOverlap) {
                    // Debug: Log when merging ranges
                    \Log::info('Merging overlapping ranges', [
                        'range_index' => $rangeIndex,
                        'range_start' => $range['start']->format('Y-m-d'),
                        'range_end' => $range['end']->format('Y-m-d'),
                        'range_leave_id' => $range['leave']->id ?? null,
                        'merged_range_index' => $mergedRangeIndex,
                        'merged_range_start' => $mergedRange['start']->format('Y-m-d'),
                        'merged_range_end' => $mergedRange['end']->format('Y-m-d'),
                    ]);
                    
                    // Merge overlapping ranges
                    $mergedRange['start'] = min($mergedRange['start'], $range['start']);
                    $mergedRange['end'] = max($mergedRange['end'], $range['end']);
                    if (isset($range['leave']) && $range['leave']) {
                        // Check if this leave is already in the merged range to avoid duplicates
                        $leaveAlreadyInRange = false;
                        if (isset($mergedRange['leaves'])) {
                            foreach ($mergedRange['leaves'] as $existingLeave) {
                                if ($existingLeave && $existingLeave->id === $range['leave']->id) {
                                    $leaveAlreadyInRange = true;
                                    break;
                                }
                            }
                        }
                        
                        if (!$leaveAlreadyInRange) {
                            $mergedRange['leaves'][] = $range['leave'];
                        } else {
                            \Log::warning('Skipping duplicate leave in merged range', [
                                'leave_id' => $range['leave']->id,
                                'range_start' => $range['start']->format('Y-m-d'),
                                'range_end' => $range['end']->format('Y-m-d'),
                            ]);
                        }
                    }
                    if (isset($range['emergency_leave']) && $range['emergency_leave']) {
                        if (!isset($mergedRange['emergency_leaves'])) {
                            $mergedRange['emergency_leaves'] = [];
                        }
                        $mergedRange['emergency_leaves'][] = $range['emergency_leave'];
                    }
                    $processedRangeIndices[] = $rangeIndex;
                    $merged = true;
                    break;
                }
            }

            if (!$merged) {
                // Debug: Log when creating new merged range
                \Log::info('Creating new merged range (no overlap)', [
                    'range_index' => $rangeIndex,
                    'start' => $range['start']->format('Y-m-d'),
                    'end' => $range['end']->format('Y-m-d'),
                    'leave_id' => $range['leave']->id ?? null,
                ]);
                
                // IMPORTANT: Create a new array with fresh references to avoid reference issues
                $newRange = [
                    'start' => clone $range['start'], // Clone Carbon instance to avoid reference issues
                    'end' => clone $range['end'], // Clone Carbon instance to avoid reference issues
                ];
                
                if (isset($range['is_emergency']) && $range['is_emergency']) {
                    $newRange['is_emergency'] = true;
                    $newRange['emergency_leaves'] = [$range['emergency_leave']];
                } else {
                    // Create new array with leave object to avoid reference issues
                    $newRange['leaves'] = isset($range['leave']) && $range['leave'] ? [$range['leave']] : [];
                }
                
                $mergedRanges[] = $newRange;
                $processedRangeIndices[] = $rangeIndex;
                
                // Debug: Log after adding to mergedRanges
                \Log::info('Added to mergedRanges array', [
                    'merged_ranges_count' => count($mergedRanges),
                    'range_index' => $rangeIndex,
                    'start' => $range['start']->format('Y-m-d'),
                    'end' => $range['end']->format('Y-m-d'),
                    'leave_id' => $range['leave']->id ?? null,
                    'last_merged_range' => [
                        'start' => $newRange['start']->format('Y-m-d'),
                        'end' => $newRange['end']->format('Y-m-d'),
                        'leave_ids' => isset($newRange['leaves']) ? array_map(function($l) { return $l->id ?? null; }, $newRange['leaves']) : [],
                    ],
                ]);
            }
        }
        
        // Debug: Log all mergedRanges before duplicate removal
        \Log::info('MergedRanges before duplicate removal', [
            'total_merged_ranges' => count($mergedRanges),
            'merged_ranges' => array_map(function($mergedRange, $index) {
                $leaves = [];
                if (isset($mergedRange['leaves'])) {
                    foreach ($mergedRange['leaves'] as $leave) {
                        $leaves[] = $leave->id ?? null;
                    }
                }
                return [
                    'index' => $index,
                    'start' => $mergedRange['start']->format('Y-m-d'),
                    'end' => $mergedRange['end']->format('Y-m-d'),
                    'leave_ids' => $leaves,
                    'is_emergency' => isset($mergedRange['is_emergency']) && $mergedRange['is_emergency'],
                ];
            }, $mergedRanges, array_keys($mergedRanges)),
        ]);
        
        // Remove duplicate merged ranges (same start, end, and leave IDs)
        // IMPORTANT: Only remove if EXACT same range (same dates AND same leave IDs)
        $uniqueMergedRanges = [];
        $seenRanges = [];
        // IMPORTANT: Create a fresh copy of mergedRanges array to avoid reference issues
        $mergedRangesCopy = [];
        foreach ($mergedRanges as $index => $range) {
            $mergedRangesCopy[$index] = [
                'start' => clone $range['start'],
                'end' => clone $range['end'],
            ];
            if (isset($range['is_emergency']) && $range['is_emergency']) {
                $mergedRangesCopy[$index]['is_emergency'] = true;
                $mergedRangesCopy[$index]['emergency_leaves'] = isset($range['emergency_leaves']) ? $range['emergency_leaves'] : [];
            } else {
                $mergedRangesCopy[$index]['leaves'] = isset($range['leaves']) && is_array($range['leaves']) ? $range['leaves'] : [];
            }
        }
        $mergedRanges = array_values($mergedRangesCopy);
        
        foreach ($mergedRanges as $mergedRangeIndex => $mergedRange) {
            // IMPORTANT: Get the actual data from the array directly to avoid reference issues
            $actualRange = $mergedRanges[$mergedRangeIndex];
            
            // Debug: Log the actual range data before processing
            $debugLeaveIds = [];
            if (isset($actualRange['leaves']) && is_array($actualRange['leaves'])) {
                foreach ($actualRange['leaves'] as $leave) {
                    $debugLeaveIds[] = $leave->id ?? null;
                }
            }
            \Log::info('Processing merged range for duplicate check', [
                'merged_range_index' => $mergedRangeIndex,
                'actual_range_start' => $actualRange['start']->format('Y-m-d'),
                'actual_range_end' => $actualRange['end']->format('Y-m-d'),
                'actual_leave_ids' => $debugLeaveIds,
            ]);
            
            $currentRange = [
                'start' => $actualRange['start'],
                'end' => $actualRange['end'],
            ];
            
            if (isset($actualRange['is_emergency']) && $actualRange['is_emergency']) {
                $currentRange['is_emergency'] = true;
                $currentRange['emergency_leaves'] = isset($actualRange['emergency_leaves']) ? $actualRange['emergency_leaves'] : [];
            } else {
                // Deep copy the leaves array to avoid reference issues
                $currentRange['leaves'] = [];
                if (isset($actualRange['leaves']) && is_array($actualRange['leaves'])) {
                    foreach ($actualRange['leaves'] as $leave) {
                        $currentRange['leaves'][] = $leave; // Keep the object reference, but create new array
                    }
                }
            }
            
            $rangeKey = $currentRange['start']->format('Y-m-d') . '_' . $currentRange['end']->format('Y-m-d');
            $leaveIds = [];
            if (isset($currentRange['leaves']) && is_array($currentRange['leaves'])) {
                foreach ($currentRange['leaves'] as $leave) {
                    if ($leave && isset($leave->id)) {
                        $leaveIds[] = $leave->id;
                    }
                }
                sort($leaveIds); // Sort to ensure consistent key
            }
            // Include emergency leaves in key if present
            if (isset($currentRange['is_emergency']) && $currentRange['is_emergency'] && isset($currentRange['emergency_leaves'])) {
                foreach ($currentRange['emergency_leaves'] as $emergencyLeave) {
                    if ($emergencyLeave && isset($emergencyLeave->id)) {
                        $leaveIds[] = 'emergency_' . $emergencyLeave->id;
                    }
                }
                sort($leaveIds);
            }
            $rangeKey .= '_' . implode(',', $leaveIds);
            
            // Debug: Log each range being checked
            \Log::info('Checking for duplicate merged range', [
                'merged_range_index' => $mergedRangeIndex,
                'range_start' => $currentRange['start']->format('Y-m-d'),
                'range_end' => $currentRange['end']->format('Y-m-d'),
                'leave_ids' => $leaveIds,
                'range_key' => $rangeKey,
                'already_seen' => in_array($rangeKey, $seenRanges),
            ]);
            
            if (!in_array($rangeKey, $seenRanges)) {
                $seenRanges[] = $rangeKey;
                $uniqueMergedRanges[] = $currentRange;
            } else {
                \Log::warning('Removing duplicate merged range', [
                    'merged_range_index' => $mergedRangeIndex,
                    'range_start' => $currentRange['start']->format('Y-m-d'),
                    'range_end' => $currentRange['end']->format('Y-m-d'),
                    'leave_ids' => $leaveIds,
                    'range_key' => $rangeKey,
                ]);
            }
        }
        $mergedRanges = $uniqueMergedRanges;
        
        // Debug: Log all mergedRanges after removing duplicates
        \Log::info('MergedRanges after removing duplicates', [
            'total_merged_ranges' => count($mergedRanges),
            'merged_ranges' => array_map(function($mergedRange) {
                $leaves = [];
                if (isset($mergedRange['leaves'])) {
                    foreach ($mergedRange['leaves'] as $leave) {
                        $leaves[] = $leave->id ?? null;
                    }
                }
                return [
                    'start' => $mergedRange['start']->format('Y-m-d'),
                    'end' => $mergedRange['end']->format('Y-m-d'),
                    'leave_ids' => $leaves,
                    'is_emergency' => isset($mergedRange['is_emergency']) && $mergedRange['is_emergency'],
                ];
            }, $mergedRanges),
        ]);

        // Recalculate totals from merged ranges (unique days)
        $leaveDays = 0;
        $payableLeaveDays = 0;
        $nonPayableLeaveDays = 0;
        $leaveDetails = [];

        foreach ($mergedRanges as $mergedRange) {
            $daysInRange = $mergedRange['start']->diffInDays($mergedRange['end']) + 1;

            // Check if this is an emergency leave (Temporary leave)
            if (isset($mergedRange['is_emergency']) && $mergedRange['is_emergency']) {
                // Check payable status from LeaveType model
                $isPayable = false;
                $leaveTypeName = 'Temporary Leave';
                
                // Process each emergency leave in the merged range
                if (isset($mergedRange['emergency_leaves']) && count($mergedRange['emergency_leaves']) > 0) {
                    $emergencyLeave = $mergedRange['emergency_leaves'][0]; // Use first one for type
                    $emergencyLeaveType = $emergencyLeave->leave_type ?? 'emergency';
                    
                    // Try to find LeaveType by matching short_name or full_name directly first
                    $matchingLeaveType = $leaveTypes->first(function($lt) use ($emergencyLeaveType) {
                        $ltShortName = strtolower($lt->short_name);
                        $ltFullName = strtolower($lt->full_name);
                        $emergencyType = strtolower($emergencyLeaveType);
                        
                        return $ltShortName === $emergencyType || 
                               $ltFullName === $emergencyType ||
                               strpos($ltFullName, $emergencyType) !== false ||
                               strpos($ltShortName, $emergencyType) !== false;
                    });
                    
                    if ($matchingLeaveType) {
                        $isPayable = $matchingLeaveType->is_payable;
                        $leaveTypeName = $matchingLeaveType->full_name;
                    } else {
                        // If not found, try mapping enum values to common short names
                        $typeMapping = [
                            'medical' => ['ML', 'Medical Leave'],
                            'casual' => ['CL', 'Casual Leave'],
                            'sick' => ['SL', 'Sick Leave'],
                            'personal' => ['PL', 'Personal Leave'],
                            'emergency' => ['EL', 'Emergency Leave'],
                            'other' => ['OTHER', 'Other'],
                        ];
                        
                        $mappedValues = $typeMapping[strtolower($emergencyLeaveType)] ?? ['EL', 'Emergency Leave'];
                        $shortName = $mappedValues[0];
                        $defaultName = $mappedValues[1];
                        
                        $leaveType = $leaveTypes->get($shortName);
                        
                        if ($leaveType) {
                            $isPayable = $leaveType->is_payable;
                            $leaveTypeName = $leaveType->full_name;
                        } else {
                            // Default to non-payable if not found
                            $isPayable = false;
                            $leaveTypeName = $defaultName;
                        }
                    }
                }
                
                if ($isPayable) {
                    $payableLeaveDays += $daysInRange;
                } else {
                    $nonPayableLeaveDays += $daysInRange;
                }
                
                $leaveDetails[] = [
                    'type' => $leaveTypeName,
                    'days' => $daysInRange,
                    'is_payable' => $isPayable,
                ];
                $leaveDays += $daysInRange;
                continue;
            }

            // If multiple leaves are merged (overlapping), we need to count unique days correctly
            // IMPORTANT: Each leave type should be counted only ONCE per merged range
            // If same leave type appears in multiple leaves in the same merged range, we use the maximum days
            // This ensures we don't double-count overlapping leaves of the same type
            $processedLeaveTypes = [];
            
            // Debug: Log all leaves in merged range
            \Log::info('Processing merged range', [
                'range_start' => $mergedRange['start']->format('Y-m-d'),
                'range_end' => $mergedRange['end']->format('Y-m-d'),
                'days_in_range' => $daysInRange,
                'leaves_count' => count($mergedRange['leaves'] ?? []),
            ]);
            
            foreach ($mergedRange['leaves'] as $leaveIndex => $leave) {
                if ($leave && $leave->leaveTypes && $leave->leaveTypes->count() > 0) {
                    foreach ($leave->leaveTypes as $leaveType) {
                        // Use leave type ID as key to ensure each leave type is processed only once per merged range
                        $leaveTypeKey = $leaveType->id;
                        
                        // Get days from pivot table (this is the actual days for this leave)
                        $daysForType = $leaveType->pivot->days ?? 0;
                        
                        // Debug: Log each leave type being checked
                        \Log::info('Checking leave type in merged range', [
                            'leave_index' => $leaveIndex,
                            'leave_id' => $leave->id ?? null,
                            'leave_type_id' => $leaveType->id,
                            'leave_type_name' => $leaveType->full_name ?? $leaveType->short_name,
                            'days_for_type' => $daysForType,
                            'is_payable' => $leaveType->is_payable,
                            'already_processed' => isset($processedLeaveTypes[$leaveTypeKey]),
                        ]);
                        
                        // IMPORTANT: Add all leave types with their days from pivot table
                        // Don't use max() - add all leave types separately even if same leave type
                        // Each leave application has its own entry in pivot table with days
                        if (!isset($processedLeaveTypes[$leaveTypeKey])) {
                            // First time processing this leave type in this range
                            $processedLeaveTypes[$leaveTypeKey] = [
                                'days' => $daysForType,
                                'is_payable' => $leaveType->is_payable,
                                'name' => $leaveType->full_name ?? $leaveType->short_name,
                            ];
                            
                            // Debug: Log when adding new leave type
                            \Log::info('Adding leave type from pivot table', [
                                'leave_id' => $leave->id ?? null,
                                'leave_type_id' => $leaveType->id,
                                'leave_type_name' => $leaveType->full_name ?? $leaveType->short_name,
                                'days_from_pivot' => $daysForType,
                                'is_payable' => $leaveType->is_payable,
                            ]);
                        } else {
                            // Same leave type appears again - ADD the days (don't use max)
                            // This handles cases where same leave type appears in multiple separate leaves
                            // For example: 10 days AL (Jan 22-31) and 1 day AL (Jan 17) - we count 11 days total
                            $oldDays = $processedLeaveTypes[$leaveTypeKey]['days'];
                            $processedLeaveTypes[$leaveTypeKey]['days'] = $processedLeaveTypes[$leaveTypeKey]['days'] + $daysForType;
                            
                            // Debug: Log when adding days to existing leave type
                            \Log::info('Adding days to existing leave type from pivot table', [
                                'leave_id' => $leave->id ?? null,
                                'leave_type_id' => $leaveType->id,
                                'leave_type_name' => $leaveType->full_name ?? $leaveType->short_name,
                                'old_days' => $oldDays,
                                'days_to_add' => $daysForType,
                                'new_total_days' => $processedLeaveTypes[$leaveTypeKey]['days'],
                            ]);
                            
                            // Ensure payable status matches (should be same for same leave type)
                            if ($processedLeaveTypes[$leaveTypeKey]['is_payable'] !== $leaveType->is_payable) {
                                \Log::warning('Leave type payable status mismatch', [
                                    'leave_type_id' => $leaveType->id,
                                    'existing_payable' => $processedLeaveTypes[$leaveTypeKey]['is_payable'],
                                    'new_payable' => $leaveType->is_payable,
                                ]);
                                // Use the leave type's payable status (should be consistent)
                                $processedLeaveTypes[$leaveTypeKey]['is_payable'] = $leaveType->is_payable;
                            }
                        }
                    }
                } elseif ($leave) {
                    // If no leave types, assume non-payable
                    // Only add once per merged range
                    if (empty($processedLeaveTypes)) {
                        $processedLeaveTypes['no_type'] = [
                            'days' => $daysInRange,
                            'is_payable' => false,
                            'name' => $leave->leave_type ?? 'Leave',
                        ];
                    }
                }
            }
            
            // Debug: Log all processed leave types before final processing
            \Log::info('Processed leave types summary', [
                'total_leave_types' => count($processedLeaveTypes),
                'leave_types' => array_map(function($lt) {
                    return [
                        'name' => $lt['name'],
                        'days' => $lt['days'],
                        'is_payable' => $lt['is_payable'],
                    ];
                }, $processedLeaveTypes),
            ]);
            
            // Now process the accumulated leave types (each leave type appears only once)
            foreach ($processedLeaveTypes as $leaveTypeData) {
                // Debug: Log each leave type being processed
                \Log::info('Processing leave type in merged range', [
                    'name' => $leaveTypeData['name'],
                    'days' => $leaveTypeData['days'],
                    'is_payable' => $leaveTypeData['is_payable'],
                ]);
                
                if ($leaveTypeData['is_payable']) {
                    $payableLeaveDays += $leaveTypeData['days'];
                } else {
                    $nonPayableLeaveDays += $leaveTypeData['days'];
                }
                
                $leaveDetails[] = [
                    'type' => $leaveTypeData['name'],
                    'days' => $leaveTypeData['days'],
                    'is_payable' => $leaveTypeData['is_payable'],
                ];
            }

            // Count unique days only once (merged range already handles overlaps)
            $leaveDays += $daysInRange;
        }

        return [
            'leaveDays' => $leaveDays,
            'payableLeaveDays' => $payableLeaveDays,
            'nonPayableLeaveDays' => $nonPayableLeaveDays,
            'leaveDetails' => $leaveDetails,
        ];
    }

    private function calculateDraftData(Carbon $runMonth): array
    {
        $start = $runMonth->copy()->startOfMonth();
        $end = $runMonth->copy()->endOfMonth();

        $employees = Employee::approved()->active()->with('department')->get();
        $salaryTypes = SalaryType::where('is_selected', true)->get();
        $overrides = SalaryTypeEmployee::whereIn('salary_type_id', $salaryTypes->pluck('id'))
            ->where(function ($query) use ($start) {
                $query->whereNull('effective_month')
                      ->orWhereDate('effective_month', $start->format('Y-m-d'));
            })
            ->with('project')
            ->orderByRaw('CASE WHEN effective_month IS NULL THEN 1 ELSE 0 END')
            ->get()
            ->groupBy('salary_type_id');

        $attendanceSummaries = EmployeeAttendanceSummary::whereIn('employee_id', $employees->pluck('id'))
            ->whereBetween('month', [$start, $start])
            ->get()
            ->keyBy('employee_id');

        // Get leaves for the month with leave types (to check payable status)
        $leaves = LeaveApplication::where('status', 'approved')
            ->where(function($query) use ($start, $end) {
                $query->whereBetween('start_date', [$start, $end])
                      ->orWhereBetween('end_date', [$start, $end])
                      ->orWhere(function($q) use ($start, $end) {
                          $q->where('start_date', '<=', $start)
                            ->where('end_date', '>=', $end);
                      });
            })
            ->with('leaveTypes')
            ->get()
            ->groupBy('employee_id');

        // Get emergency leaves for the month
        $emergencyLeaves = EmployeeEmergencyLeave::where('status', 'approved')
            ->whereBetween('leave_date', [$start, $end])
            ->get()
            ->groupBy('employee_id');

        // Get holidays for the month
        $holidayCalendars = HolidayCalendar::whereBetween('holiday_date', [$start, $end])->get();
        $employeeHolidays = EmployeeHoliday::whereIn('holiday_calendar_id', $holidayCalendars->pluck('id'))
            ->get()
            ->groupBy('employee_id');

        // Get OT entries
        $otEntries = EmployeeOvertime::whereBetween('ot_date', [$start, $end])
            ->where('is_approved', true)
            ->get()
            ->groupBy('employee_id');

        $draftItems = [];

        foreach ($employees as $employee) {
            $salaryRecord = $employee->getSalaryForDate($start);
            if (!$salaryRecord) {
                continue;
            }

            // Get present days from daily attendance table (approved, non-leave records)
            // Count all records in the date range first
            $totalDailyAttendances = EmployeeDailyAttendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$start, $end])
                ->count();
            
            // Count only approved, non-leave records with start_time and end_time
            $dailyAttendances = EmployeeDailyAttendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$start, $end])
                ->where('status', 'approved')
                ->where(function($query) {
                    $query->where('is_leave', false)
                          ->orWhereNull('is_leave');
                })
                ->whereNotNull('start_time')
                ->whereNotNull('end_time')
                ->count();
            
            // ALWAYS use daily attendance count if records exist in the table (even if 0)
            // Only fallback to EmployeeAttendanceSummary if NO records exist in daily attendance table
            $attendance = $attendanceSummaries->get($employee->id);
            if ($totalDailyAttendances > 0) {
                // Use daily attendance count (even if it's 0 due to conditions)
                $presentDays = $dailyAttendances;
            } else {
                // No records in daily attendance table, fallback to summary
                $presentDays = $attendance ? (float) $attendance->present_days : 0;
            }
            
            // Use actual calendar days of the month (28, 29, 30, or 31) instead of stored total_days
            $totalDays = $start->daysInMonth;

            // Calculate leaves with payable/non-payable breakdown
            // Handle overlaps, extensions, and early returns properly
            $employeeLeaves = $leaves->get($employee->id, collect());
            $employeeEmergencyLeaves = $emergencyLeaves->get($employee->id, collect());
            $leaveCalculation = $this->calculateUniqueLeaveDays($employeeLeaves, $employeeEmergencyLeaves, $start, $end);
            $leaveDays = $leaveCalculation['leaveDays'];
            $payableLeaveDays = $leaveCalculation['payableLeaveDays'];
            $nonPayableLeaveDays = $leaveCalculation['nonPayableLeaveDays'];
            $leaveDetails = $leaveCalculation['leaveDetails'];

            // Debug: Log leave calculation
            \Log::info('Leave Calculation Result', [
                'employee_id' => $employee->id,
                'leave_days' => $leaveDays,
                'payable_leave_days' => $payableLeaveDays,
                'non_payable_leave_days' => $nonPayableLeaveDays,
                'leave_details_count' => count($leaveDetails),
            ]);

            // Calculate emergency leaves
            $employeeEmergencyLeaves = $emergencyLeaves->get($employee->id, collect());
            $emergencyLeaveDays = $employeeEmergencyLeaves->count();

            // Calculate holidays - only count holidays assigned to this employee
            // Exclude Sunday holidays (already counted in Sundays)
            $employeeHolidayIds = $employeeHolidays->get($employee->id, collect())->pluck('holiday_calendar_id')->toArray();
            $assignedHolidays = $holidayCalendars->whereIn('id', $employeeHolidayIds);
            
            // Count only non-Sunday holidays (Sunday holidays are already counted in Sundays)
            $holidayDays = $assignedHolidays->filter(function($holiday) {
                $holidayDate = $holiday->holiday_date instanceof \Carbon\Carbon 
                    ? $holiday->holiday_date 
                    : Carbon::parse($holiday->holiday_date);
                return $holidayDate->dayOfWeek !== Carbon::SUNDAY;
            })->count();

            // Calculate OT
            $employeeOtEntries = $otEntries->get($employee->id, collect());
            $otHours = round($employeeOtEntries->sum('hours'), 2);
            $originalTotal = (float) ($salaryRecord->total_amount ?? $salaryRecord->amount);
            $otAmount = round($employeeOtEntries->sum(function ($entry) use ($originalTotal) {
                if ($entry->amount) {
                    return $entry->amount;
                }
                $hourlyRate = $originalTotal / 240;
                $rate = $entry->rate ?: $hourlyRate * 1.5;
                return $entry->hours * $rate;
            }), 2);

            // Calculate salary ratio using present_days from daily attendance (excluding Sundays)
            // Calculate attendance deduction first to get present days (excluding Sundays) and Sundays count
            // We need both before calculating ratio for basic/total
            $tempAttendanceDeduction = $this->calculateAttendanceDeduction($employee, $start, $end, $originalTotal, 0, $payableLeaveDays);
            $sundaysCount = $tempAttendanceDeduction['sundays_count'] ?? 0;
            $sundaysPresentCount = $tempAttendanceDeduction['sundays_present_count'] ?? 0;
            $holidaysCount = $tempAttendanceDeduction['holidays_count'] ?? 0;
            $holidaysPresentCount = $tempAttendanceDeduction['holidays_present_count'] ?? 0;
            // Use present_days from calculateAttendanceDeduction (which excludes Sundays) instead of EmployeeAttendanceSummary
            $presentDaysExcludingSundays = $tempAttendanceDeduction['present_days'] ?? 0;
            
            // Verify presentDaysExcludingSundays - if it seems too high, it might include Sundays
            // Double-check by counting non-Sunday attendances directly
            $verifyPresentDays = EmployeeDailyAttendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$start, $end])
                ->where('status', 'approved')
                ->where(function($query) {
                    $query->where('is_leave', false)->orWhereNull('is_leave');
                })
                ->whereNotNull('start_time')
                ->whereNotNull('end_time')
                ->get()
                ->filter(function($attendance) {
                    $date = $attendance->date;
                    if ($date instanceof \Carbon\Carbon) {
                        return $date->dayOfWeek !== Carbon::SUNDAY;
                    } elseif (is_string($date)) {
                        try {
                            return Carbon::parse($date)->dayOfWeek !== Carbon::SUNDAY;
                        } catch (\Exception $e) {
                            return true;
                        }
                    }
                    return true;
                })
                ->count();
            
            // Use verified count if it's different (more accurate)
            if (abs($presentDaysExcludingSundays - $verifyPresentDays) > 0.1) {
                $presentDaysExcludingSundays = $verifyPresentDays;
            }
            
            // Debug: Log the values we got from calculateAttendanceDeduction
            \Log::info('Sunday Calculation - Values from calculateAttendanceDeduction', [
                'employee_id' => $employee->id,
                'presentDaysExcludingSundays' => $presentDaysExcludingSundays,
                'sundaysCount' => $sundaysCount,
                'sundaysPresentCount' => $sundaysPresentCount,
                'tempAttendanceDeduction' => $tempAttendanceDeduction,
            ]);
            
            // Calculate basic and total with Sunday OT rate adjustment
            // Base calculation: normal days + Sundays (at normal rate)
            // Then add extra amount based on OT rate from settings for each Sunday where employee is present
            $actualCalendarDays = $start->daysInMonth;
            $dailyRate = $actualCalendarDays > 0 ? $originalTotal / $actualCalendarDays : 0;
            
            // Get OT settings to calculate Sunday OT multiplier
            $otSettings = OtSetting::getSettings();
            $otRate = $otSettings->auto_calculate_rate;
            
            // Get working hours for OT multiplier calculation
            $activeShift = $employee->getActiveShiftForDate($start);
            $workingHours = $activeShift ? (float) $activeShift->total_working_hours : 8;
            $hourlyRate = $workingHours > 0 ? $dailyRate / $workingHours : 0;
            
            // Calculate OT multiplier: if OT rate is set, use it; otherwise use 1.5x hourly rate
            // OT rate from settings is per hour (e.g., ₹14.18 per hour)
            // For Sunday calculation, we need multiplier (e.g., 1.5x means 1.5 times the hourly rate)
            if ($otRate && $otRate > 0 && $hourlyRate > 0) {
                $calculatedMultiplier = $otRate / $hourlyRate;
                // If calculated multiplier is less than 0.5, it's likely wrong
                // OT rate should be >= hourly rate (for 1x) or >= 1.5x hourly rate (for 1.5x)
                // If multiplier is too small, assume OT rate is stored as multiplier directly
                if ($calculatedMultiplier < 0.5) {
                    // OT rate might be stored as multiplier (e.g., 1.5), use it directly
                    $otMultiplier = $otRate;
                } else {
                    // OT rate is actual rate per hour, calculate multiplier
                    $otMultiplier = $calculatedMultiplier;
                }
            } else {
                // Default to 1.5x if OT rate not set
                $otMultiplier = 1.5;
            }
            
            // Ensure multiplier is at least 1.0 (OT should be >= normal rate)
            if ($otMultiplier < 1.0) {
                $otMultiplier = 1.5; // Fallback to default 1.5x
            }
            
            // Only use manual count if calculateAttendanceDeduction returned 0 or missing
            // Don't override if it's less than manual count, because calculateAttendanceDeduction
            // correctly excludes non-payable leave Sundays, which manual count doesn't
            if ($sundaysCount == 0) {
                $sundaysInMonth = $this->getSundaysInMonth($start, $end);
                $manualSundaysCount = $sundaysInMonth->count();
                $sundaysCount = $manualSundaysCount;
            }
            
            // Re-count Sundays present if needed or if count is 0
            if ($sundaysPresentCount == 0 || $sundaysPresentCount < 0) {
                    $sundayAttendancesCheck = EmployeeDailyAttendance::where('employee_id', $employee->id)
                        ->whereBetween('date', [$start, $end])
                        ->where('status', 'approved')
                        ->where(function($query) {
                            $query->where('is_leave', false)->orWhereNull('is_leave');
                        })
                        ->whereNotNull('start_time')
                        ->whereNotNull('end_time')
                        ->get()
                        ->filter(function($attendance) {
                            $date = $attendance->date;
                            if ($date instanceof \Carbon\Carbon) {
                                return $date->dayOfWeek === Carbon::SUNDAY;
                            } elseif (is_string($date)) {
                                try {
                                    $carbonDate = Carbon::parse($date);
                                    return $carbonDate->dayOfWeek === Carbon::SUNDAY;
                                } catch (\Exception $e) {
                                    return false;
                                }
                            }
                            return false;
                        });
                    $sundaysPresentCount = $sundayAttendancesCheck->count();
            }
            
            // Base amount: (Present days excluding Sundays + Payable leave days + All Sundays + Holidays) × Daily Rate
            // Holidays are treated as present days (similar to Sundays)
            // IMPORTANT: Cap baseDays at totalDays (calendar days) to prevent exceeding original salary
            $baseDays = $presentDaysExcludingSundays + $payableLeaveDays + $sundaysCount + $holidaysCount;
            $baseDays = min($baseDays, $totalDays); // Cap at calendar days to prevent exceeding original
            $baseAmount = $baseDays * $dailyRate;
            
            // Check if OT is applicable for this employee before calculating Sunday and Holiday OT adjustment
            $salaryForDate = $employee->getSalaryForDate($start);
            $isOtApplicable = false;
            if ($salaryForDate) {
                $isOtApplicable = (bool) $salaryForDate->ot_applicable;
            }
            
            // Add extra amount for each Sunday where employee is present (OT rate adjustment)
            // Extra = (OT multiplier - 1) × daily rate (since 1x is already included in base)
            // Only apply if OT is applicable for this employee
            $sundayOTAdjustment = 0;
            if ($isOtApplicable) {
                $sundayOTAdjustment = $sundaysPresentCount * $dailyRate * ($otMultiplier - 1);
            }
            
            // Add extra amount for each holiday where employee is present (OT rate adjustment)
            // Extra = (OT multiplier - 1) × daily rate (since 1x is already included in base)
            // Only apply if OT is applicable for this employee
            // NOTE: These OT adjustments are NOT added to total_amount, only to OT amount (which goes to net salary)
            $holidayOTAdjustment = 0;
            if ($isOtApplicable) {
                $holidayOTAdjustment = $holidaysPresentCount * $dailyRate * ($otMultiplier - 1);
            }
            
            // IMPORTANT: Total amount should NOT include OT adjustments (Sunday/Holiday OT)
            // OT adjustments will be added to OT amount, which is then added to net salary only
            $total = round($baseAmount, 2);
            
            // Debug: Check database values directly
            $dbAttendances = EmployeeDailyAttendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$start, $end])
                ->where('status', 'approved')
                ->where(function($query) {
                    $query->where('is_leave', false)->orWhereNull('is_leave');
                })
                ->whereNotNull('start_time')
                ->whereNotNull('end_time')
                ->get();
            
            $dbPresentDays = $dbAttendances->filter(function($att) {
                $date = $att->date instanceof \Carbon\Carbon ? $att->date : Carbon::parse($att->date);
                return $date->dayOfWeek !== Carbon::SUNDAY;
            })->count();
            
            $dbSundayAttendances = $dbAttendances->filter(function($att) {
                $date = $att->date instanceof \Carbon\Carbon ? $att->date : Carbon::parse($att->date);
                return $date->dayOfWeek === Carbon::SUNDAY;
            });
            
            $dbSundaysInMonth = $this->getSundaysInMonth($start, $end)->count();
            $dbSundaysPresent = $dbSundayAttendances->count();
            
            // Debug: Log final calculation values with database verification
            \Log::info('Final Sunday Calculation with DB Verification', [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'month' => $start->format('Y-m'),
                'original_total' => $originalTotal,
                'actual_calendar_days' => $actualCalendarDays,
                'daily_rate' => $dailyRate,
                'calculated_presentDaysExcludingSundays' => $presentDaysExcludingSundays,
                'db_presentDaysExcludingSundays' => $dbPresentDays,
                'payableLeaveDays' => $payableLeaveDays,
                'calculated_sundaysCount' => $sundaysCount,
                'db_sundaysInMonth' => $dbSundaysInMonth,
                'calculated_sundaysPresentCount' => $sundaysPresentCount,
                'db_sundaysPresent' => $dbSundaysPresent,
                'baseDays' => $baseDays,
                'baseAmount' => $baseAmount,
                'otMultiplier' => $otMultiplier,
                'sundayOTAdjustment' => $sundayOTAdjustment,
                'total' => $total,
                'db_attendance_dates' => $dbAttendances->map(function($att) {
                    $date = $att->date instanceof \Carbon\Carbon ? $att->date : Carbon::parse($att->date);
                    return [
                        'date' => $date->format('Y-m-d'),
                        'day' => $date->format('l'),
                        'is_sunday' => $date->dayOfWeek === Carbon::SUNDAY,
                    ];
                })->toArray(),
            ]);
            
            // Force use database values if different
            if (abs($presentDaysExcludingSundays - $dbPresentDays) > 0.1) {
                $presentDaysExcludingSundays = $dbPresentDays;
            }
            // Don't override sundaysCount - calculateAttendanceDeduction correctly excludes non-payable leave Sundays
            // $dbSundaysInMonth includes ALL Sundays, but we need to exclude non-payable leave Sundays
            // if ($sundaysCount != $dbSundaysInMonth) {
            //     $sundaysCount = $dbSundaysInMonth;
            // }
            if ($sundaysPresentCount != $dbSundaysPresent) {
                $sundaysPresentCount = $dbSundaysPresent;
            }
            
            // Recalculate with corrected values
            // Get holidays count from attendance deduction
            $holidaysCountRecalc = $tempAttendanceDeduction['holidays_count'] ?? 0;
            $holidaysPresentCountRecalc = $tempAttendanceDeduction['holidays_present_count'] ?? 0;
            $baseDays = $presentDaysExcludingSundays + $payableLeaveDays + $sundaysCount + $holidaysCountRecalc;
            $baseDays = min($baseDays, $totalDays); // Cap at calendar days to prevent exceeding original
            $baseAmount = $baseDays * $dailyRate;
            
            // Check if OT is applicable for this employee before calculating Sunday and Holiday OT adjustment
            $salaryForDateRecalc = $employee->getSalaryForDate($start);
            $isOtApplicableRecalc = false;
            if ($salaryForDateRecalc) {
                $isOtApplicableRecalc = (bool) $salaryForDateRecalc->ot_applicable;
            }
            
            // Add extra amount for each Sunday where employee is present (OT rate adjustment)
            // Only apply if OT is applicable for this employee
            $sundayOTAdjustment = 0;
            if ($isOtApplicableRecalc) {
                $sundayOTAdjustment = $sundaysPresentCount * $dailyRate * ($otMultiplier - 1);
            }
            
            // Add extra amount for each holiday where employee is present (OT rate adjustment)
            // Only apply if OT is applicable for this employee
            // NOTE: These OT adjustments are NOT added to total_amount, only to OT amount (which goes to net salary)
            $holidayOTAdjustment = 0;
            if ($isOtApplicableRecalc) {
                $holidayOTAdjustment = $holidaysPresentCountRecalc * $dailyRate * ($otMultiplier - 1);
            }
            
            // IMPORTANT: Total amount should NOT include OT adjustments (Sunday/Holiday OT)
            // OT adjustments will be added to OT amount, which is then added to net salary only
            $total = round($baseAmount, 2);
            
            // Debug: Log calculation values (remove after verification)
            \Log::info('Sunday Calculation Debug', [
                'employee_id' => $employee->id,
                'presentDaysExcludingSundays' => $presentDaysExcludingSundays,
                'payableLeaveDays' => $payableLeaveDays,
                'sundaysCount' => $sundaysCount,
                'sundaysPresentCount' => $sundaysPresentCount,
                'baseDays' => $baseDays,
                'dailyRate' => $dailyRate,
                'baseAmount' => $baseAmount,
                'otMultiplier' => $otMultiplier,
                'sundayOTAdjustment' => $sundayOTAdjustment,
                'total' => $total,
                'originalTotal' => $originalTotal,
                'actualCalendarDays' => $actualCalendarDays,
            ]);
            
            // Temporary: Add to draft items for debugging (remove after fix)
            // This will help us see the values in the preview page
            
            // Calculate basic proportionally
            $originalBasic = (float) $salaryRecord->amount;
            
            // Calculate ratio for use in other calculations (components, credits, etc.)
            // Ratio represents the attendance adjustment factor
            $ratio = $originalTotal > 0 ? $total / $originalTotal : 1;
            
            // Calculate basic using the same method as calculateDraftData: basic = originalBasic * ratio
            $basic = round($originalBasic * $ratio, 2);
            
            // Calculate leave deduction amount for non-payable leave days
            $leaveDeductionAmount = 0;
            if ($nonPayableLeaveDays > 0 && $totalDays > 0) {
                // Daily rate = total salary / total days in month
                $dailyRate = $originalTotal / $totalDays;
                $leaveDeductionAmount = round($nonPayableLeaveDays * $dailyRate, 2);
            }

            // Calculate attendance-based deduction (based on actual working hours vs expected)
            // Pass total leave days (payable + non-payable) for expected days calculation
            // Use total leave days (leaveDays) instead of just payable leave days for expected days
            $attendanceDeduction = $this->calculateAttendanceDeduction($employee, $start, $end, $originalTotal, $otHours, $payableLeaveDays, $leaveDays);
            $attendanceDeductionAmount = $attendanceDeduction['deduction_amount'];
            $attendanceDeductionHours = $attendanceDeduction['deduction_hours'];
            $attendancePresentDays = $attendanceDeduction['present_days'];
            
            // Debug: Log basic calculation (after attendancePresentDays is defined)
            \Log::info('Basic Calculation Debug - calculateDraftData', [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'originalBasic' => $originalBasic,
                'originalTotal' => $originalTotal,
                'total' => $total,
                'ratio' => $ratio,
                'calculated_basic' => $basic,
                'formula' => "$originalBasic * $ratio = $basic",
                'total_days' => $totalDays,
                'present_days' => $attendancePresentDays,
                'payable_leave_days' => $payableLeaveDays,
                'sundays_count' => $sundaysCount ?? 0,
                'holidays_count' => $holidaysCount ?? 0,
            ]);
            $expectedDays = $attendanceDeduction['expected_days'] ?? 0;
            $expectedHours = $attendanceDeduction['expected_hours'];
            $actualHours = $attendanceDeduction['actual_hours'];
            $actualNetHours = $attendanceDeduction['actual_net_hours'];
            $shortfallHours = $attendanceDeduction['shortfall_hours'];
            $sundayOTAmount = $attendanceDeduction['sunday_ot_amount'] ?? 0;
            $holidayOTAmount = $attendanceDeduction['holiday_ot_amount'] ?? 0;
            $sundaysCount = $attendanceDeduction['sundays_count'] ?? 0;
            $holidaysCount = $attendanceDeduction['holidays_count'] ?? 0;
            
            // Add Sunday and Holiday extra amount to OT amount column
            // Sunday extra amount = (OT multiplier - 1) × daily rate × number of Sundays present
            // Holiday extra amount = (OT multiplier - 1) × daily rate × number of holidays present
            // These are the extra amounts that should be shown in OT amount column
            $otAmount += $sundayOTAmount;
            $otAmount += $holidayOTAmount;
            
            // Get working hours from shift for display
            $activeShift = $employee->getActiveShiftForDate($start);
            $workingHours = $activeShift ? (float) $activeShift->total_working_hours : 8; // Default 8 if no shift

            // Get salary type components (credits and debits) - no hardcoded calculations
            // Credits calculate with original basic, debits calculate with new basic (attendance-adjusted)
            // Credits are adjusted by attendance ratio (present days / total days)
            $components = $this->buildComponentsForEmployee($employee, $salaryTypes, $overrides, $start, $basic, $originalBasic, $ratio);
            $creditsTotal = $components['credits'];
            $debitsTotal = $components['debits'];

            // Calculate total present days = actual present days (excluding Sundays AND Holidays) + sundays + holidays
            // IMPORTANT: Double-counting prevention:
            // 1. Use $attendancePresentDays (from calculateAttendanceDeduction) which EXCLUDES Sundays AND Holidays
            // 2. If a Sunday is also a holiday, it's counted ONLY in sundays_count (NOT in holidays_count)
            // 3. holidays_count only includes non-Sunday holidays (Sunday holidays are skipped in the holiday loop)
            // 4. If employee is present on a holiday, it's counted ONLY in holidays_count (NOT in present_days)
            // This ensures: total_present_days = present_days_excluding_sundays_and_holidays + sundays_count + holidays_count (no double-counting)
            // This is what should be used for completeness check
            $sundaysCount = $attendanceDeduction['sundays_count'] ?? 0;
            $holidaysCount = $attendanceDeduction['holidays_count'] ?? 0;
            // Use $attendancePresentDays (which excludes Sundays AND Holidays) instead of $presentDays (which includes both)
            $totalPresentDays = $attendancePresentDays + $sundaysCount + $holidaysCount;
            
            // Debug: Log total present days calculation to verify no double-counting
            \Log::info('Total Present Days Calculation', [
                'employee_id' => $employee->id,
                'present_days_including_sundays_and_holidays' => $presentDays,
                'present_days_excluding_sundays_and_holidays' => $attendancePresentDays,
                'sundays_count' => $sundaysCount,
                'holidays_count' => $holidaysCount,
                'total_present_days' => $totalPresentDays,
                'calculation' => "$attendancePresentDays + $sundaysCount + $holidaysCount = $totalPresentDays",
                'note' => 'Using present_days_excluding_sundays_and_holidays to prevent double-counting'
            ]);
            
            // Check if employee days match: total_present_days + leave_days = total_days
            // Note: Emergency Leaves are already included in leaveDays from calculateUniqueLeaveDays
            $totalAccountedDays = $totalPresentDays + $leaveDays;
            $isComplete = abs($totalAccountedDays - $totalDays) <= 0.01; // Allow small floating point differences

            if (!$isComplete) {
                // --- FINAL BULLETPROOF RECONCILIATION ---
                $presentDates = \App\Models\EmployeeDailyAttendance::where('employee_id', $employee->id)
                    ->whereBetween('date', [$start, $end])
                    ->where('status', 'approved')
                    ->where(function($q) { $q->where('is_leave', false)->orWhereNull('is_leave'); })
                    ->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('Y-m-d'))->toArray();

                // Get ALL approved leave dates DIRECTLY for this employee
                $allApprovedLeaves = \App\Models\LeaveApplication::where('employee_id', $employee->id)
                    ->where('status', 'approved')
                    ->get();
                $leaveRangeStrs = [];
                foreach ($allApprovedLeaves as $la) {
                    $laS = \Carbon\Carbon::parse($la->start_date);
                    $laE = \Carbon\Carbon::parse($la->end_date);
                    $daysDiff = $laS->diffInDays($laE);
                    for ($i = 0; $i <= $daysDiff; $i++) {
                        $leaveRangeStrs[] = $laS->copy()->addDays($i)->format('Y-m-d');
                    }
                }
                $leaveRangeStrs = array_unique($leaveRangeStrs);

                // Fetch ONLY holidays assigned to this specific employee
                $holidayCalendars = \App\Models\HolidayCalendar::whereBetween('holiday_date', [$start, $end])->get();
                $employeeHolidayIds = \App\Models\EmployeeHoliday::where('employee_id', $employee->id)
                    ->whereIn('holiday_calendar_id', $holidayCalendars->pluck('id'))
                    ->pluck('holiday_calendar_id')->toArray();
                $assignedHolidayDates = $holidayCalendars->whereIn('id', $employeeHolidayIds)
                    ->map(fn($h) => \Carbon\Carbon::parse($h->holiday_date)->format('Y-m-d'))->toArray();

                $auditDaysCount = 0;
                $auditSundays = 0;
                $auditHolidays = 0;

                for ($d = 1; $d <= $totalDays; $d++) {
                    $currDate = $start->copy()->day($d);
                    $currDateStr = $currDate->format('Y-m-d');
                    
                    // 1. Check Leave FIRST (Aggressive Match)
                    if (in_array($currDateStr, $leaveRangeStrs)) { $auditDaysCount++; continue; }

                    // 2. Check Present SECOND
                    if (in_array($currDateStr, $presentDates)) { $auditDaysCount++; continue; }

                    // 3. Check Sunday THIRD
                    if ($currDate->isSunday()) { $auditDaysCount++; $auditSundays++; continue; }

                    // 4. Check Holiday FOURTH
                    if (in_array($currDateStr, $assignedHolidayDates)) { $auditDaysCount++; $auditHolidays++; continue; }
                }

                if ($auditDaysCount == $totalDays) {
                    $isComplete = true;
                    $totalAccountedDays = (float)$totalDays;
                    $sundaysCount = $auditSundays;
                    $holidaysCount = $auditHolidays;
                    $totalPresentDays = $attendancePresentDays + $auditSundays + $auditHolidays;
                }
            }
            // --------------------------------------------------------

            // Calculate OTHER ALLOWANCE = total - (basic + credits_total)
            // Using attendance-adjusted values: total and basic (not original)
            // Credits total is already in original form, but we use it directly without adjustment
            $otherAllowance = round($total - ($basic + $creditsTotal), 2);
            // OTHER ALLOWANCE is already attendance-adjusted (since total and basic are adjusted)
            $adjustedOtherAllowance = $otherAllowance;

            // Gross = Adjusted Basic + Sum of all Credit amounts + OTHER ALLOWANCE (all adjusted by attendance ratio)
            // Note: OT Amount is NOT included in Gross (as per user requirement)
            $gross = round($basic + $creditsTotal + $adjustedOtherAllowance);
            // Net = Gross - Sum of all Debit amounts + OT Amount - Attendance Deduction (round to nearest whole number)
            // Note: Leave Deduction is NOT subtracted from net because all calculations are already based on present days
            // Attendance Deduction IS subtracted from net (based on actual working hours shortfall)
            $net = round($gross - $debitsTotal + $otAmount - $attendanceDeductionAmount);

            $draftItems[] = [
                'employee_id' => $employee->id,
                'employee' => $employee,
                'present_days' => $attendancePresentDays, // Present days excluding Sundays (for display)
                'present_days_including_sundays' => $presentDays, // Original count including Sundays (for reference)
                'total_present_days' => $totalPresentDays, // Actual (excluding Sundays) + Sundays + Holidays
                'total_days' => $totalDays,
                'leave_days' => $leaveDays,
                'payable_leave_days' => $payableLeaveDays,
                'non_payable_leave_days' => $nonPayableLeaveDays,
                'leave_details' => $leaveDetails,
                'emergency_leave_days' => $emergencyLeaveDays,
                'holiday_days' => $holidayDays,
                'sundays_count' => $sundaysCount,
                'holidays_count' => $holidaysCount,
                'ot_hours' => $otHours,
                'ot_amount' => $otAmount,
                'original_basic' => $originalBasic,
                'original_total' => $originalTotal,
                'basic' => $basic,
                'total' => $total,
                'credits_total' => $creditsTotal,
                'debits_total' => $debitsTotal,
                'gross' => $gross,
                'net' => $net,
                'ratio' => $ratio,
                'debug_daily_rate' => $dailyRate,
                'components' => $components['breakdown'],
                'is_complete' => $isComplete,
                'total_accounted_days' => $totalAccountedDays,
                'attendance_deduction_amount' => $attendanceDeductionAmount,
                'attendance_deduction_hours' => $attendanceDeductionHours,
                'attendance_present_days' => $attendancePresentDays,
                'expected_days' => $expectedDays, // Use expected_days from calculateAttendanceDeduction (already uses total leave days)
                'expected_hours' => $expectedHours,
                // Debug: Log expected days calculation
                'debug_expected_days_calc' => [
                    'attendance_present_days' => $attendancePresentDays,
                    'total_leave_days' => $leaveDays,
                    'payable_leave_days' => $payableLeaveDays,
                    'sundays_count' => ($attendanceDeduction['sundays_count'] ?? 0),
                    'holidays_count' => ($attendanceDeduction['holidays_count'] ?? 0),
                    'calculated_total' => ($attendancePresentDays + $leaveDays + ($attendanceDeduction['sundays_count'] ?? 0) + ($attendanceDeduction['holidays_count'] ?? 0)),
                    'total_days_in_month' => $start->daysInMonth,
                    'final_expected_days' => $attendanceDeduction['expected_days'] ?? min(
                        $attendancePresentDays + $leaveDays + ($attendanceDeduction['sundays_count'] ?? 0) + ($attendanceDeduction['holidays_count'] ?? 0),
                        $start->daysInMonth
                    ),
                ],
                'actual_hours' => $actualHours,
                'actual_net_hours' => $actualNetHours,
                'shortfall_hours' => $shortfallHours,
                'working_hours' => $workingHours,
                'sundays_count' => $sundaysCount,
            ];
        }

        return [
            'items' => $draftItems,
            'total_employees' => count($draftItems),
        ];
    }

    private function generateItemsForRunWithEdits(SalaryRun $salaryRun, array $edits, string $action = 'save_draft'): void
    {
        $start = $salaryRun->run_month->copy()->startOfMonth();
        $end = $salaryRun->run_month->copy()->endOfMonth();

        $employees = Employee::approved()->active()->with('department')->get();
        $salaryTypes = SalaryType::where('is_selected', true)->get();
        $overrides = SalaryTypeEmployee::whereIn('salary_type_id', $salaryTypes->pluck('id'))
            ->where(function ($query) use ($start) {
                $query->whereNull('effective_month')
                      ->orWhereDate('effective_month', $start->format('Y-m-d'));
            })
            ->with('project')
            ->orderByRaw('CASE WHEN effective_month IS NULL THEN 1 ELSE 0 END')
            ->get()
            ->groupBy('salary_type_id');

        $attendanceSummaries = EmployeeAttendanceSummary::whereIn('employee_id', $employees->pluck('id'))
            ->whereBetween('month', [$start, $start])
            ->get()
            ->keyBy('employee_id');

        $editsByEmployee = collect($edits)->keyBy('employee_id');
        $itemsInserted = 0;

        // Get list of employee IDs that have already been run (excluding draft) for this month
        // Use formatted date string to match the stored format
        $runMonthFormatted = $start->copy()->startOfMonth()->format('Y-m-d');
        $alreadyRunEmployeeIds = SalaryRunItem::whereHas('run', function($query) use ($runMonthFormatted) {
                $query->where('run_month', $runMonthFormatted)
                      ->where('status', '!=', 'draft');
            })
            ->pluck('employee_id')
            ->unique()
            ->toArray();

        foreach ($employees as $employee) {
            $salaryRecord = $employee->getSalaryForDate($start);
            if (!$salaryRecord) {
                continue;
            }

            // Skip employees whose salary has already been processed (for generate action)
            if ($action === 'generate' && in_array($employee->id, $alreadyRunEmployeeIds)) {
                continue;
            }

            $edit = $editsByEmployee->get($employee->id);
            if ($edit && ($edit['is_skipped'] ?? false)) {
                continue;
            }

            // Get present days from daily attendance table (approved, non-leave records)
            // Count all records in the date range first
            $totalDailyAttendances = EmployeeDailyAttendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$start, $end])
                ->count();
            
            // Count only approved, non-leave records with start_time and end_time
            $dailyAttendances = EmployeeDailyAttendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$start, $end])
                ->where('status', 'approved')
                ->where(function($query) {
                    $query->where('is_leave', false)
                          ->orWhereNull('is_leave');
                })
                ->whereNotNull('start_time')
                ->whereNotNull('end_time')
                ->count();
            
            // ALWAYS use daily attendance count if records exist in the table (even if 0)
            // Only fallback to EmployeeAttendanceSummary if NO records exist in daily attendance table
            $attendance = $attendanceSummaries->get($employee->id);
            $originalBasic = (float) $salaryRecord->amount;
            $originalTotal = (float) ($salaryRecord->total_amount ?? $salaryRecord->amount);
            
            // Calculate leave deduction for non-payable leave days FIRST (needed for ratio calculation)
            // First, get leave data
            $leaves = LeaveApplication::where('status', 'approved')
                ->where('employee_id', $employee->id)
                ->where(function($query) use ($start, $end) {
                    $query->whereBetween('start_date', [$start, $end])
                          ->orWhereBetween('end_date', [$start, $end])
                          ->orWhere(function($q) use ($start, $end) {
                              $q->where('start_date', '<=', $start)
                                ->where('end_date', '>=', $end);
                          });
                })
                ->with('leaveTypes')
                ->get();
            
            // Calculate total leave days (for completeness check and storage)
            // Handle overlaps, extensions, and early returns properly
            // Get emergency leaves for this employee
            $employeeEmergencyLeaves = EmployeeEmergencyLeave::where('status', 'approved')
                ->where('employee_id', $employee->id)
                ->whereBetween('leave_date', [$start, $end])
                ->get();
            
            $leaveCalculation = $this->calculateUniqueLeaveDays($leaves, $employeeEmergencyLeaves, $start, $end);
            $leaveDays = $leaveCalculation['leaveDays'];
            $payableLeaveDays = $leaveCalculation['payableLeaveDays'];
            $nonPayableLeaveDays = $leaveCalculation['nonPayableLeaveDays'];
            
            // Calculate emergency leave days (for completeness check)
            $emergencyLeaves = EmployeeEmergencyLeave::where('status', 'approved')
                ->where('employee_id', $employee->id)
                ->whereBetween('leave_date', [$start, $end])
                ->get();
            $emergencyLeaveDays = $emergencyLeaves->count();
            
            if ($edit) {
                // Use edited present_days if provided, otherwise get from daily attendance table
                if (isset($edit['present_days'])) {
                    $presentDays = (float) $edit['present_days'];
                } else {
                    // ALWAYS use daily attendance count if records exist in the table (even if 0)
                    if ($totalDailyAttendances > 0) {
                        $presentDays = $dailyAttendances;
                    } else {
                        // No records in daily attendance table, fallback to summary
                        $presentDays = $attendance ? (float) $attendance->present_days : 0;
                    }
                }
                // Use actual calendar days of the month (28, 29, 30, or 31) instead of stored total_days
                $totalDays = $start->daysInMonth;
                
                // Calculate Sundays count for the month (to include in basic/total calculation)
                $tempAttendanceDeduction = $this->calculateAttendanceDeduction($employee, $start, $end, $originalTotal, 0, $payableLeaveDays);
                $sundaysCount = $tempAttendanceDeduction['sundays_count'] ?? 0;
                $sundaysPresentCount = $tempAttendanceDeduction['sundays_present_count'] ?? 0;
                // Use present_days from calculateAttendanceDeduction (which excludes Sundays) instead of edited present_days
                $presentDaysExcludingSundays = $tempAttendanceDeduction['present_days'] ?? 0;
                
                // If sundaysCount is 0, manually calculate it (fallback)
                if ($sundaysCount == 0) {
                    $sundaysInMonth = $this->getSundaysInMonth($start, $end);
                    $sundaysCount = $sundaysInMonth->count();
                    if ($sundaysPresentCount == 0) {
                        $sundayAttendancesCheck = EmployeeDailyAttendance::where('employee_id', $employee->id)
                            ->whereBetween('date', [$start, $end])
                            ->where('status', 'approved')
                            ->where(function($query) {
                                $query->where('is_leave', false)->orWhereNull('is_leave');
                            })
                            ->whereNotNull('start_time')
                            ->whereNotNull('end_time')
                            ->get()
                            ->filter(function($attendance) {
                                $date = $attendance->date;
                                if ($date instanceof \Carbon\Carbon) {
                                    return $date->dayOfWeek === Carbon::SUNDAY;
                                } elseif (is_string($date)) {
                                    try {
                                        return Carbon::parse($date)->dayOfWeek === Carbon::SUNDAY;
                                    } catch (\Exception $e) {
                                        return false;
                                    }
                                }
                                return false;
                            });
                        $sundaysPresentCount = $sundayAttendancesCheck->count();
                    }
                }
                
                // Calculate basic and total with Sunday OT rate adjustment
                $dailyRate = $totalDays > 0 ? $originalTotal / $totalDays : 0;
                
                // Get OT settings to calculate Sunday OT multiplier
                $otSettings = OtSetting::getSettings();
                $otRate = $otSettings->auto_calculate_rate;
                
                // Get working hours for OT multiplier calculation
                $activeShift = $employee->getActiveShiftForDate($start);
                $workingHours = $activeShift ? (float) $activeShift->total_working_hours : 8;
                $hourlyRate = $workingHours > 0 ? $dailyRate / $workingHours : 0;
                
                // Calculate OT multiplier: if OT rate is set, use it; otherwise use 1.5x hourly rate
                if ($otRate && $otRate > 0 && $hourlyRate > 0) {
                    $calculatedMultiplier = $otRate / $hourlyRate;
                    // If calculated multiplier is less than 0.5, assume OT rate is stored as multiplier directly
                    if ($calculatedMultiplier < 0.5) {
                        $otMultiplier = $otRate;
                    } else {
                        $otMultiplier = $calculatedMultiplier;
                    }
                } else {
                    $otMultiplier = 1.5;
                }
                
                // Ensure multiplier is at least 1.0 (OT should be >= normal rate)
                if ($otMultiplier < 1.0) {
                    $otMultiplier = 1.5; // Fallback to default 1.5x
                }
                
                // Get holidays count from temp attendance deduction
                $holidaysCountEdit = $tempAttendanceDeduction['holidays_count'] ?? 0;
                $holidaysPresentCountEdit = $tempAttendanceDeduction['holidays_present_count'] ?? 0;
                $baseDays = $presentDaysExcludingSundays + $payableLeaveDays + $sundaysCount + $holidaysCountEdit;
                $baseDays = min($baseDays, $totalDays); // Cap at calendar days to prevent exceeding original
                $baseAmount = $baseDays * $dailyRate;
                
                // Check if OT is applicable for this employee before calculating Sunday and Holiday OT adjustment
                $salaryForDateEdit = $employee->getSalaryForDate($start);
                $isOtApplicableEdit = false;
                if ($salaryForDateEdit) {
                    $isOtApplicableEdit = (bool) $salaryForDateEdit->ot_applicable;
                }
                
                // Add extra amount for each Sunday where employee is present (OT rate adjustment)
                // Only apply if OT is applicable for this employee
                $sundayOTAdjustment = 0;
                if ($isOtApplicableEdit) {
                    $sundayOTAdjustment = $sundaysPresentCount * $dailyRate * ($otMultiplier - 1);
                }
                
                // Add extra amount for each holiday where employee is present (OT rate adjustment)
                // Only apply if OT is applicable for this employee
                $holidayOTAdjustment = 0;
                if ($isOtApplicableEdit) {
                    $holidayOTAdjustment = $holidaysPresentCountEdit * $dailyRate * ($otMultiplier - 1);
                }
                
                // IMPORTANT: Total amount should NOT include OT adjustments (Sunday/Holiday OT)
                // OT adjustments will be added to OT amount, which is then added to net salary only
                $total = $edit['total_amount'] ?? round($baseAmount, 2);
                
                // Calculate basic proportionally - ensure consistency with preview calculation
                // Use the same formula as preview: basic = originalBasic * ratio
                $ratio = $originalTotal > 0 ? $total / $originalTotal : 1;
                $basic = $edit['basic_amount'] ?? round($originalBasic * $ratio, 2);


                // Calculate ratio for use in other calculations (components, credits, etc.)

            // Calculate basic proportionally - ensure consistency for ESIC calculation
            $basicRatio = $originalTotal > 0 ? $originalBasic / $originalTotal : 0;
            $calculatedBasic = round($total * $basicRatio, 2);

            // Still calculate OT data for entries tracking, but use edited values if provided
            $otData = $this->calculateOvertimeForEmployee($employee, $start, $end, $total);
            $otHours = $edit['ot_hours'] ?? $otData['hours'];
            // If OT amount is edited, use it directly (it already includes Sunday/Holiday OT from preview)
            // Otherwise, use base OT amount (Sunday/Holiday OT will be added later)
            $otAmount = isset($edit['ot_amount']) ? (float) $edit['ot_amount'] : $otData['amount'];
            } else {
                // ALWAYS use daily attendance count if records exist in the table (even if 0)
                // Only fallback to EmployeeAttendanceSummary if NO records exist in daily attendance table
                if ($totalDailyAttendances > 0) {
                    $presentDays = $dailyAttendances;
                } else {
                    // No records in daily attendance table, fallback to summary
                    $presentDays = $attendance && $attendance->present_days !== null ? (float) $attendance->present_days : 0;
                }
                // Use actual calendar days of the month (28, 29, 30, or 31) instead of stored total_days
                $totalDays = $start->daysInMonth;
                
                // Calculate Sundays count for the month (to include in basic/total calculation)
                $tempAttendanceDeduction = $this->calculateAttendanceDeduction($employee, $start, $end, $originalTotal, 0, $payableLeaveDays);
                $sundaysCount = $tempAttendanceDeduction['sundays_count'] ?? 0;
                $sundaysPresentCount = $tempAttendanceDeduction['sundays_present_count'] ?? 0;
                // Use present_days from calculateAttendanceDeduction (which excludes Sundays) instead of daily attendance count
                $presentDaysExcludingSundays = $tempAttendanceDeduction['present_days'] ?? 0;
                
                // If sundaysCount is 0, manually calculate it (fallback)
                if ($sundaysCount == 0) {
                    $sundaysInMonth = $this->getSundaysInMonth($start, $end);
                    $sundaysCount = $sundaysInMonth->count();
                    if ($sundaysPresentCount == 0) {
                        $sundayAttendancesCheck = EmployeeDailyAttendance::where('employee_id', $employee->id)
                            ->whereBetween('date', [$start, $end])
                            ->where('status', 'approved')
                            ->where(function($query) {
                                $query->where('is_leave', false)->orWhereNull('is_leave');
                            })
                            ->whereNotNull('start_time')
                            ->whereNotNull('end_time')
                            ->get()
                            ->filter(function($attendance) {
                                $date = $attendance->date;
                                if ($date instanceof \Carbon\Carbon) {
                                    return $date->dayOfWeek === Carbon::SUNDAY;
                                } elseif (is_string($date)) {
                                    try {
                                        return Carbon::parse($date)->dayOfWeek === Carbon::SUNDAY;
                                    } catch (\Exception $e) {
                                        return false;
                                    }
                                }
                                return false;
                            });
                        $sundaysPresentCount = $sundayAttendancesCheck->count();
                    }
                }
                
                // Calculate basic and total with Sunday OT rate adjustment
                $dailyRate = $totalDays > 0 ? $originalTotal / $totalDays : 0;
                
                // Get OT settings to calculate Sunday OT multiplier
                $otSettings = OtSetting::getSettings();
                $otRate = $otSettings->auto_calculate_rate;
                
                // Get working hours for OT multiplier calculation
                $activeShift = $employee->getActiveShiftForDate($start);
                $workingHours = $activeShift ? (float) $activeShift->total_working_hours : 8;
                $hourlyRate = $workingHours > 0 ? $dailyRate / $workingHours : 0;
                
                // Calculate OT multiplier: if OT rate is set, use it; otherwise use 1.5x hourly rate
                if ($otRate && $otRate > 0 && $hourlyRate > 0) {
                    $calculatedMultiplier = $otRate / $hourlyRate;
                    // If calculated multiplier is less than 0.5, assume OT rate is stored as multiplier directly
                    if ($calculatedMultiplier < 0.5) {
                        $otMultiplier = $otRate;
                    } else {
                        $otMultiplier = $calculatedMultiplier;
                    }
                } else {
                    $otMultiplier = 1.5;
                }
                
                // Ensure multiplier is at least 1.0 (OT should be >= normal rate)
                if ($otMultiplier < 1.0) {
                    $otMultiplier = 1.5; // Fallback to default 1.5x
                }
                
                // Get holidays count from temp attendance deduction
                $holidaysCountGen = $tempAttendanceDeduction['holidays_count'] ?? 0;
                $holidaysPresentCountGen = $tempAttendanceDeduction['holidays_present_count'] ?? 0;
                $baseDays = $presentDaysExcludingSundays + $payableLeaveDays + $sundaysCount + $holidaysCountGen;
                $baseDays = min($baseDays, $totalDays); // Cap at calendar days to prevent exceeding original
                $baseAmount = $baseDays * $dailyRate;
                
                // Check if OT is applicable for this employee before calculating Sunday and Holiday OT adjustment
                $salaryForDateGen = $employee->getSalaryForDate($start);
                $isOtApplicableGen = false;
                if ($salaryForDateGen) {
                    $isOtApplicableGen = (bool) $salaryForDateGen->ot_applicable;
                }
                
                // Add extra amount for each Sunday where employee is present (OT rate adjustment)
                // Only apply if OT is applicable for this employee
                $sundayOTAdjustment = 0;
                if ($isOtApplicableGen) {
                    $sundayOTAdjustment = $sundaysPresentCount * $dailyRate * ($otMultiplier - 1);
                }
                
                // Add extra amount for each holiday where employee is present (OT rate adjustment)
                // Only apply if OT is applicable for this employee
                // NOTE: These OT adjustments are NOT added to total_amount, only to OT amount (which goes to net salary)
                $holidayOTAdjustment = 0;
                if ($isOtApplicableGen) {
                    $holidayOTAdjustment = $holidaysPresentCountGen * $dailyRate * ($otMultiplier - 1);
                }
                
                // IMPORTANT: Total amount should NOT include OT adjustments (Sunday/Holiday OT)
                // OT adjustments will be added to OT amount, which is then added to net salary only
                $total = round($baseAmount, 2);
                
                // Calculate basic proportionally - ensure consistency with preview calculation
                // Use the same formula as preview: basic = originalBasic * ratio
                $ratio = $originalTotal > 0 ? $total / $originalTotal : 1;
                $basic = round($originalBasic * $ratio, 2);


                $otData = $this->calculateOvertimeForEmployee($employee, $start, $end, $total);
                $otHours = $otData['hours'];
                $otAmount = $otData['amount'];
            }
            
            // Fetch ONLY holidays assigned to this specific employee (Crucial for reconciliation)
            $currHolidayCalendars = \App\Models\HolidayCalendar::whereBetween('holiday_date', [$start, $end])->get();
            $currEmpHolidayIds = \App\Models\EmployeeHoliday::where('employee_id', $employee->id)
                ->whereIn('holiday_calendar_id', $currHolidayCalendars->pluck('id'))
                ->pluck('holiday_calendar_id')->toArray();
            $assignedHolidayDatesArr = $currHolidayCalendars->whereIn('id', $currEmpHolidayIds)
                ->map(fn($h) => \Carbon\Carbon::parse($h->holiday_date)->format('Y-m-d'))->toArray();

            // --- FINAL BULLETPROOF AUDIT FOR GENERATION ---
            $auditDaysCount = 0;
            $auditSundays = 0;
            $auditHolidays = 0;
            $actualTotalDays = $start->daysInMonth;

            $checkLeaveDates = [];
            $allApprovedLeaves = \App\Models\LeaveApplication::where('employee_id', $employee->id)->where('status', 'approved')->get();
            foreach ($allApprovedLeaves as $la) {
                $laS = \Carbon\Carbon::parse($la->start_date);
                $laE = \Carbon\Carbon::parse($la->end_date);
                $diff = $laS->diffInDays($laE);
                for ($i = 0; $i <= $diff; $i++) { $checkLeaveDates[] = $laS->copy()->addDays($i)->format('Y-m-d'); }
            }
            $checkLeaveDates = array_unique($checkLeaveDates);

            $checkPresentDates = \App\Models\EmployeeDailyAttendance::where('employee_id', $employee->id)
                ->whereBetween('date', [$start, $end])->where('status', 'approved')
                ->where(function($q) { $q->where('is_leave', false)->orWhereNull('is_leave'); })
                ->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('Y-m-d'))->toArray();

            for ($d = 1; $d <= $actualTotalDays; $d++) {
                $currDate = $start->copy()->day($d);
                $currDateStr = $currDate->format('Y-m-d');
                if (in_array($currDateStr, $checkLeaveDates)) { $auditDaysCount++; continue; }
                if (in_array($currDateStr, $checkPresentDates)) { $auditDaysCount++; continue; }
                if ($currDate->isSunday()) { $auditDaysCount++; $auditSundays++; continue; }
                if (in_array($currDateStr, $assignedHolidayDatesArr)) { $auditDaysCount++; $auditHolidays++; continue; }
            }

            if ($action === 'generate') {
                $isComplete = $auditDaysCount == $actualTotalDays;
                if ($employee->employee_id == 'DEE030126116') {
                    \Log::info("Sagar Audit Gen: Count=$auditDaysCount, IsComplete=" . ($isComplete ? 'YES' : 'NO'));
                }
                if (!$isComplete) { continue; }
            }
            // Use audited counts for actual generation data
            $sundaysCount = $auditSundays;
            $holidaysCountFinalRecord = $auditHolidays;
            
            // Use actual calendar days of the month (28, 29, 30, or 31) instead of stored total_days
            // This ensures consistency with preview page
            $totalDays = $start->daysInMonth;

            // Calculate Sundays count for the month (to include in basic/total calculation)
            // We need to recalculate with Sundays included and OT rate adjustment
            $tempAttendanceDeduction = $this->calculateAttendanceDeduction($employee, $start, $end, $originalTotal, 0, $payableLeaveDays);
            $sundaysCount = $tempAttendanceDeduction['sundays_count'] ?? 0;
            $sundaysPresentCount = $tempAttendanceDeduction['sundays_present_count'] ?? 0;
            $holidaysCountShow = $tempAttendanceDeduction['holidays_count'] ?? 0;
            // Use present_days from calculateAttendanceDeduction (which excludes Sundays) instead of presentDays variable
            $presentDaysExcludingSundays = $tempAttendanceDeduction['present_days'] ?? 0;
            
            // If sundaysCount is 0, manually calculate it (fallback)
            if ($sundaysCount == 0) {
                $sundaysInMonth = $this->getSundaysInMonth($start, $end);
                $sundaysCount = $sundaysInMonth->count();
                if ($sundaysPresentCount == 0) {
                    $sundayAttendancesCheck = EmployeeDailyAttendance::where('employee_id', $employee->id)
                        ->whereBetween('date', [$start, $end])
                        ->where('status', 'approved')
                        ->where(function($query) {
                            $query->where('is_leave', false)->orWhereNull('is_leave');
                        })
                        ->whereNotNull('start_time')
                        ->whereNotNull('end_time')
                        ->get()
                        ->filter(function($attendance) {
                            $date = $attendance->date;
                            if ($date instanceof \Carbon\Carbon) {
                                return $date->dayOfWeek === Carbon::SUNDAY;
                            } elseif (is_string($date)) {
                                try {
                                    return Carbon::parse($date)->dayOfWeek === Carbon::SUNDAY;
                                } catch (\Exception $e) {
                                    return false;
                                }
                            }
                            return false;
                        });
                    $sundaysPresentCount = $sundayAttendancesCheck->count();
                }
            }
            
            // Calculate basic and total with Sunday OT rate adjustment
            $dailyRate = $totalDays > 0 ? $originalTotal / $totalDays : 0;
            
            // Get OT settings to calculate Sunday OT multiplier
            $otSettings = OtSetting::getSettings();
            $otRate = $otSettings->auto_calculate_rate;
            
            // Get working hours for OT multiplier calculation
            $activeShift = $employee->getActiveShiftForDate($start);
            $workingHours = $activeShift ? (float) $activeShift->total_working_hours : 8;
            $hourlyRate = $workingHours > 0 ? $dailyRate / $workingHours : 0;
            
            // Calculate OT multiplier: if OT rate is set, use it; otherwise use 1.5x hourly rate
            if ($otRate && $otRate > 0 && $hourlyRate > 0) {
                $calculatedMultiplier = $otRate / $hourlyRate;
                // If calculated multiplier is less than 0.5, assume OT rate is stored as multiplier directly
                if ($calculatedMultiplier < 0.5) {
                    $otMultiplier = $otRate;
                } else {
                    $otMultiplier = $calculatedMultiplier;
                }
            } else {
                $otMultiplier = 1.5;
            }
            
            // Ensure multiplier is at least 1.0 (OT should be >= normal rate)
            if ($otMultiplier < 1.0) {
                $otMultiplier = 1.5; // Fallback to default 1.5x
            }

            // Get holidays count from temp attendance deduction
            $holidaysCountShow = $tempAttendanceDeduction['holidays_count'] ?? 0;
            $holidaysPresentCountShow = $tempAttendanceDeduction['holidays_present_count'] ?? 0;
            $baseDays = $presentDaysExcludingSundays + $payableLeaveDays + $sundaysCount + $holidaysCountShow;
            $baseDays = min($baseDays, $totalDays); // Cap at calendar days to prevent exceeding original
            $baseAmount = $baseDays * $dailyRate;
            
            // Check if OT is applicable for this employee before calculating Sunday and Holiday OT adjustment
            $salaryForDateShow = $employee->getSalaryForDate($start);
            $isOtApplicableShow = false;
            if ($salaryForDateShow) {
                $isOtApplicableShow = (bool) $salaryForDateShow->ot_applicable;
            }
            
            // Add extra amount for each Sunday where employee is present (OT rate adjustment)
            // Only apply if OT is applicable for this employee
            $sundayOTAdjustment = 0;
            if ($isOtApplicableShow) {
                $sundayOTAdjustment = $sundaysPresentCount * $dailyRate * ($otMultiplier - 1);
            }
            
            // Add extra amount for each holiday where employee is present (OT rate adjustment)
            // Only apply if OT is applicable for this employee
            // NOTE: These OT adjustments are NOT added to total_amount, only to OT amount (which goes to net salary)
            $holidayOTAdjustment = 0;
            if ($isOtApplicableShow) {
                $holidayOTAdjustment = $holidaysPresentCountShow * $dailyRate * ($otMultiplier - 1);
            }
            
            // IMPORTANT: Total amount should NOT include OT adjustments (Sunday/Holiday OT)
            // OT adjustments will be added to OT amount, which is then added to net salary only
            $total = round($baseAmount, 2);
            
            // Calculate ratio for use in other calculations (components, credits, etc.)
            $ratio = $originalTotal > 0 ? $total / $originalTotal : 1;
            
            // Calculate basic using the same method as calculateDraftData: basic = originalBasic * ratio
            $basic = round($originalBasic * $ratio, 2);
            
            // Debug: Log basic calculation
            \Log::info('Basic Calculation Debug', [
                'employee_id' => $employee->id,
                'employee_name' => $employee->name,
                'originalBasic' => $originalBasic,
                'originalTotal' => $originalTotal,
                'total' => $total,
                'ratio' => $ratio,
                'calculated_basic' => $basic,
                'formula' => "$originalBasic * $ratio = $basic",
            ]);

            // Calculate attendance-based deduction (based on actual working hours vs expected)
            // Pass total leave days (payable + non-payable) for expected days calculation
            // Use the Sundays count we already calculated above (to avoid recalculating)
            $attendanceDeduction = $this->calculateAttendanceDeduction($employee, $start, $end, $originalTotal, $otHours, $payableLeaveDays, $leaveDays);
            // Override sundays_count with the one we calculated earlier (to ensure consistency)
            $attendanceDeduction['sundays_count'] = $sundaysCount;
            
            $attendanceDeductionAmount = $attendanceDeduction['deduction_amount'];
            $attendanceDeductionHours = $attendanceDeduction['deduction_hours'];
            $attendancePresentDays = $attendanceDeduction['present_days'];
            $expectedHours = $attendanceDeduction['expected_hours'];
            $actualHours = $attendanceDeduction['actual_hours'];
            $actualNetHours = $attendanceDeduction['actual_net_hours'];
            $shortfallHours = $attendanceDeduction['shortfall_hours'];
            $sundayOTAmount = $attendanceDeduction['sunday_ot_amount'] ?? 0;
            $holidayOTAmount = $attendanceDeduction['holiday_ot_amount'] ?? 0;
            $holidaysCountFinal = $attendanceDeduction['holidays_count'] ?? 0;
            
            // Calculate total present days (for display and completeness check)
            // Total Present Days = present_days (excluding Sundays/Holidays) + sundays_count + holidays_count
            $sundaysCountForTotal = $attendanceDeduction['sundays_count'] ?? 0;
            $holidaysCountForTotal = $attendanceDeduction['holidays_count'] ?? 0;
            $totalPresentDays = $attendancePresentDays + $sundaysCountForTotal + $holidaysCountForTotal;
            
            // Add Sunday and Holiday extra amount to OT amount column
            // Sunday extra amount = (OT multiplier - 1) × daily rate × number of Sundays present
            // Holiday extra amount = (OT multiplier - 1) × daily rate × number of holidays present
            // These are the extra amounts that should be shown in OT amount column
            // Only add if OT amount was NOT edited (edited values already include Sunday/Holiday OT from preview)
            if (!isset($edit) || !isset($edit['ot_amount'])) {
                $otAmount += $sundayOTAmount;
                $otAmount += $holidayOTAmount;
            }
            
            // Get working hours from shift for display
            $activeShift = $employee->getActiveShiftForDate($start);
            $workingHours = $activeShift ? (float) $activeShift->total_working_hours : 8; // Default 8 if no shift

            // Get salary type components (credits and debits) - no hardcoded calculations
            // Credits calculate with original basic, debits calculate with new basic (attendance-adjusted)
            // Credits are adjusted by attendance ratio (present days / total days)
            $components = $this->buildComponentsForEmployee($employee, $salaryTypes, $overrides, $start, $basic, $originalBasic, $ratio);

            // Calculate gross for ESIC recalculation (matching preview JavaScript)
            $creditsTotal = $components['credits'];
            $otherAllowance = round($total - ($basic + $creditsTotal), 2);
            $gross = round($basic + $creditsTotal + $otherAllowance, 2);


            // Filter out ESIC for employees with original_total > 21000
            $filteredBreakdown = [];
            foreach ($components['breakdown'] as $comp) {
                $typeNameLower = strtolower($comp['name'] ?? '');
                $isESIC = (strpos($typeNameLower, 'esic') !== false) &&
                         (strpos($typeNameLower, 'employee contribution') !== false ||
                          strpos($typeNameLower, 'emp contribution') !== false ||
                          strpos($typeNameLower, 'contribution') !== false);

                // Skip ESIC if original total salary > 21000
                if ($isESIC && $originalTotal > 21000) {
                    continue; // Don't include ESIC in calculations
                }

                $filteredBreakdown[] = $comp;
            }
            
            // Recalculate credits and debits from filtered breakdown
            $creditsTotal = 0;
            $debitsTotal = 0;
            foreach ($filteredBreakdown as $comp) {
                if ($comp['entry_type'] === 'credit') {
                    $creditsTotal += $comp['amount'];
                } else {
                    $debitsTotal += $comp['amount'];
                }
            }
            $creditsTotal = round($creditsTotal, 2);
            $debitsTotal = round($debitsTotal, 2);
            
            // Update components breakdown to use filtered version
            $components['breakdown'] = $filteredBreakdown;
            $components['credits'] = $creditsTotal;
            $components['debits'] = $debitsTotal;

            // Calculate leave deduction amount for non-payable leave days
            // This should be calculated AFTER total is calculated, using the same totalDays value
            // This ensures it matches the preview page calculation
            $leaveDeductionAmount = 0;
            if ($nonPayableLeaveDays > 0 && $totalDays > 0) {
                // Daily rate = total salary / total days in month
                $dailyRateForLeaveDeduction = $originalTotal / $totalDays;
                $leaveDeductionAmount = round($nonPayableLeaveDays * $dailyRateForLeaveDeduction, 2);
            }

            // Calculate OTHER ALLOWANCE = total - (basic + credits_total)
            // Using attendance-adjusted values: total and basic (not original)
            // Credits total is already in original form, but we use it directly without adjustment
            $otherAllowance = round($total - ($basic + $creditsTotal), 2);
            // OTHER ALLOWANCE is already attendance-adjusted (since total and basic are adjusted)
            $adjustedOtherAllowance = $otherAllowance;

            // Gross = Adjusted Basic + Sum of all Credit amounts + OTHER ALLOWANCE (all adjusted by attendance ratio)
            // Note: OT Amount is NOT included in Gross (as per user requirement)
            $gross = round($basic + $creditsTotal + $adjustedOtherAllowance);

            // Recalculate ESIC based on Gross (matching preview JavaScript logic)
            // ESIC should be calculated on gross salary, not basic salary
            foreach ($components['breakdown'] as &$comp) {
                $typeNameLower = strtolower($comp['name'] ?? '');
                $isESIC = (strpos($typeNameLower, 'esic') !== false) &&
                         (strpos($typeNameLower, 'employee contribution') !== false ||
                          strpos($typeNameLower, 'emp contribution') !== false ||
                          strpos($typeNameLower, 'contribution') !== false);

                if ($isESIC && $originalTotal <= 21000 && $gross > 0) {
                    // Recalculate ESIC using gross (matching preview logic)
                    $percentage = $comp['percentage'] ?? 0.75; // Default to 0.75% if not set
                    if ($percentage > 0 && $percentage <= 1) {
                        // Percentage is stored as decimal (0.75 means 0.75%)
                        $comp['amount'] = round($gross * ($percentage / 100), 2);
                    } else {
                        // If percentage > 1 or not set properly, use 0.75%
                        $comp['amount'] = round($gross * (0.75 / 100), 2);
                    }

                    \Log::info('ESIC Recalculation for Save', [
                        'employee_id' => $employee->id,
                        'gross' => $gross,
                        'percentage' => $percentage,
                        'recalculated_esic' => $comp['amount']
                    ]);
                }

                // Recalculate EPF based on adjusted basic (matching preview JavaScript logic)
                // EPF should be calculated as 12% of adjusted basic salary
                $isEPF = (strpos($typeNameLower, 'epf') !== false ||
                         strpos($typeNameLower, 'provident fund') !== false) &&
                        (strpos($typeNameLower, 'employee contribution') !== false ||
                         strpos($typeNameLower, 'emp contribution') !== false ||
                         strpos($typeNameLower, 'contribution') !== false);

                if ($isEPF && $basic > 0) {
                    // Recalculate EPF using adjusted basic (matching preview logic: 12% of adjustedBasic)
                    $comp['amount'] = round($basic * (12 / 100), 2);

                    \Log::info('EPF Recalculation for Save', [
                        'employee_id' => $employee->id,
                        'adjusted_basic' => $basic,
                        'recalculated_epf' => $comp['amount']
                    ]);
                }
            }

            // Net = Gross - Sum of all Debit amounts + OT Amount - Attendance Deduction (round to nearest whole number)
            // Note: Leave Deduction is NOT subtracted from net because all calculations are already based on present days
            // Attendance Deduction IS subtracted from net (based on actual working hours shortfall)
            $net = round($gross - $debitsTotal + $otAmount - $attendanceDeductionAmount);

            // Calculate holidays for the month
            $holidayCalendars = HolidayCalendar::whereBetween('holiday_date', [$start, $end])->get();
            $employeeHolidays = EmployeeHoliday::whereIn('holiday_calendar_id', $holidayCalendars->pluck('id'))
                ->where('employee_id', $employee->id)
                ->get();
            $holidayDays = $employeeHolidays->count();

            // Extract individual component amounts from the components breakdown
            $componentAmounts = $this->extractComponentAmounts($components['breakdown']);

            $item = SalaryRunItem::create([
                'salary_run_id' => $salaryRun->id,
                'employee_id' => $employee->id,
                'present_days' => $attendancePresentDays, // Present days excluding Sundays/Holidays (matches preview)
                'total_days' => $start->daysInMonth, // Actual calendar days
                'leave_days' => $leaveDays,
                'emergency_leave_days' => $emergencyLeaveDays,
                'holiday_days' => $holidaysCountFinalRecord,
                'leave_deduction_amount' => $leaveDeductionAmount,
                'basic_amount' => $basic,
                'hra_amount' => $componentAmounts['hra_amount'],
                'conveyance_amount' => $componentAmounts['conveyance_amount'],
                'medical_amount' => $componentAmounts['medical_amount'],
                'mobile_recharge_amount' => $componentAmounts['mobile_recharge_amount'],
                'fooding_allowance_amount' => $componentAmounts['fooding_allowance_amount'],
                'outstation_allowance_amount' => $componentAmounts['outstation_allowance_amount'],
                'other_allowance_amount' => $adjustedOtherAllowance, // Store actual OTHER ALLOWANCE amount
                'total_amount' => $total,
                'credits_total' => $creditsTotal,
                'debits_total' => $debitsTotal,
                'ot_hours' => $otHours,
                'ot_amount' => $otAmount,
                'pf_amount' => $componentAmounts['pf_amount'],
                'esi_amount' => $componentAmounts['esi_amount'],
                'professional_tax_amount' => $componentAmounts['professional_tax_amount'],
                'gross_amount' => $gross,
                'net_amount' => $net,
                'attendance_deduction_amount' => $attendanceDeductionAmount,
                'attendance_deduction_hours' => $attendanceDeductionHours,
                'expected_hours' => $expectedHours,
                'actual_hours' => $actualHours,
                'shortfall_hours' => $shortfallHours,
                'calculation_meta' => [
                    'original_basic' => $originalBasic ?? (float) $salaryRecord->amount,
                    'original_total' => $originalTotal ?? (float) ($salaryRecord->total_amount ?? $salaryRecord->amount),
                    'attendance_cut_total' => max(($originalTotal ?? (float) ($salaryRecord->total_amount ?? $salaryRecord->amount)) - $total, 0),
                    'components' => $components['breakdown'],
                    'ot_entries' => $otData['entries']->pluck('id')->all(),
                    'attendance' => [
                        'present_days' => $attendancePresentDays, // Present days excluding Sundays/Holidays (matches preview)
                        'total_days' => $start->daysInMonth,
                        'ratio' => $ratio,
                    ],
                    'leave_details' => [
                        'leave_days' => $leaveDays,
                        'payable_leave_days' => $payableLeaveDays,
                        'non_payable_leave_days' => $nonPayableLeaveDays,
                        'emergency_leave_days' => $emergencyLeaveDays,
                        'holiday_days' => $holidayDays,
                    ],
                    'attendance_deduction' => [
                        'deduction_amount' => $attendanceDeductionAmount,
                        'deduction_hours' => $attendanceDeductionHours,
                        'present_days' => $attendancePresentDays,
                        'expected_hours' => $expectedHours,
                        'actual_hours' => $actualHours,
                        'actual_net_hours' => $actualNetHours,
                        'shortfall_hours' => $shortfallHours,
                        'working_hours' => $workingHours,
                        'sundays_count' => $sundaysCountForTotal,
                        'holidays_count' => $holidaysCountForTotal,
                        'total_present_days' => $totalPresentDays,
                    ],
                ],
            ]);

            $this->storeComponentLines($item, $components['breakdown'], 0, 0, 0, $otAmount, $total);
            $itemsInserted++;
        }

        $salaryRun->update([
            'total_employees' => $employees->count(),
            'processed_employees' => $itemsInserted,
            'total_gross' => $salaryRun->items()->sum('gross_amount'),
            'total_net' => $salaryRun->items()->sum('net_amount'),
        ]);
    }

    private function ensureHrAccess(): void
    {
        $user = Auth::user();
        if (!$user || !$user->hasPermission('hr')) {
            abort(403, 'You do not have permission to access HR functions.');
        }
    }

    private function ensureRunUnlocked(SalaryRun $salaryRun): void
    {
        if ($salaryRun->isLocked()) {
            abort(403, 'Locked salary runs cannot be modified.');
        }
    }
}


