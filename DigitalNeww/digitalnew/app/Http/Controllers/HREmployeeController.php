<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Role;
use App\Models\Location;
use App\Models\NewDepartment;
use App\Models\User;
use App\Models\UserHierarchy;
use App\Models\CoreQualification;
use App\Models\BankForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class HREmployeeController extends Controller
{
    /**
     * Display a listing of employees managed by HR.
     */
    public function index()
    {
        // Check if user has permission to access HR
        if (!auth()->user()->isHR()) {
            return redirect()->back()->with('error', 'You do not have permission to access HR functions.');
        }
        
        $user = Auth::user();
        
        // HR can see all employees, but filter by location if not admin/HR manager
        $query = Employee::with(['location', 'department', 'role', 'manager', 'creator', 'user'])
            ->orderBy('created_at', 'desc');
            
        // Check if user has super admin access (group 1 or 2)
        $isSuperAdmin = $user->employee && $user->employee->role_id && 
                       ($user->employee->role_id === '1' || $user->employee->role_id === '2');
        
        if (!$isSuperAdmin && !$this->userHasRole($user, 'admin') && !$this->userIsHRManager($user)) {
            $userLocationId = $this->getUserLocationId($user);
            if ($userLocationId) {
                $query->where('location_id', $userLocationId);
            }
        }
        
        $employees = $query->get();
        
        return view('hr.employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new employee.
     */
    public function create()
    {
        // Check if user has permission to access HR
        if (!auth()->user()->isHR()) {
            return redirect()->back()->with('error', 'You do not have permission to access HR functions.');
        }
        
        // Get active core qualifications for dropdown
        $coreQualifications = CoreQualification::where('is_active', true)->orderBy('qualification_name')->get();
        return view('hr.employees.create', compact('coreQualifications'));
    }

    /**
     * Store a newly created employee.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:employees|unique:users',
            'date_of_joining' => 'required|date',
            'salary' => 'nullable|numeric|min:0',
            'password' => 'required|string|min:8|confirmed',
            'core_qualification_id' => 'nullable|exists:core_qualifications,id',
            'remarks' => 'nullable|string|max:1000',
        ], [
            'name.required' => 'Employee name is required',
            'email.required' => 'Email address is required',
            'email.unique' => 'This email is already registered',
            'date_of_joining.required' => 'Date of joining is required',
            'password.required' => 'Temporary password is required',
            'password.min' => 'Password must be at least 8 characters',
            'password.confirmed' => 'Password confirmation does not match',
            'core_qualification_id.exists' => 'Selected core qualification is invalid',
            'remarks.max' => 'Remarks cannot exceed 1000 characters',
        ]);


        DB::beginTransaction();

        try {
            // Debug: Log the remarks value
            Log::info('Employee creation - remarks value', [
                'remarks' => $request->input('remarks'),
                'remarks_raw' => $request->remarks,
                'has_remarks' => $request->has('remarks')
            ]);
            // Create user account first
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'location_id' => null, // Will be assigned later
                'approval_status' => 'pending_it',
                'is_active' => false,
            ]);

            // Create employee record with only HR-provided information
            $employee = Employee::create([
                'user_id' => $user->id,
                'name' => $request->name,
                'email' => $request->email,
                'date_of_joining' => $request->date_of_joining,
                'core_qualification_id' => $request->core_qualification_id,
                'remarks' => $request->input('remarks'), // Use input() method to ensure we get the value
                'location_id' => null, // Will be assigned later
                'department_id' => null, // Will be assigned later
                'role_id' => null, // Will be assigned later
                'manager_id' => null, // Will be assigned later
                'designation' => null, // Will be assigned later
                'salary' => $request->salary,
                'status' => 'pending',
                'approval_status' => 'pending_it',
                'created_by' => Auth::id(),
                // Employee ID will be auto-generated by Employee model's boot method
                // All other fields will be filled by employee later
                'phone' => null,
                'mobile_regular' => null,
                'mobile_emergency' => null,
                'address' => null,
                'present_address' => null,
                'permanent_address' => null,
                'date_of_birth' => null,
                'position' => null,
                'emergency_contact' => null,
                'emergency_phone' => null,
                'pan_number' => null,
                'pan_card' => null,
                'aadhar_number' => null,
                'aadhar_card' => null,
                'bank_account_number' => null,
                'bank_name' => null,
                'ifsc_code' => null,
                'branch_name' => null,
                'uan' => null,
                'esic' => null,
                'qualification' => null,
                'gender' => null,
                'nationality' => null,
                'marital_status' => null,
                'blood_group' => null,
                'body_identity_mark' => null,
                'father_name' => null,
                'nominee_name' => null,
                'nominee_relation' => null,
                'nominee_aadhar' => null,
                'notes' => null,
                'passport_photo' => null,
            ]);

            // Debug: Log the created employee's remarks
            Log::info('Employee created successfully', [
                'employee_id' => $employee->employee_id,
                'name' => $employee->name,
                'remarks' => $employee->remarks,
                'remarks_length' => strlen($employee->remarks ?? '')
            ]);

            // Role and hierarchy will be assigned later by IT or HR

            DB::commit();

            return redirect()->route('hr.employees.index')
                ->with('success', "Employee {$employee->employee_id} ({$employee->name}) created successfully! User account created with temporary password. Status: Pending IT Approval. Employee will complete their profile after IT approval.");

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withErrors(['error' => 'Failed to create employee: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Show the form for editing the specified employee.
     */
    public function edit(Employee $employee)
    {
        $user = Auth::user();
        
        $locations = Location::all();
        $departments = NewDepartment::where('is_active', true)->get();
        $roles = Role::whereNotIn('name', ['admin', 'Administrator'])->get();
        
        // Get managers based on hierarchy structure
        $managers = $this->getAvailableManagers($user);
        
        return view('hr.employees.edit', compact('employee', 'locations', 'departments', 'roles', 'managers'));
    }

    /**
     * Update the specified employee in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('employees')->ignore($employee->id)],
            'phone' => 'nullable|string|max:20',
            'mobile_regular' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'date_of_joining' => 'required|date',
            'location_id' => 'required|exists:locations,id',
            'department_id' => 'required|exists:new_departments,id',
            'role_id' => 'required|exists:roles,id',
            'manager_id' => 'nullable|exists:employees,id',
            'designation' => 'nullable|string|max:255',
            'salary' => 'nullable|numeric|min:0',
            'gender' => 'nullable|in:Male,Female,Other',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'marital_status' => 'nullable|in:Single,Married,Divorced,Widowed',
            'nationality' => 'nullable|string|max:100',
            'present_address' => 'nullable|string',
            'permanent_address' => 'nullable|string',
            'emergency_contact' => 'nullable|string|max:255',
            'emergency_phone' => 'nullable|string|max:20',
            'pan_number' => 'nullable|string|max:20',
            'aadhar_number' => 'nullable|string|max:20',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_name' => 'nullable|string|max:255',
            'ifsc_code' => 'nullable|string|max:20',
            'uan' => 'nullable|string|max:20',
            'qualification' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        try {
            $employee->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'mobile_regular' => $request->mobile_regular,
                'date_of_birth' => $request->date_of_birth,
                'date_of_joining' => $request->date_of_joining,
                'location_id' => $request->location_id,
                'department_id' => $request->department_id,
                'role_id' => $this->getGroupManagerId($request->role_id), // Convert role ID to group_manager_id
                'manager_id' => $request->manager_id,
                'designation' => $request->designation,
                'salary' => $request->salary,
                'gender' => $request->gender,
                'blood_group' => $request->blood_group,
                'marital_status' => $request->marital_status,
                'nationality' => $request->nationality,
                'present_address' => $request->present_address,
                'permanent_address' => $request->permanent_address,
                'emergency_contact' => $request->emergency_contact,
                'emergency_phone' => $request->emergency_phone,
                'pan_number' => $request->pan_number,
                'aadhar_number' => $request->aadhar_number,
                'bank_account_number' => $request->bank_account_number,
                'bank_name' => $request->bank_name,
                'ifsc_code' => $request->ifsc_code,
                'uan' => $request->uan,
                'qualification' => $request->qualification,
                'father_name' => $request->father_name,
                'notes' => $request->notes,
            ]);

            // Update user email if user exists
            if ($employee->user) {
                $employee->user->update([
                    'name' => $request->name,
                    'email' => $request->email,
                ]);
            }
            
            // Automatically sync bank details to bank_form table (Category 4)
            if ($request->filled('bank_account_number') || $request->filled('bank_name') || $request->filled('ifsc_code')) {
                BankForm::updateOrCreate(
                    [
                        'account_no' => $request->bank_account_number,
                        'category' => '4'
                    ],
                    [
                        'employee_id' => $employee->employee_id,
                        'company_name' => $employee->name,
                        'bank_name' => $request->bank_name,
                        'ifsc_code' => $request->ifsc_code,
                        'account_holder' => $employee->name,
                        'category' => '4'
                    ]
                );
            }

            return redirect()->route('hr.employees.show', $employee)
                ->with('success', "Employee {$employee->employee_id} updated successfully!");

        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Failed to update employee: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Remove the specified employee from storage.
     */
    public function destroy(Employee $employee)
    {
        try {
            // Don't allow deletion if employee is approved and has active user
            if ($employee->approval_status === 'approved' && $employee->user && $employee->user->is_active) {
                return redirect()->route('hr.employees.index')
                    ->with('error', 'Cannot delete approved employee with active user account.');
            }

            // Delete associated user if exists
            if ($employee->user) {
                $employee->user->delete();
            }

            $employee->delete();

            return redirect()->route('hr.employees.index')
                ->with('success', "Employee {$employee->employee_id} deleted successfully!");

        } catch (\Exception $e) {
            return redirect()->route('hr.employees.index')
                ->with('error', 'Failed to delete employee: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified employee.
     */
    public function show(Employee $employee)
    {
        $employee->load(['location', 'department', 'role', 'manager', 'creator', 'approver', 'user']);
        return view('hr.employees.show', compact('employee'));
    }

    /**
     * HR Dashboard - Overview of employee management
     */
    public function dashboard()
    {
        // Check if user has permission to access HR
        if (!auth()->user()->isHR()) {
            return redirect()->back()->with('error', 'You do not have permission to access HR functions.');
        }
        
        $user = Auth::user();
        
        // Get statistics
        $query = Employee::query();
        
        if (!$this->userHasRole($user, 'admin') && !$this->userIsHRManager($user)) {
            $userLocationId = $this->getUserLocationId($user);
            $query->where('location_id', $userLocationId);
        }
        
        $stats = [
            'total_employees' => $query->count(),
            'pending_employees' => $query->where('approval_status', 'pending_it')->count(),
            'pending_it_employees' => $query->where('approval_status', 'pending_it')->count(),
            'approved_employees' => $query->where('approval_status', 'approved')->count(),
            'active_employees' => $query->where('status', 'active')->count(),
            'inactive_employees' => $query->where('status', 'inactive')->count(),
            'rejected_employees' => $query->where('approval_status', 'rejected')->count(),
        ];
        
        // Recent employees
        $recentEmployees = (clone $query)->with(['location', 'department', 'role', 'creator', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Employees by status
        $employeesByStatus = (clone $query)->selectRaw('approval_status as status, count(*) as count')
            ->groupBy('approval_status')
            ->get();
        
        // Employees by location - First get the grouped data, then load locations
        $employeesByLocation = (clone $query)
            ->selectRaw('location_id, count(*) as count')
            ->groupBy('location_id')
            ->get()
            ->map(function($item) {
                if ($item->location_id) {
                    $item->location = Location::find($item->location_id);
                }
                return $item;
            });
        
        return view('hr.dashboard', compact('stats', 'recentEmployees', 'employeesByStatus', 'employeesByLocation'));
    }

    /**
     * Helper method to check if user has a specific role
     */
    private function userHasRole($user, $roleName)
    {
        try {
            return $user->roles()->where('name', $roleName)->exists();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Helper method to check if user is HR manager
     */
    private function userIsHRManager($user)
    {
        try {
            return $user->hierarchies()->where('position_level', 'hr_manager')->exists();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Helper method to get user's location ID
     */
    private function getUserLocationId($user)
    {
        try {
            return $user->hierarchy ? $user->hierarchy->location_id : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Helper method to assign role to user
     */
    private function assignRoleToUser($user, $role)
    {
        try {
            $user->roles()->syncWithoutDetaching([$role->id]);
        } catch (\Exception $e) {
            // Log error but don't fail the transaction
         Log::error('Failed to assign role to user: ' . $e->getMessage());
        }
    }

    /**
     * Get available managers based on hierarchy structure
     */
    private function getAvailableManagers($user)
    {
        $managers = collect();
        
        // If user is admin or HR manager, they can assign any manager
        if ($this->userHasRole($user, 'admin') || $this->userIsHRManager($user)) {
            // Get Administrator (if exists) - get from employees table
            $adminRole = Role::whereIn('name', ['admin', 'Administrator'])->first();
            if ($adminRole) {
                $adminEmployees = Employee::whereHas('role', function($query) use ($adminRole) {
                    $query->where('roles.id', $adminRole->id);
                })->with(['location', 'role'])->get();
                
                foreach ($adminEmployees as $adminEmployee) {
                    $managers->push((object)[
                        'id' => $adminEmployee->id,
                        'name' => $adminEmployee->name,
                        'location' => (object)['name' => 'All Locations'],
                        'role' => (object)['display_name' => 'Administrator'],
                        'is_admin' => true
                    ]);
                }
            }
            
            // Get Project Managers from all locations
            $projectManagerRole = Role::whereIn('name', ['project_manager', 'Project Manager'])->first();
            if ($projectManagerRole) {
                $projectManagers = Employee::whereHas('role', function($query) use ($projectManagerRole) {
                    $query->where('roles.id', $projectManagerRole->id);
                })->with(['location', 'role'])->get();
                
                foreach ($projectManagers as $pm) {
                    $managers->push((object)[
                        'id' => $pm->id,
                        'name' => $pm->name,
                        'location' => $pm->location ?: (object)['name' => 'No Location'],
                        'role' => (object)['display_name' => 'Project Manager'],
                        'is_admin' => false
                    ]);
                }
            }
        } else {
            // For other users, only show managers from their location
            $userLocationId = $this->getUserLocationId($user);
            
            // Get Project Manager from same location
            $projectManagerRole = Role::whereIn('name', ['project_manager', 'Project Manager'])->first();
            if ($projectManagerRole) {
                $projectManagers = Employee::whereHas('role', function($query) use ($projectManagerRole) {
                    $query->where('roles.id', $projectManagerRole->id);
                })->where('location_id', $userLocationId)
                ->with(['location', 'role'])->get();
                
                foreach ($projectManagers as $pm) {
                    $managers->push((object)[
                        'id' => $pm->id,
                        'name' => $pm->name,
                        'location' => $pm->location ?: (object)['name' => 'No Location'],
                        'role' => (object)['display_name' => 'Project Manager'],
                        'is_admin' => false
                    ]);
                }
            }
        }
        
        return $managers;
    }

    /**
     * Create hierarchy record for the employee
     */
    private function createHierarchyRecord($user, $employee, $request)
    {
        try {
            $role = Role::find($request->role_id);
            $positionLevel = $this->getPositionLevel($role);
            
            // Determine manager based on role
            $managerId = $this->determineManagerId($request, $role);
            
            // Check if hierarchy record already exists
            $existingHierarchy = UserHierarchy::where('user_id', $user->id)
                ->where('location_id', $request->location_id)
                ->first();
            
            // Administrator should not have any department
            $departmentId = ($positionLevel === 'administrator') ? null : $request->department_id;
            
            // Hierarchy record should be inactive until IT approval
            $isActive = ($positionLevel === 'administrator') ? true : false; // Administrator is always active
            
            if ($existingHierarchy) {
                // Update existing hierarchy record
                $existingHierarchy->update([
                    'new_department_id' => $departmentId,
                    'manager_id' => $managerId,
                    'position_level' => $positionLevel,
                    'is_active' => $isActive,
                ]);
                Log::info("Updated hierarchy record for user {$user->id} - Active: " . ($isActive ? 'Yes' : 'No'));
            } else {
                // Create new hierarchy record
                UserHierarchy::create([
                    'user_id' => $user->id,
                    'location_id' => $request->location_id,
                    'new_department_id' => $departmentId,
                    'manager_id' => $managerId,
                    'position_level' => $positionLevel,
                    'is_active' => $isActive,
                ]);
                
                // Log the hierarchy creation for debugging
                Log::info("HREmployeeController: Created hierarchy", [
                    'user_id' => $user->id,
                    'location_id' => $request->location_id,
                    'position_level' => $positionLevel,
                    'manager_id' => $managerId,
                    'request_manager_id' => $request->manager_id,
                    'role_name' => $role->name,
                    'is_active' => $isActive
                ]);
                
                Log::info("Created hierarchy record for user {$user->id} - Active: " . ($isActive ? 'Yes' : 'No'));
            }
            
        } catch (\Exception $e) {
            Log::error('Failed to create hierarchy record: ' . $e->getMessage());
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
                return 'administrator'; // Administrator is now a separate position level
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
     * Determine manager ID based on role and hierarchy rules
     */
    private function determineManagerId($request, $role)
    {
        // If manager is explicitly selected, use it
        if ($request->manager_id) {
            return $request->manager_id;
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
                $projectManagerHierarchy = UserHierarchy::where('location_id', $request->location_id)
                    ->where('position_level', 'project_manager')
                    ->where('is_active', true)
                    ->first();
                
                return $projectManagerHierarchy ? $projectManagerHierarchy->user_id : null;
        }
    }

    /**
     * Convert role ID to group_manager_id for employee role assignment.
     */
    private function getGroupManagerId($roleId)
    {
        $role = Role::find($roleId);
        return $role ? $role->group_manager_id : null;
    }
}