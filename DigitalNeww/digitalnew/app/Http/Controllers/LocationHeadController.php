<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Employee;
use App\Models\User;
use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LocationHeadController extends Controller
{
    /**
     * Display the location head assignment page.
     */
    public function index()
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $locations = Location::orderBy('name')->get();
        
        // Get current location heads
        $locationHeads = DB::table('location_heads')
            ->join('locations', 'location_heads.location_id', '=', 'locations.id')
            ->join('employees', 'location_heads.employee_id', '=', 'employees.id')
            ->select('location_heads.*', 'locations.name as location_name', 'employees.name as employee_name', 'employees.employee_id')
            ->get()
            ->keyBy('location_id');
        
        return view('dd_menu.assign_locationHead', compact('locations', 'locationHeads'));
    }

    /**
     * Get employees for a specific location.
     */
    public function getEmployeesByLocation(Request $request)
    {
        $locationId = $request->get('location_id');
        
        if (!$locationId) {
            return response()->json([]);
        }
        
        // Get all employees assigned to this location with group_id between 2 and 7 (exclusive)
        // This means group_id should be 3, 4, 5, or 6
        $assignments = Assignment::where('location_id', $locationId)
            ->whereNull('unassigned_at')
            ->where('group_id', '>', 2)
            ->where('group_id', '<', 10)
            ->with(['employee.employee'])
            ->get()
            ->unique('employee_id');
        
        $employees = $assignments->map(function($assignment) {
            $user = $assignment->employee;
            $employee = $user->employee ?? null;
            return [
                'id' => $employee ? $employee->id : null,
                'user_id' => $user->id,
                'name' => $employee ? $employee->name : $user->name,
                'employee_id' => $employee ? $employee->employee_id : 'N/A',
            ];
        })->filter(function($emp) {
            return $emp['id'] !== null;
        })->values();
        
        return response()->json($employees);
    }

    /**
     * Store or update location head assignment.
     */
    public function store(Request $request)
    {
        // Check if user has permission to access DD Menu
        if (!auth()->user()->hasPermission('dd_menu')) {
            return redirect()->back()->with('error', 'You do not have permission to access DD Menu.');
        }
        
        $request->validate([
            'location_id' => 'required|exists:locations,id',
            'employee_id' => 'required|exists:employees,id',
        ]);
        
        try {
            DB::transaction(function() use ($request) {
                // Get user_id from employee
                $employee = Employee::findOrFail($request->employee_id);
                $userId = $employee->user_id;
                
                // Check if location already has a head
                $existingHead = DB::table('location_heads')
                    ->where('location_id', $request->location_id)
                    ->first();
                
                if ($existingHead) {
                    // Update existing location head
                    DB::table('location_heads')
                        ->where('location_id', $request->location_id)
                        ->update([
                            'employee_id' => $request->employee_id,
                            'user_id' => $userId,
                            'assigned_by' => Auth::id(),
                            'updated_at' => now(),
                        ]);
                } else {
                    // Create new location head
                    DB::table('location_heads')->insert([
                        'location_id' => $request->location_id,
                        'employee_id' => $request->employee_id,
                        'user_id' => $userId,
                        'assigned_by' => Auth::id(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });
            
            return redirect()->route('location-head.index')
                ->with('success', 'Location head assigned successfully.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to assign location head: ' . $e->getMessage())
                ->withInput();
        }
    }
}

