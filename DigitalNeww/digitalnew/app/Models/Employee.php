<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'user_id',
        'name',
        'passport_photo',
        'email',
        'phone',
        'mobile_regular',
        'mobile_emergency',
        'address',
        'present_address',
        'permanent_address',
        'date_of_birth',
        'date_of_joining',
        'location_id',
        'department_id',
        'position',
        'role_id',
        'manager_id',
        'status',
        'approval_status',
        'created_by',
        'approved_by',
        'approved_by_it',
        'approved_at',
        'approved_by_it_at',
        'rejection_reason',
        'salary',
        'emergency_contact',
        'emergency_phone',
        'pan_number',
        'pan_card',
        'aadhar_number',
        'aadhar_card',
        'bank_account_number',
        'bank_name',
        'ifsc_code',
        'branch_name',
        'uan',
        'esic',
        'qualification',
        'core_qualification_id',
        'designation',
        'gender',
        'nationality',
        'marital_status',
        'blood_group',
        'body_identity_mark',
        'father_name',
        'nominee_name',
        'nominee_relation',
        'nominee_aadhar',
        'notes',
        'remarks'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'date_of_joining' => 'date',
        'approved_at' => 'datetime',
        'approved_by_it_at' => 'datetime',
        'salary' => 'decimal:2',
        // role_id can be either integer (role) or string (group_id)
    ];

    /**
     * Generate unique employee ID
     * Format: DEE + DDMMYY + sequential number (e.g., DEE230925101, DEE230925102)
     * Now continues from the highest existing number regardless of date
     */
    public static function generateEmployeeId(): string
    {
        $today = Carbon::now();
        $dateString = $today->format('dmy'); // DDMMYY format (e.g., 230925 for 23rd September 2025)
        
        // Get the highest existing employee ID number regardless of date
        $lastEmployee = self::where('employee_id', 'like', 'DEE%')
            ->orderByRaw('CAST(SUBSTRING(employee_id, -3) AS UNSIGNED) DESC')
            ->first();
        
        if ($lastEmployee) {
            // Extract the sequential number and increment
            $lastNumber = (int) substr($lastEmployee->employee_id, -3);
            $newNumber = $lastNumber + 1;
            
            // Debug: Log what we found
            Log::info('Employee ID generation', [
                'last_employee_id' => $lastEmployee->employee_id,
                'last_number' => $lastNumber,
                'new_number' => $newNumber,
                'date_string' => $dateString
            ]);
        } else {
            // Start from 101 for the very first employee
            $newNumber = 101;
            
            Log::info('Employee ID generation - no previous employees found', [
                'starting_number' => $newNumber,
                'date_string' => $dateString
            ]);
        }
        
        $newId = 'DEE' . $dateString . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
        
        // Check if this ID already exists (for concurrent requests)
        while (self::where('employee_id', $newId)->exists()) {
            $newNumber++;
            $newId = 'DEE' . $dateString . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
        }
        
        return $newId;
    }

    /**
     * Boot method to auto-generate employee ID
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($employee) {
            if (empty($employee->employee_id)) {
                $employee->employee_id = self::generateEmployeeId();
            }
        });
    }

    /**
     * Get the location that the employee belongs to.
     */
    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Get the department that the employee belongs to.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(NewDepartment::class, 'department_id');
    }

    /**
     * Get the role that the employee has.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get the manager of this employee.
     */
    public function manager(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    /**
     * Get the user who created this employee record.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who approved this employee.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the user account associated with this employee.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function managerAssignments(): HasMany
    {
        return $this->hasMany(ManagerAssignment::class, 'employee_id', 'user_id');
    }

    public function activeManagerAssignments(): HasMany
    {
        return $this->managerAssignments()->whereNull('unassigned_at');
    }

    public function itApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_it');
    }

    public function salaryHistories(): HasMany
    {
        return $this->hasMany(EmployeeSalary::class)->orderByDesc('effective_from');
    }

    public function attendanceSummaries(): HasMany
    {
        return $this->hasMany(EmployeeAttendanceSummary::class);
    }

    public function shifts(): HasMany
    {
        return $this->hasMany(EmployeeShift::class);
    }

    public function leaveAssignments(): HasMany
    {
        return $this->hasMany(LeaveAssignment::class);
    }

    public function profileUpdateRequests(): HasMany
    {
        return $this->hasMany(ProfileUpdateRequest::class);
    }

    public function pendingProfileUpdateRequest(): HasOne
    {
        return $this->hasOne(ProfileUpdateRequest::class)->where('status', 'pending');
    }

    public function latestSalary(): ?EmployeeSalary
    {
        return $this->salaryHistories()->whereNull('effective_to')->first();
    }

    /**
     * Get active shift for a specific date
     */
    public function getActiveShiftForDate($date): ?EmployeeShift
    {
        // Ensure date is in Asia/Kolkata timezone
        if (is_string($date)) {
            $targetDate = Carbon::parse($date, 'Asia/Kolkata')->startOfDay();
        } else {
            $targetDate = $date->copy()->setTimezone('Asia/Kolkata')->startOfDay();
        }
        
        $dateString = $targetDate->format('Y-m-d');
        
        return $this->shifts()
            ->where('effective_from', '<=', $dateString)
            ->where(function($query) use ($dateString) {
                $query->whereNull('effective_to')
                      ->orWhere('effective_to', '>=', $dateString);
            })
            ->orderByDesc('effective_from')
            ->first();
    }

    /**
     * Get salary effective on a specific date
     */
    public function getSalaryForDate($date): ?EmployeeSalary
    {
        $targetDate = is_string($date) ? Carbon::parse($date) : $date;
        
        return $this->salaryHistories()
            ->where('effective_from', '<=', $targetDate->format('Y-m-d'))
            ->where(function($query) use ($targetDate) {
                $query->whereNull('effective_to')
                      ->orWhere('effective_to', '>=', $targetDate->format('Y-m-d'));
            })
            ->orderByDesc('effective_from')
            ->first();
    }

    /**
     * Get the core qualification of this employee.
     */
    public function coreQualification(): BelongsTo
    {
        return $this->belongsTo(CoreQualification::class, 'core_qualification_id');
    }


    /**
     * Scope for pending employees (not yet approved by IT)
     */
    public function scopePending($query)
    {
        return $query->where('approval_status', 'pending_it');
    }

    /**
     * Scope for HR pending employees
     */
    public function scopePendingHR($query)
    {
        return $query->where('approval_status', 'pending_hr');
    }


    /**
     * Scope for IT pending employees
     */
    public function scopePendingIT($query)
    {
        return $query->where('approval_status', 'pending_it');
    }

    /**
     * Scope for approved employees
     */
    public function scopeApproved($query)
    {
        return $query->where('approval_status', 'approved');
    }

    /**
     * Scope for active employees
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for rejected employees
     */
    public function scopeRejected($query)
    {
        return $query->where('approval_status', 'rejected');
    }

    /**
     * Scope for employees by location
     */
    public function scopeForLocation($query, $locationId)
    {
        return $query->where('location_id', $locationId);
    }

    /**
     * Scope for employees by department
     */
    public function scopeForDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    /**
     * Get employee's full information for display
     */
    public function getFullInfoAttribute()
    {
        return [
            'employee_id' => $this->employee_id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'location' => $this->location?->name,
            'department' => $this->department?->name,
            'position' => $this->position,
            'role' => $this->role?->name,
            'status' => $this->status,
            'date_of_joining' => $this->date_of_joining?->format('d/m/Y'),
            'manager' => $this->manager?->name,
        ];
    }

    /**
     * Check if employee is approved and active
     */
    public function isActive(): bool
    {
        return $this->status === 'active' && $this->approval_status === 'approved';
    }

    /**
     * Check if employee is pending HR approval
     */
    public function isPendingHR(): bool
    {
        return $this->approval_status === 'pending_hr';
    }

    /**
     * Check if employee is pending IT approval
     */
    public function isPendingIT(): bool
    {
        return $this->approval_status === 'pending_it';
    }

    /**
     * Check if employee is pending approval
     */
    public function isPending(): bool
    {
        return in_array($this->approval_status, ['pending_hr', 'pending_it']);
    }

    /**
     * Check if employee is approved but not yet active
     */
    public function isApproved(): bool
    {
        return $this->approval_status === 'approved';
    }

    /**
     * Check if employee is rejected
     */
    public function isRejected(): bool
    {
        return $this->approval_status === 'rejected';
    }

    /**
     * Get approval status badge class
     */
    public function getApprovalStatusBadgeClass(): string
    {
        return match($this->approval_status) {
            'pending_hr' => 'badge-warning',
            'pending_it' => 'badge-info',
            'approved' => 'badge-success',
            'rejected' => 'badge-danger',
            default => 'badge-secondary'
        };
    }

    /**
     * Get approval status display text
     */
    public function getApprovalStatusText(): string
    {
        return match($this->approval_status) {
            'pending_hr' => 'Pending HR',
            'pending_it' => 'Pending IT',
            'approved' => 'Approved',
            'rejected' => 'Rejected',
            default => 'Unknown'
        };
    }
}
