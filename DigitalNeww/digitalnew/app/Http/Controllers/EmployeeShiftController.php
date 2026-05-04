<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeShift;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmployeeShiftController extends Controller
{
    public function index(Request $request)
    {
        $this->ensureHrAccess();

        $search = $request->get('search', '');
        $shifts = EmployeeShift::with(['employee', 'createdBy'])
            ->whereNull('effective_to')
            ->when($search, function ($query) use ($search) {
                $query->whereHas('employee', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('employee_id', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('effective_from')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('hr.shifts.index', compact('shifts', 'search'));
    }

    public function create()
    {
        $this->ensureHrAccess();

        $employees = Employee::orderBy('name')->get();
        return view('hr.shifts.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $this->ensureHrAccess();

        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'shift_name' => ['required', 'string', 'max:255'],
            'start_time' => ['required', 'date_format:H:i'],
            'total_working_hours' => ['required', 'numeric', 'min:0.01', 'max:24'],
            'rest_hours' => ['nullable', 'numeric', 'min:0', 'max:24'],
            'buffer_time' => ['nullable', 'numeric', 'min:0', 'max:24'],
            'effective_from' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'total_working_hours.max' => 'Total working hours cannot exceed 24 hours.',
            'rest_hours.max' => 'Rest hours cannot exceed 24 hours.',
            'buffer_time.max' => 'Buffer time cannot exceed 24 hours.',
        ]);

        DB::transaction(function () use ($validated) {
            $effectiveFrom = Carbon::parse($validated['effective_from'])->startOfDay();

            // End any active shift for this employee
            $activeShift = EmployeeShift::where('employee_id', $validated['employee_id'])
                ->whereNull('effective_to')
                ->first();

            if ($activeShift) {
                $endDate = $effectiveFrom->copy()->subDay();
                $activeShift->update([
                    'effective_to' => $endDate->isBefore($activeShift->effective_from) 
                        ? $activeShift->effective_from 
                        : $endDate,
                ]);
            }

            EmployeeShift::create([
                'employee_id' => $validated['employee_id'],
                'shift_name' => $validated['shift_name'],
                'start_time' => $validated['start_time'],
                'total_working_hours' => $validated['total_working_hours'],
                'rest_hours' => $validated['rest_hours'] ?? 0,
                'buffer_time' => $validated['buffer_time'] ?? 0,
                'effective_from' => $effectiveFrom,
                'created_by' => Auth::id(),
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('hr.shifts.index')
            ->with('success', 'Shift assigned successfully.');
    }

    public function edit(EmployeeShift $shift)
    {
        $this->ensureHrAccess();

        $employees = Employee::orderBy('name')->get();
        return view('hr.shifts.edit', compact('shift', 'employees'));
    }

    public function update(Request $request, EmployeeShift $shift)
    {
        $this->ensureHrAccess();

        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'shift_name' => ['required', 'string', 'max:255'],
            'start_time' => ['required', 'date_format:H:i'],
            'total_working_hours' => ['required', 'numeric', 'min:0.01', 'max:24'],
            'rest_hours' => ['nullable', 'numeric', 'min:0', 'max:24'],
            'buffer_time' => ['nullable', 'numeric', 'min:0', 'max:24'],
            'effective_from' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'total_working_hours.max' => 'Total working hours cannot exceed 24 hours.',
            'rest_hours.max' => 'Rest hours cannot exceed 24 hours.',
            'buffer_time.max' => 'Buffer time cannot exceed 24 hours.',
        ]);

        DB::transaction(function () use ($validated, $shift) {
            $effectiveFrom = Carbon::parse($validated['effective_from'])->startOfDay();

            // End the current shift being edited (set effective_to to day before new effective_from)
            $endDate = $effectiveFrom->copy()->subDay();
            $shift->update([
                'effective_to' => $endDate->isBefore($shift->effective_from) 
                    ? $shift->effective_from 
                    : $endDate,
            ]);

            // End any other active shift for this employee if exists
            $activeShift = EmployeeShift::where('employee_id', $validated['employee_id'])
                ->where('id', '!=', $shift->id)
                ->whereNull('effective_to')
                ->first();

            if ($activeShift) {
                $endDate = $effectiveFrom->copy()->subDay();
                $activeShift->update([
                    'effective_to' => $endDate->isBefore($activeShift->effective_from) 
                        ? $activeShift->effective_from 
                        : $endDate,
                ]);
            }

            // Create a new shift entry with updated data (keeping old one for history)
            EmployeeShift::create([
                'employee_id' => $validated['employee_id'],
                'shift_name' => $validated['shift_name'],
                'start_time' => $validated['start_time'],
                'total_working_hours' => $validated['total_working_hours'],
                'rest_hours' => $validated['rest_hours'] ?? 0,
                'buffer_time' => $validated['buffer_time'] ?? 0,
                'effective_from' => $effectiveFrom,
                'created_by' => Auth::id(),
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('hr.shifts.index')
            ->with('success', 'Shift updated successfully. A new entry has been created while preserving history.');
    }

    public function searchEmployees(Request $request)
    {
        $this->ensureHrAccess();

        $search = $request->get('q', '');
        
        $employees = Employee::where('name', 'like', "%{$search}%")
            ->orWhere('employee_id', 'like', "%{$search}%")
            ->orderBy('name')
            ->limit(20)
            ->get(['id', 'name', 'employee_id']);

        return response()->json($employees);
    }

    private function ensureHrAccess(): void
    {
        $user = Auth::user();
        if (!$user || !$user->hasPermission('hr')) {
            abort(403, 'You do not have permission to manage shifts.');
        }
    }
}

