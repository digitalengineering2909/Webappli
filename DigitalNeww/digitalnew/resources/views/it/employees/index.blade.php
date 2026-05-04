@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Employee Approval Management</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('it.dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-tachometer-alt me-2"></i>IT Dashboard
            </a>
            <a href="{{ route('hierarchy.dashboard') }}" class="btn btn-info">
                <i class="fas fa-sitemap me-2"></i>Hierarchy Dashboard
            </a>
            <a href="{{ route('users.index') }}" class="btn btn-primary">
                <i class="fas fa-users me-2"></i>Manage Users
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pending IT Approval</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $employees->where('approval_status', 'pending_it')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Approved by IT</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $employees->where('approval_status', 'approved')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Active Users</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $employees->where('status', 'active')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Rejected</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $employees->where('approval_status', 'rejected')->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-times fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <ul class="nav nav-tabs card-header-tabs" id="employeeTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">
                        <i class="fas fa-clock me-2"></i>Pending IT Approval ({{ $employees->where('approval_status', 'pending_it')->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="approved-tab" data-bs-toggle="tab" data-bs-target="#approved" type="button" role="tab">
                        <i class="fas fa-check-circle me-2"></i>Approved by IT ({{ $employees->where('approval_status', 'approved')->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="active-tab" data-bs-toggle="tab" data-bs-target="#active" type="button" role="tab">
                        <i class="fas fa-user-check me-2"></i>Active Users ({{ $employees->where('status', 'active')->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="rejected-tab" data-bs-toggle="tab" data-bs-target="#rejected" type="button" role="tab">
                        <i class="fas fa-user-times me-2"></i>Rejected ({{ $employees->where('approval_status', 'rejected')->count() }})
                    </button>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="employeeTabsContent">
                <!-- Pending Tab -->
                <div class="tab-pane fade show active" id="pending" role="tabpanel">
                    @php $pendingEmployees = $employees->where('approval_status', 'pending_it'); @endphp
                    @if($pendingEmployees->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Employee ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Location</th>
                                        <th>Role</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingEmployees as $employee)
                                        <tr>
                                            <td>
                                                <span class="badge bg-primary">{{ $employee->employee_id }}</span>
                                            </td>
                                            <td>{{ $employee->name }}</td>
                                            <td>{{ $employee->email }}</td>
                                            <td>{{ $employee->location->name ?? 'N/A' }}</td>
                                            <td>{{ $employee->role->display_name ?? 'N/A' }}</td>
                                            <td>{{ $employee->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('it.employees.show', $employee) }}" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-eye"></i> Review
                                                    </a>
                                                    <form action="{{ route('it.employees.approve', $employee) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-success" 
                                                                onclick="return confirm('Are you sure you want to approve this employee?')">
                                                            <i class="fas fa-check"></i> Approve
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h5 class="text-success">All Employees Approved!</h5>
                            <p class="text-gray-500">No pending IT approvals at this time.</p>
                        </div>
                    @endif
                </div>

                <!-- Approved Tab -->
                <div class="tab-pane fade" id="approved" role="tabpanel">
                    @php $approvedEmployees = $employees->where('approval_status', 'approved'); @endphp
                    @if($approvedEmployees->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Employee ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Location</th>
                                        <th>Role</th>
                                        <th>Approved Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($approvedEmployees as $employee)
                                        <tr>
                                            <td>
                                                <span class="badge bg-success">{{ $employee->employee_id }}</span>
                                            </td>
                                            <td>{{ $employee->name }}</td>
                                            <td>{{ $employee->email }}</td>
                                            <td>{{ $employee->location->name ?? 'N/A' }}</td>
                                            <td>{{ $employee->role->display_name ?? 'N/A' }}</td>
                                            <td>{{ $employee->approved_by_it_at ? $employee->approved_by_it_at->format('M d, Y') : 'N/A' }}</td>
                                            <td>
                                                @if($employee->user && $employee->user->is_active)
                                                    <span class="badge badge-success">Active</span>
                                                @else
                                                    <span class="badge badge-warning">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('it.employees.show', $employee) }}" class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                    <a href="{{ route('hierarchy.dashboard') }}" class="btn btn-sm btn-secondary">
                                                        <i class="fas fa-sitemap"></i> Hierarchy
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-info-circle fa-3x text-info mb-3"></i>
                            <h5 class="text-info">No Approved Employees</h5>
                            <p class="text-gray-500">No employees have been approved by IT yet.</p>
                        </div>
                    @endif
                </div>

                <!-- Active Tab -->
                <div class="tab-pane fade" id="active" role="tabpanel">
                    @php $activeEmployees = $employees->where('status', 'active'); @endphp
                    @if($activeEmployees->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Employee ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Location</th>
                                        <th>Role</th>
                                        <th>Last Login</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($activeEmployees as $employee)
                                        <tr>
                                            <td>
                                                <span class="badge bg-success">{{ $employee->employee_id }}</span>
                                            </td>
                                            <td>{{ $employee->name }}</td>
                                            <td>{{ $employee->email }}</td>
                                            <td>{{ $employee->location->name ?? 'N/A' }}</td>
                                            <td>{{ $employee->role->display_name ?? 'N/A' }}</td>
                                            <td>{{ $employee->user && $employee->user->last_login_at ? $employee->user->last_login_at->format('M d, Y H:i') : 'Never' }}</td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('it.employees.show', $employee) }}" class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                    <a href="{{ route('hierarchy.dashboard') }}" class="btn btn-sm btn-secondary">
                                                        <i class="fas fa-sitemap"></i> Hierarchy
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-user-check fa-3x text-success mb-3"></i>
                            <h5 class="text-success">No Active Employees</h5>
                            <p class="text-gray-500">No employees are currently active.</p>
                        </div>
                    @endif
                </div>

                <!-- Rejected Tab -->
                <div class="tab-pane fade" id="rejected" role="tabpanel">
                    @php $rejectedEmployees = $employees->where('approval_status', 'rejected'); @endphp
                    @if($rejectedEmployees->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Employee ID</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Location</th>
                                        <th>Role</th>
                                        <th>Rejected Date</th>
                                        <th>Reason</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rejectedEmployees as $employee)
                                        <tr>
                                            <td>
                                                <span class="badge bg-danger">{{ $employee->employee_id }}</span>
                                            </td>
                                            <td>{{ $employee->name }}</td>
                                            <td>{{ $employee->email }}</td>
                                            <td>{{ $employee->location->name ?? 'N/A' }}</td>
                                            <td>{{ $employee->role->display_name ?? 'N/A' }}</td>
                                            <td>{{ $employee->approved_by_it_at ? $employee->approved_by_it_at->format('M d, Y') : 'N/A' }}</td>
                                            <td>
                                                @if($employee->rejection_reason)
                                                    <span class="text-danger" title="{{ $employee->rejection_reason }}">
                                                        {{ Str::limit($employee->rejection_reason, 30) }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">No reason provided</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('it.employees.show', $employee) }}" class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i> View Details
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h5 class="text-success">No Rejected Employees</h5>
                            <p class="text-gray-500">No employees have been rejected by IT.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection