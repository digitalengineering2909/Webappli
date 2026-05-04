<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use App\Models\Role;
use App\Models\Location;
use App\Models\NewDepartment;
use App\Models\UserHierarchy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ITEmployeeController extends Controller
{
    /**
     * Display a listing of employees pending IT approval.
     */
    public function index()
    {
        // Check if user has permission to access IT
        if (!auth()->user()->hasPermission('it')) {
            return redirect()->back()->with('error', 'You do not have permission to access IT functions.');
        }
        
        $employees = Employee::with(['location', 'department', 'role', 'manager', 'creator', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('it.employees.index', compact('employees'));
    }

    /**
     * Display the specified employee for review.
     */
    public function show(Employee $employee)
    {
        $employee->load(['location', 'department', 'role', 'manager', 'creator', 'user']);
        return view('it.employees.show', compact('employee'));
    }

    /**
     * Approve an employee (IT approval).
     */
    public function approve(Employee $employee)
    {
        if ($employee->approval_status !== 'pending_it') {
            return redirect()->route('it.employees.index')
                ->with('error', 'Only pending IT employees can be approved.');
        }

        DB::beginTransaction();

        try {
            // Update employee approval status and status
            $employee->update([
                'approval_status' => 'approved',
                'status' => 'active',
                'approved_by_it' => Auth::id(),
                'approved_by_it_at' => now(),
            ]);

            // Update user approval status
            $employee->user->update([
                'approval_status' => 'approved',
                'is_active' => true,
                'activated_at' => now(),
            ]);

        // Update UserHierarchy to make it active (IT approval activates hierarchy)
        $hierarchyRecord = UserHierarchy::where('user_id', $employee->user_id)->first();
        if ($hierarchyRecord) {
            $hierarchyRecord->update(['is_active' => true]);
            Log::info("Activated hierarchy record for employee {$employee->employee_id} after IT approval");
        } else {
            // Create hierarchy record if it doesn't exist (should not happen normally)
            $this->createHierarchyRecordForEmployee($employee);
            Log::warning("Created missing hierarchy record for employee {$employee->employee_id} during IT approval");
        }

            DB::commit();

            return redirect()->route('it.employees.index')
                ->with('success', "Employee {$employee->employee_id} approved successfully! User account activated and visible in hierarchy dashboard.");

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('it.employees.index')
                ->with('error', 'Failed to approve employee: ' . $e->getMessage());
        }
    }

    /**
     * Reject an employee (IT rejection).
     */
    public function reject(Request $request, Employee $employee)
    {
        if ($employee->approval_status !== 'pending_it') {
            return redirect()->route('it.employees.index')
                ->with('error', 'Only pending IT employees can be rejected.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        DB::beginTransaction();

        try {
            // Update employee approval status
            $employee->update([
                'approval_status' => 'rejected',
                'approved_by_it' => Auth::id(),
                'approved_by_it_at' => now(),
                'rejection_reason' => $request->rejection_reason,
            ]);

            // Update user approval status
            $employee->user->update([
                'approval_status' => 'rejected',
                'is_active' => false,
            ]);

            // Deactivate UserHierarchy record (IT rejection deactivates hierarchy)
            $hierarchyRecord = UserHierarchy::where('user_id', $employee->user_id)->first();
            if ($hierarchyRecord) {
                $hierarchyRecord->update(['is_active' => false]);
                Log::info("Deactivated hierarchy record for employee {$employee->employee_id} after IT rejection");
            }

            DB::commit();

            return redirect()->route('it.employees.index')
                ->with('success', "Employee {$employee->employee_id} rejected successfully.");

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('it.employees.index')
                ->with('error', 'Failed to reject employee: ' . $e->getMessage());
        }
    }

    /**
     * IT Dashboard - Overview of employee management
     */
    public function dashboard()
    {
        // Check if user has permission to access IT
        if (!auth()->user()->hasPermission('it')) {
            return redirect()->back()->with('error', 'You do not have permission to access IT functions.');
        }
        
        // Get statistics
        $stats = [
            'total_employees' => Employee::count(),
            'pending_employees' => Employee::where('approval_status', 'pending_it')->count(),
            'pending_it_employees' => Employee::where('approval_status', 'pending_it')->count(),
            'approved_employees' => Employee::where('approval_status', 'approved')->count(),
            'active_employees' => Employee::where('status', 'active')->count(),
            'inactive_employees' => Employee::where('status', 'inactive')->count(),
            'rejected_employees' => Employee::where('approval_status', 'rejected')->count(),
        ];
        
        // Recent employees
        $recentEmployees = Employee::with(['location', 'department', 'role', 'creator', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Employees by status
        $employeesByStatus = Employee::selectRaw('approval_status as status, count(*) as count')
            ->groupBy('approval_status')
            ->get();
        
        // Employees by location
        $employeesByLocation = Employee::with('location')
            ->selectRaw('location_id, count(*) as count')
            ->groupBy('location_id')
            ->get();
        
        return view('it.dashboard', compact('stats', 'recentEmployees', 'employeesByStatus', 'employeesByLocation'));
    }

    /**
     * Create hierarchy record for employee if it doesn't exist
     */
    private function createHierarchyRecordForEmployee($employee)
    {
        try {
            $role = $employee->role;
            $positionLevel = $this->getPositionLevel($role);
            
            // Determine manager based on role and location
            $managerId = $this->determineManagerId($employee, $role);
            
            // Check if hierarchy record already exists
            $existingHierarchy = UserHierarchy::where('user_id', $employee->user_id)
                ->where('location_id', $employee->location_id)
                ->first();
            
            // Administrator should not have any department
            $departmentId = ($positionLevel === 'administrator') ? null : $employee->department_id;
            
            // IT approval creates active hierarchy records
            $isActive = true; // IT approval means employee is now active
            
            if ($existingHierarchy) {
                // Update existing hierarchy record
                $existingHierarchy->update([
                    'new_department_id' => $departmentId,
                    'manager_id' => $managerId,
                    'position_level' => $positionLevel,
                    'is_active' => $isActive,
                ]);
                Log::info("Updated hierarchy record for employee {$employee->employee_id} - Active: " . ($isActive ? 'Yes' : 'No'));
            } else {
                // Create new hierarchy record
                UserHierarchy::create([
                    'user_id' => $employee->user_id,
                    'location_id' => $employee->location_id,
                    'new_department_id' => $departmentId,
                    'manager_id' => $managerId,
                    'position_level' => $positionLevel,
                    'is_active' => $isActive,
                ]);
                
                // Log the hierarchy creation for debugging
                Log::info("ITEmployeeController: Created hierarchy", [
                    'user_id' => $employee->user_id,
                    'location_id' => $employee->location_id,
                    'position_level' => $positionLevel,
                    'manager_id' => $managerId,
                    'employee_manager_id' => $employee->manager_id,
                    'role_name' => $role->name,
                    'is_active' => $isActive
                ]);
                
                Log::info("Created hierarchy record for employee {$employee->employee_id} - Active: " . ($isActive ? 'Yes' : 'No'));
            }
            
        } catch (\Exception $e) {
            Log::error('Failed to create hierarchy record for employee: ' . $e->getMessage());
        }
    }

    /**
     * Get position level based on role
     */
    private function getPositionLevel($role)
    {
        if (!$role) return 'employee';
        
        switch ($role->name) {
            case 'admin':
            case 'Administrator':
                return 'administrator';
            case 'project_manager':
            case 'Project Manager':
                return 'project_manager';
            case 'hr':
            case 'HR':
                return 'hr_manager';
            case 'manager':
            case 'Manager':
                return 'assistant_manager';
            default:
                return 'employee';
        }
    }

    /**
     * Determine manager ID for employee
     */
    private function determineManagerId($employee, $role)
    {
        // If employee has manager_id, use it
        if ($employee->manager_id) {
            return $employee->manager_id;
        }
        
        // Auto-assign manager based on role and location
        switch ($role->name) {
            case 'admin':
            case 'Administrator':
                // Administrator has no manager
                return null;
                
            case 'project_manager':
            case 'Project Manager':
                // Project Manager reports to Administrator
                $adminHierarchy = UserHierarchy::where('position_level', 'administrator')
                    ->where('is_active', true)
                    ->first();
                
                return $adminHierarchy ? $adminHierarchy->user_id : null;
                
            case 'hr':
            case 'HR':
                // HR Manager has no specific manager (can be null or assigned manually)
                return null;
                
            default:
                // All other employees report to Project Manager of their location
                $projectManager = UserHierarchy::where('location_id', $employee->location_id)
                    ->where('position_level', 'project_manager')
                    ->where('is_active', true)
                    ->first();
                
                return $projectManager ? $projectManager->user_id : null;
        }
    }
}