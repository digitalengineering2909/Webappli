@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Employee Details</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('hr.employees.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Employees
            </a>
            <a href="{{ route('hr.dashboard') }}" class="btn btn-info">
                <i class="fas fa-tachometer-alt me-2"></i>HR Dashboard
            </a>
            <a href="{{ route('hr.employees.salary.edit', $employee) }}" class="btn btn-warning text-white">
                <i class="fas fa-rupee-sign me-2"></i>Manage Salary
            </a>
            @if($employee->approval_status == 'approved')
                <a href="{{ route('hierarchy.dashboard') }}" class="btn btn-primary">
                    <i class="fas fa-sitemap me-2"></i>View Hierarchy
                </a>
            @endif
        </div>
    </div>

    <!-- Employee Details -->
    <div class="row">
        <!-- Basic Information -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user me-2"></i>Employee Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Employee ID:</label>
                                <p class="form-control-plaintext">{{ $employee->employee_id }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Full Name:</label>
                                <p class="form-control-plaintext">{{ $employee->name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Email:</label>
                                <p class="form-control-plaintext">{{ $employee->email }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Phone:</label>
                                <p class="form-control-plaintext">{{ $employee->phone ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Date of Birth:</label>
                                <p class="form-control-plaintext">{{ $employee->date_of_birth ? $employee->date_of_birth->format('d M Y') : 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Date of Joining:</label>
                                <p class="form-control-plaintext">{{ $employee->date_of_joining ? $employee->date_of_joining->format('d M Y') : 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Work Location:</label>
                                <p class="form-control-plaintext">{{ $employee->location->name ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Department:</label>
                                <p class="form-control-plaintext">{{ $employee->department->name ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Role/Position:</label>
                                <p class="form-control-plaintext">{{ $employee->role->display_name ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Job Title:</label>
                                <p class="form-control-plaintext">{{ $employee->designation ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Reporting Manager:</label>
                                <p class="form-control-plaintext">{{ $employee->manager->name ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Salary (Annual):</label>
                                <p class="form-control-plaintext">{{ $employee->salary ? '₹' . number_format($employee->salary, 2) : 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Gender:</label>
                                <p class="form-control-plaintext">{{ $employee->gender ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Blood Group:</label>
                                <p class="form-control-plaintext">{{ $employee->blood_group ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-address-book me-2"></i>Contact Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Present Address:</label>
                                <p class="form-control-plaintext">{{ $employee->present_address ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Permanent Address:</label>
                                <p class="form-control-plaintext">{{ $employee->permanent_address ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Emergency Contact:</label>
                                <p class="form-control-plaintext">{{ $employee->emergency_contact ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Emergency Phone:</label>
                                <p class="form-control-plaintext">{{ $employee->emergency_phone ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documents Information -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-file-alt me-2"></i>Documents & Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">PAN Number:</label>
                                <p class="form-control-plaintext">{{ $employee->pan_number ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Aadhar Number:</label>
                                <p class="form-control-plaintext">{{ $employee->aadhar_number ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Bank Account:</label>
                                <p class="form-control-plaintext">{{ $employee->bank_account_number ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Bank Name:</label>
                                <p class="form-control-plaintext">{{ $employee->bank_name ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">IFSC Code:</label>
                                <p class="form-control-plaintext">{{ $employee->ifsc_code ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">UAN:</label>
                                <p class="form-control-plaintext">{{ $employee->uan ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status & Actions -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-cogs me-2"></i>Status & Actions
                    </h6>
                </div>
                <div class="card-body">
                    <!-- Current Status -->
                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">Current Status:</label>
                        <div class="mt-2">
                            @if($employee->approval_status == 'pending_it')
                                <span class="badge badge-warning badge-lg">
                                    <i class="fas fa-clock me-1"></i>Pending IT Approval
                                </span>
                            @elseif($employee->approval_status == 'approved')
                                <span class="badge badge-success badge-lg">
                                    <i class="fas fa-check-circle me-1"></i>Approved
                                </span>
                            @elseif($employee->approval_status == 'rejected')
                                <span class="badge badge-danger badge-lg">
                                    <i class="fas fa-times-circle me-1"></i>Rejected
                                </span>
                            @else
                                <span class="badge badge-secondary badge-lg">
                                    <i class="fas fa-question-circle me-1"></i>{{ ucfirst($employee->approval_status) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- User Account Status -->
                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">User Account:</label>
                        <div class="mt-2">
                            @if($employee->user && $employee->user->is_active)
                                <span class="badge badge-success badge-lg">
                                    <i class="fas fa-user-check me-1"></i>Active
                                </span>
                            @elseif($employee->user)
                                <span class="badge badge-warning badge-lg">
                                    <i class="fas fa-user-clock me-1"></i>Inactive
                                </span>
                            @else
                                <span class="badge badge-danger badge-lg">
                                    <i class="fas fa-user-times me-1"></i>No Account
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Created Information -->
                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">Created By:</label>
                        <p class="form-control-plaintext">{{ $employee->creator->name ?? 'System' }}</p>
                    </div>

                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">Created At:</label>
                        <p class="form-control-plaintext">{{ $employee->created_at->format('d M Y, h:i A') }}</p>
                    </div>

                    @if($employee->approved_by_it_at)
                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">Approved At:</label>
                        <p class="form-control-plaintext">{{ $employee->approved_by_it_at->format('d M Y, h:i A') }}</p>
                    </div>
                    @endif

                    @if($employee->rejection_reason)
                    <div class="form-group mb-3">
                        <label class="form-label font-weight-bold">Rejection Reason:</label>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>{{ $employee->rejection_reason }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- HR Actions -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-tasks me-2"></i>HR Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('hr.employees.edit', $employee) }}" class="btn btn-primary btn-block">
                            <i class="fas fa-edit me-2"></i>Edit Employee
                        </a>
                        
                        @if($employee->approval_status == 'approved')
                            <a href="{{ route('hierarchy.dashboard') }}" class="btn btn-info btn-block">
                                <i class="fas fa-sitemap me-2"></i>View in Hierarchy
                            </a>
                        @endif
                        
                        @if($employee->approval_status == 'pending_it')
                            <div class="alert alert-warning">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Pending IT Approval</strong><br>
                                This employee is waiting for IT approval to activate their account.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Account Information -->
    @if($employee->user)
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user-circle me-2"></i>User Account Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">User ID:</label>
                                <p class="form-control-plaintext">{{ $employee->user->id }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Account Status:</label>
                                <p class="form-control-plaintext">
                                    @if($employee->user->is_active)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-warning">Inactive</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Last Login:</label>
                                <p class="form-control-plaintext">
                                    {{ $employee->user->last_login_at ? $employee->user->last_login_at->format('d M Y, h:i A') : 'Never' }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Activated At:</label>
                                <p class="form-control-plaintext">
                                    {{ $employee->user->activated_at ? $employee->user->activated_at->format('d M Y, h:i A') : 'Not Activated' }}
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">Email Verified:</label>
                                <p class="form-control-plaintext">
                                    @if($employee->user->email_verified_at)
                                        <span class="badge badge-success">Verified</span>
                                    @else
                                        <span class="badge badge-warning">Not Verified</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group mb-3">
                                <label class="form-label font-weight-bold">User Roles:</label>
                                <p class="form-control-plaintext">
                                    @if($employee->user->roles->count() > 0)
                                        @foreach($employee->user->roles as $role)
                                            <span class="badge badge-info me-1">{{ $role->display_name }}</span>
                                        @endforeach
                                    @else
                                        <span class="badge badge-secondary">No Roles</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
