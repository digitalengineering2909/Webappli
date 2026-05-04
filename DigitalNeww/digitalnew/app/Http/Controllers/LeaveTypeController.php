<?php

namespace App\Http\Controllers;

use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->ensureHrAccess();

        $leaveTypes = LeaveType::orderBy('full_name')->get();

        return view('hr.leave-types.index', compact('leaveTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->ensureHrAccess();

        return view('hr.leave-types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->ensureHrAccess();

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255', 'unique:leave_types,full_name'],
            'short_name' => ['required', 'string', 'max:50', 'unique:leave_types,short_name'],
            'is_payable' => ['nullable', 'boolean'],
        ], [
            'full_name.required' => 'Full name is required',
            'full_name.unique' => 'This leave type name already exists',
            'short_name.required' => 'Short name is required',
            'short_name.unique' => 'This short name already exists',
        ]);

        LeaveType::create([
            'full_name' => $validated['full_name'],
            'short_name' => $validated['short_name'],
            'is_payable' => $request->has('is_payable') ? true : false,
        ]);

        return redirect()
            ->route('hr.leave-types.index')
            ->with('success', 'Leave type created successfully.');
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
    public function edit(LeaveType $leaveType)
    {
        $this->ensureHrAccess();

        return view('hr.leave-types.edit', compact('leaveType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LeaveType $leaveType)
    {
        $this->ensureHrAccess();

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255', 'unique:leave_types,full_name,' . $leaveType->id],
            'short_name' => ['required', 'string', 'max:50', 'unique:leave_types,short_name,' . $leaveType->id],
            'is_payable' => ['nullable', 'boolean'],
        ], [
            'full_name.required' => 'Full name is required',
            'full_name.unique' => 'This leave type name already exists',
            'short_name.required' => 'Short name is required',
            'short_name.unique' => 'This short name already exists',
        ]);

        $leaveType->update([
            'full_name' => $validated['full_name'],
            'short_name' => $validated['short_name'],
            'is_payable' => $request->has('is_payable') ? true : false,
        ]);

        return redirect()
            ->route('hr.leave-types.index')
            ->with('success', 'Leave type updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LeaveType $leaveType)
    {
        $this->ensureHrAccess();

        $leaveType->delete();

        return redirect()
            ->route('hr.leave-types.index')
            ->with('success', 'Leave type deleted successfully.');
    }

    /**
     * Toggle payable status of leave type.
     */
    public function togglePayable(LeaveType $leaveType)
    {
        $this->ensureHrAccess();

        $leaveType->update([
            'is_payable' => !$leaveType->is_payable,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Leave type payable status updated successfully.',
            'is_payable' => $leaveType->is_payable,
        ]);
    }

    private function ensureHrAccess(): void
    {
        $user = Auth::user();
        if (!$user || !$user->hasPermission('hr')) {
            abort(403, 'You do not have permission to manage leave types.');
        }
    }
}
