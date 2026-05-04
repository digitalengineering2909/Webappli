<?php

namespace App\Http\Controllers;

use App\Models\LeaveAssignment;
use App\Models\Employee;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LeaveAssignmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->ensureHrAccess();

        $search = $request->get('search', '');
        
        $assignments = LeaveAssignment::with(['employee', 'leaveType', 'createdBy'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('employee', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('employee_id', 'like', "%{$search}%");
                })->orWhereHas('leaveType', function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                      ->orWhere('short_name', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('hr.leave-assignments.index', compact('assignments', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->ensureHrAccess();

        $employees = Employee::orderBy('name')->get();
        $leaveTypes = LeaveType::orderBy('full_name')->get();

        return view('hr.leave-assignments.create', compact('employees', 'leaveTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->ensureHrAccess();

        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'leave_types' => ['required', 'array', 'min:1'],
            'leave_types.*.leave_type_id' => ['required', 'exists:leave_types,id'],
            'leave_types.*.days' => ['required', 'integer', 'min:0', 'max:365'],
        ], [
            'employee_id.required' => 'Please select an employee',
            'leave_types.required' => 'Please add at least one leave type',
            'leave_types.min' => 'Please add at least one leave type',
            'leave_types.*.leave_type_id.required' => 'Leave type is required',
            'leave_types.*.days.required' => 'Days are required',
            'leave_types.*.days.integer' => 'Days must be a number',
            'leave_types.*.days.min' => 'Days cannot be negative',
            'leave_types.*.days.max' => 'Days cannot exceed 365',
        ]);

        DB::beginTransaction();

        try {
            $createdAssignments = [];

            foreach ($validated['leave_types'] as $leaveTypeData) {
                // Check if assignment already exists
                $existingAssignment = LeaveAssignment::where('employee_id', $validated['employee_id'])
                    ->where('leave_type_id', $leaveTypeData['leave_type_id'])
                    ->first();

                if ($existingAssignment) {
                    // Update existing assignment
                    $existingAssignment->update([
                        'days' => $leaveTypeData['days'],
                        'created_by' => Auth::id(),
                    ]);
                    $createdAssignments[] = $existingAssignment;
                } else {
                    // Create new assignment
                    $assignment = LeaveAssignment::create([
                        'employee_id' => $validated['employee_id'],
                        'leave_type_id' => $leaveTypeData['leave_type_id'],
                        'days' => $leaveTypeData['days'],
                        'created_by' => Auth::id(),
                    ]);
                    $createdAssignments[] = $assignment;
                }
            }

            DB::commit();

            $message = count($createdAssignments) === 1 
                ? 'Leave assignment created successfully.' 
                : count($createdAssignments) . ' leave assignments created successfully.';

            return redirect()
                ->route('hr.leave-assignments.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error creating leave assignments: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LeaveAssignment $leaveAssignment)
    {
        $this->ensureHrAccess();

        $employees = Employee::orderBy('name')->get();
        $leaveTypes = LeaveType::orderBy('full_name')->get();

        return view('hr.leave-assignments.edit', compact('leaveAssignment', 'employees', 'leaveTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LeaveAssignment $leaveAssignment)
    {
        $this->ensureHrAccess();

        $validated = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'leave_type_id' => ['required', 'exists:leave_types,id'],
            'days' => ['required', 'integer', 'min:0', 'max:365'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'employee_id.required' => 'Please select an employee',
            'leave_type_id.required' => 'Please select a leave type',
            'days.required' => 'Days are required',
            'days.integer' => 'Days must be a number',
            'days.min' => 'Days cannot be negative',
            'days.max' => 'Days cannot exceed 365',
        ]);

        // Check if another assignment exists with same employee and leave type
        $existingAssignment = LeaveAssignment::where('employee_id', $validated['employee_id'])
            ->where('leave_type_id', $validated['leave_type_id'])
            ->where('id', '!=', $leaveAssignment->id)
            ->first();

        if ($existingAssignment) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'This employee already has this leave type assigned.');
        }

        $leaveAssignment->update([
            'employee_id' => $validated['employee_id'],
            'leave_type_id' => $validated['leave_type_id'],
            'days' => $validated['days'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('hr.leave-assignments.index')
            ->with('success', 'Leave assignment updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LeaveAssignment $leaveAssignment)
    {
        $this->ensureHrAccess();

        $leaveAssignment->delete();

        return redirect()
            ->route('hr.leave-assignments.index')
            ->with('success', 'Leave assignment deleted successfully.');
    }

    private function ensureHrAccess(): void
    {
        $user = Auth::user();
        if (!$user || !$user->hasPermission('hr')) {
            abort(403, 'You do not have permission to manage leave assignments.');
        }
    }
}
