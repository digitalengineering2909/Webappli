@extends('layouts.app')

@section('content')
<div class="container-xl px-4 mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Assignment History</h1>
            <p class="text-muted">View and filter historical employee assignments</p>
        </div>
        <a href="{{ route('assignment.index') }}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i>Back to Active Assignments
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
                <form method="GET" action="{{ route('assignment.history') }}" id="filterForm">
                    <div class="row g-3">
                        <!-- Search -->
                        <div class="col-md-3">
                            <label class="form-label">Search</label>
                            <input type="text" class="form-control" name="search" value="{{ $filters['search'] }}" 
                                   placeholder="Employee, Post, or Location">
                        </div>

                        <!-- Group Filter -->
                        <div class="col-md-3">
                            <label class="form-label">Group</label>
                            <select name="group_id" class="form-control">
                                <option value="">All Groups</option>
                                @foreach($groups as $group)
                                    <option value="{{ $group->group_id }}" {{ $filters['group_id'] == $group->group_id ? 'selected' : '' }}>
                                        {{ $group->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Post Filter -->
                        <div class="col-md-3">
                            <label class="form-label">Post</label>
                            <select name="post_id" class="form-control">
                                <option value="">All Posts</option>
                                @foreach($posts as $post)
                                    <option value="{{ $post->id }}" {{ $filters['post_id'] == $post->id ? 'selected' : '' }}>
                                        {{ $post->user }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Location Filter -->
                        <div class="col-md-3">
                            <label class="form-label">Location</label>
                            <select name="location_id" class="form-control">
                                <option value="">All Locations</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}" {{ $filters['location_id'] == $location->id ? 'selected' : '' }}>
                                        {{ $location->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Employee Filter -->
                        <div class="col-md-3">
                            <label class="form-label">Employee</label>
                            <select name="employee_id" class="form-control">
                                <option value="">All Employees</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ $filters['employee_id'] == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->employee->employee_id ?? 'N/A' }})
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
                            <a href="{{ route('assignment.history') }}" class="btn btn-outline-secondary">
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
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $historicalAssignments->total() }}</h4>
                            <p class="mb-0">Total Records</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-history fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $historicalAssignments->count() }}</h4>
                            <p class="mb-0">Current Page</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-list fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $users->count() }}</h4>
                            <p class="mb-0">Total Employees</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4 class="mb-0">{{ $posts->count() }}</h4>
                            <p class="mb-0">Total Posts</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-briefcase fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Historical Assignments Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-history me-2"></i>Historical Assignments
                @if($filters['search'] || $filters['group_id'] || $filters['post_id'] || $filters['location_id'] || $filters['employee_id'] || $filters['date_from'] || $filters['date_to'])
                    <span class="badge bg-primary ms-2">Filtered Results</span>
                @endif
            </h5>
        </div>
        <div class="card-body">
            @if($historicalAssignments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Employee</th>
                                <th>Post</th>
                                <th>Group</th>
                                <th>Location</th>
                                <th>Manager Info</th>
                                <th>Assigned Date</th>
                                <th>Unassigned Date</th>
                                <th>Duration</th>
                                <th>Unassigned By</th>
                                <th>Reason</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($historicalAssignments as $assignment)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <i class="fas fa-user text-white"></i>
                                        </div>
                                        <div>
                                            <strong>{{ $assignment->employee->name ?? 'N/A' }}</strong>
                                            <br>
                                            <small class="text-muted">ID: {{ $assignment->employee->employee->employee_id ?? 'N/A' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $assignment->post->user ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $assignment->group->name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $assignment->location->name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    @php
                                        // Get only manager assignments that were actually active during this assignment period
                                        // Filter out orphaned records (those with cleanup reason)
                                        $managerAssignments = $assignment->managerAssignments->filter(function($ma) use ($assignment) {
                                            // Exclude cleanup/orphaned records
                                            if ($ma->unassign_reason && str_contains($ma->unassign_reason, 'Cleanup')) {
                                                return false;
                                            }
                                            if ($ma->unassign_reason && str_contains($ma->unassign_reason, 'No active assignment')) {
                                                return false;
                                            }
                                            if ($ma->unassign_reason && str_contains($ma->unassign_reason, 'Automated cleanup')) {
                                                return false;
                                            }
                                            
                                            // Only show manager assignments that were created during this assignment's lifetime
                                            // and not unassigned before this assignment was unassigned
                                            if ($ma->created_at > $assignment->unassigned_at) {
                                                return false; // Created after assignment was unassigned
                                            }
                                            
                                            // If manager assignment was unassigned before this assignment, don't show
                                            if ($ma->unassigned_at && $ma->unassigned_at < $assignment->created_at) {
                                                return false; // Unassigned before assignment was created
                                            }
                                            
                                            return true; // Valid manager assignment
                                        });
                                    @endphp
                                    
                                    @if($managerAssignments->count() > 0)
                                        @foreach($managerAssignments as $managerAssignment)
                                            <div class="mb-1">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-warning rounded-circle d-flex align-items-center justify-content-center me-2">
                                                        <i class="fas fa-user-tie text-white"></i>
                                                    </div>
                                                    <div>
                                                        <strong>{{ $managerAssignment->manager->name ?? 'N/A' }}</strong>
                                                        <br>
                                                        <small class="text-muted">
                                                            Manager Group: {{ $managerAssignment->managerGroup->name ?? 'N/A' }}
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <span class="text-muted">No Manager Assigned</span>
                                    @endif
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
                                            {{ Str::limit($assignment->unassign_reason, 30) }}
                                        </span>
                                    @else
                                        <span class="text-muted">No reason provided</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-info" 
                                                onclick="showAssignmentDetails({{ $assignment->id }})"
                                                title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-primary" 
                                                onclick="reassignEmployee({{ $assignment->id }})"
                                                title="Reassign">
                                            <i class="fas fa-redo"></i>
                                        </button>
                                    </div>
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
                            Showing {{ $historicalAssignments->firstItem() }} to {{ $historicalAssignments->lastItem() }} 
                            of {{ $historicalAssignments->total() }} results
                        </p>
                    </div>
                    <div>
                        {{ $historicalAssignments->appends(request()->query())->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-history fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Historical Assignments Found</h5>
                    <p class="text-muted">No assignments match your current filter criteria.</p>
                    <a href="{{ route('assignment.history') }}" class="btn btn-outline-primary">
                        <i class="fas fa-refresh me-2"></i>Clear Filters
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Assignment Details Modal -->
<div class="modal fade" id="assignmentDetailsModal" tabindex="-1" aria-labelledby="assignmentDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignmentDetailsModalLabel">Assignment Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="assignmentDetailsContent">
                <!-- Content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Reassign Modal -->
<div class="modal fade" id="reassignModal" tabindex="-1" aria-labelledby="reassignModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reassignModalLabel">Reassign Employee</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="reassignForm" method="POST" action="{{ route('assignment.store') }}">
                @csrf
                <div class="modal-body">
                    <p>This will create a new assignment for the employee. Are you sure?</p>
                    <input type="hidden" id="reassign_employee_id" name="employee_id">
                    <input type="hidden" id="reassign_post_id" name="post_id">
                    <input type="hidden" id="reassign_group_id" name="group_id">
                    <input type="hidden" id="reassign_location_id" name="location_id">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Reassign Employee</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function showAssignmentDetails(assignmentId) {
        // This would typically make an AJAX call to get assignment details
        $('#assignmentDetailsContent').html('<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Loading...</div>');
        $('#assignmentDetailsModal').modal('show');
        
        // For now, show a placeholder
        setTimeout(function() {
            $('#assignmentDetailsContent').html(`
                <div class="row">
                    <div class="col-md-6">
                        <h6>Assignment Information</h6>
                        <p><strong>Employee:</strong> <span id="detail-employee"></span></p>
                        <p><strong>Post:</strong> <span id="detail-post"></span></p>
                        <p><strong>Group:</strong> <span id="detail-group"></span></p>
                        <p><strong>Location:</strong> <span id="detail-location"></span></p>
                    </div>
                    <div class="col-md-6">
                        <h6>Timeline</h6>
                        <p><strong>Assigned:</strong> <span id="detail-assigned"></span></p>
                        <p><strong>Unassigned:</strong> <span id="detail-unassigned"></span></p>
                        <p><strong>Duration:</strong> <span id="detail-duration"></span></p>
                        <p><strong>Unassigned By:</strong> <span id="detail-unassigned-by"></span></p>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <h6>Reason for Unassigning</h6>
                        <p id="detail-reason" class="text-muted"></p>
                    </div>
                </div>
            `);
        }, 500);
    }

    function reassignEmployee(assignmentId) {
        // This would typically make an AJAX call to get assignment data
        $('#reassignModal').modal('show');
    }

    // Auto-submit form on filter change
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        const filterInputs = filterForm.querySelectorAll('select, input[type="date"]');
        
        filterInputs.forEach(input => {
            input.addEventListener('change', function() {
                filterForm.submit();
            });
        });
    });
</script>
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
