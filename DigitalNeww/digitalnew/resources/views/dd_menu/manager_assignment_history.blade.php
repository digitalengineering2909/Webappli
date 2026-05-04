@extends('layouts.app')

@section('content')
<div class="container-xl px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-history me-2"></i>Manager Assignment History
            </h1>
            <p class="text-muted">View and filter historical manager assignments</p>
        </div>
        <a href="{{ route('manager_assignment.index') }}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i>Back to Active Manager Assignments
        </a>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-filter me-2"></i>Filter Options
                <button class="btn btn-sm btn-outline-secondary float-end" type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse">
                    <i class="fas fa-chevron-down"></i>
                </button>
            </h5>
        </div>
        <div class="collapse show" id="filterCollapse">
            <div class="card-body">
                <form method="GET" action="{{ route('manager_assignment.history') }}" id="filterForm">
                    <div class="row g-3">
                        <!-- Search -->
                        <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <input type="text" class="form-control" name="search" value="{{ $filters['search'] }}" 
                                   placeholder="Post name, Employee, or Manager">
                        </div>

                        <!-- Employee Group Filter -->
                        <div class="col-md-3">
                            <label class="form-label">Employee Group</label>
                            <select name="group_id" class="form-control">
                                <option value="">All Groups</option>
                                @foreach($groups as $group)
                                    <option value="{{ $group->group_id }}" {{ $filters['group_id'] == $group->group_id ? 'selected' : '' }}>
                                        {{ $group->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Employee Post Filter -->
                        <div class="col-md-3">
                            <label class="form-label">Employee Post</label>
                            <select name="employee_post" class="form-control">
                                <option value="">All Employee Posts</option>
                                @foreach($employeePosts as $post)
                                    <option value="{{ $post->id }}" {{ $filters['employee_post'] == $post->id ? 'selected' : '' }}>
                                        {{ $post->user }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Manager Group Filter -->
                        <div class="col-md-3">
                            <label class="form-label">Manager Group</label>
                            <select name="manager_group_id" class="form-control">
                                <option value="">All Manager Groups</option>
                                @foreach($groups as $group)
                                    <option value="{{ $group->group_id }}" {{ $filters['manager_group_id'] == $group->group_id ? 'selected' : '' }}>
                                        {{ $group->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Manager Post Filter -->
                        <div class="col-md-3">
                            <label class="form-label">Manager Post</label>
                            <select name="manager_post" class="form-control">
                                <option value="">All Manager Posts</option>
                                @foreach($managerPosts as $post)
                                    <option value="{{ $post->id }}" {{ $filters['manager_post'] == $post->id ? 'selected' : '' }}>
                                        {{ $post->user }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Date From -->
                        <div class="col-md-3">
                            <label class="form-label">Unassigned From</label>
                            <input type="date" class="form-control" name="date_from" value="{{ $filters['date_from'] }}">
                        </div>

                        <!-- Date To -->
                        <div class="col-md-3">
                            <label class="form-label">Unassigned To</label>
                            <input type="date" class="form-control" name="date_to" value="{{ $filters['date_to'] }}">
                        </div>

                        <!-- Filter Buttons -->
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-search me-1"></i>Filter
                            </button>
                            <a href="{{ route('manager_assignment.history') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-times me-1"></i>Clear
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $historicalManagerAssignments->total() }}</h4>
                            <p class="mb-0">Total Records</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-history fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $historicalManagerAssignments->count() }}</h4>
                            <p class="mb-0">Current Page</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-list fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $groups->count() }}</h4>
                            <p class="mb-0">Total Groups</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-sitemap fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Historical Manager Assignments Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-history me-2"></i>Historical Manager Assignments
                @if($filters['search'] || $filters['group_id'] || $filters['employee_post'] || $filters['manager_group_id'] || $filters['manager_post'] || $filters['date_from'] || $filters['date_to'])
                    <span class="badge bg-primary ms-2">Filtered Results</span>
                @endif
            </h5>
        </div>
        <div class="card-body">
            @if($historicalManagerAssignments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Employee Group</th>
                                <th>Employee Post</th>
                                <th>Wing / Dept</th>
                                <th>Employee (At Time)</th>
                                <th>Manager Group</th>
                                <th>Manager Post</th>
                                <th>Wing / Dept</th>
                                <th>Manager (At Time)</th>
                                <th>Assigned Date</th>
                                <th>Unassigned Date</th>
                                <th>Duration</th>
                                <th>Unassigned By</th>
                                <th>Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($historicalManagerAssignments as $assignment)
                            <tr>
                                <td>
                                    <span class="badge bg-secondary">{{ $assignment->group->name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $assignment->employeePost->user ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ $assignment->employeeWing->name ?? 'N/A' }} / 
                                        {{ $assignment->employeeDepartment->name ?? 'N/A' }}
                                    </small>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $assignment->employee->name ?? 'N/A' }}</strong>
                                        <br>
                                        <small class="text-muted">({{ $assignment->employee->employee->employee_id ?? 'N/A' }})</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $assignment->managerGroup->name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-warning">{{ $assignment->managerPost->user ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        {{ $assignment->managerWing->name ?? 'N/A' }} / 
                                        {{ $assignment->managerDepartment->name ?? 'N/A' }}
                                    </small>
                                </td>
                                <td>
                                    <div>
                                        <strong>{{ $assignment->manager->name ?? 'N/A' }}</strong>
                                        <br>
                                        <small class="text-muted">({{ $assignment->manager->employee->employee_id ?? 'N/A' }})</small>
                                    </div>
                                </td>
                                <td>
                                    <i class="fas fa-calendar-plus text-success me-1"></i>
                                    {{ $assignment->created_at->format('M d, Y') }}
                                    <br>
                                    <small class="text-muted">{{ $assignment->created_at->format('h:i A') }}</small>
                                </td>
                                <td>
                                    <i class="fas fa-calendar-minus text-danger me-1"></i>
                                    {{ $assignment->unassigned_at->format('M d, Y') }}
                                    <br>
                                    <small class="text-muted">{{ $assignment->unassigned_at->format('h:i A') }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-warning text-dark">
                                        {{ $assignment->getDurationInDays() }} days
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-danger rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <i class="fas fa-user-times text-white"></i>
                                        </div>
                                        <div>
                                            <strong>{{ $assignment->unassignedBy->name ?? 'N/A' }}</strong>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($assignment->unassign_reason)
                                        <span class="text-muted" title="{{ $assignment->unassign_reason }}">
                                            {{ Str::limit($assignment->unassign_reason, 50) }}
                                        </span>
                                    @else
                                        <span class="text-muted">No reason provided</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <p class="text-muted mb-0">
                            Showing {{ $historicalManagerAssignments->firstItem() }} to {{ $historicalManagerAssignments->lastItem() }} 
                            of {{ $historicalManagerAssignments->total() }} results
                        </p>
                    </div>
                    <div>
                        {{ $historicalManagerAssignments->appends(request()->query())->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-history fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Historical Manager Assignments Found</h5>
                    <p class="text-muted">No manager assignments match your current filter criteria.</p>
                    <a href="{{ route('manager_assignment.history') }}" class="btn btn-outline-primary">
                        <i class="fas fa-refresh me-2"></i>Clear Filters
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .avatar-sm {
        width: 32px;
        height: 32px;
        font-size: 14px;
    }
    
    .table th {
        border-top: none;
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .badge {
        font-size: 0.75rem;
    }
    
    .card {
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        border: 1px solid #e3e6f0;
    }
    
    .card-header {
        background-color: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
    }
    
    .btn-group .btn {
        border-radius: 0.35rem;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.02);
    }
</style>
@endsection

