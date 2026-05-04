@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Leave Chain</h1>
            <p class="text-muted mb-0">Manage leave approval chain by location</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Leave Chain Configuration</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('hr.leave.chain') }}" class="mb-4" id="leaveChainForm">
                <div class="row">
                    <div class="col-md-4">
                        <label for="location_id" class="form-label">Location <span class="text-danger">*</span></label>
                        <select class="form-select" id="location_id" name="location_id" required>
                            <option value="">Select Location</option>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}" {{ $selectedLocation == $location->id ? 'selected' : '' }}>
                                    {{ $location->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-1"></i> Load Chain
                        </button>
                    </div>
                </div>
            </form>

            @if($selectedLocation)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Employee</th>
                                @if($isManager || $isHR)
                                    <th>Recommendation</th>
                                @endif
                                @if($isLocationHeadForLocation || $isHR)
                                    <th>Location Head Forwarding</th>
                                @endif
                                @if($isHR)
                                    <th>HR Approval</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @if($employees->count() > 0)
                                @foreach($employees as $assignment)
                                    @php
                                        $user = $assignment->employee;
                                        $employee = $user->employee ?? null;
                                        $employeeName = $employee ? $employee->name : $user->name;
                                        $employeeId = $employee ? $employee->id : null;
                                        $employeeLeaves = $employeeId ? ($leaveApplicationsByEmployee[$employeeId] ?? collect()) : collect();
                                        $managers = $assignment->managers ?? collect();
                                        $managerNames = $managers->pluck('name')->filter()->unique()->implode(', ');
                                    @endphp
                                    
                                    @if($employeeLeaves->count() > 0)
                                        @foreach($employeeLeaves as $leave)
                                            @php
                                                $leavesData = collect([$leave])->map(function($l) use ($leaveTypes) {
                                                    return [
                                                        'start_date' => $l->start_date->format('M d, Y'),
                                                        'end_date' => $l->end_date->format('M d, Y'),
                                                        'days' => $l->total_days,
                                                        'leave_type' => $l->leave_type,
                                                        'leave_type_label' => $leaveTypes[$l->leave_type] ?? ucfirst($l->leave_type),
                                                        'reason' => $l->reason ?? '',
                                                        'applied_on' => $l->created_at->format('M d, Y h:i A'),
                                                        'status' => $l->status
                                                    ];
                                                })->values()->toArray();
                                            @endphp
                                            <tr>
                                                <td>
                                                    <a href="javascript:void(0);" 
                                                       class="employee-link text-primary fw-bold" 
                                                       data-bs-toggle="modal" 
                                                       data-bs-target="#leaveDetailsModal"
                                                       data-employee-id="{{ $employeeId }}"
                                                       data-employee-name="{{ htmlspecialchars($employeeName, ENT_QUOTES, 'UTF-8') }}"
                                                       data-leaves='{{ json_encode($leavesData) }}'
                                                       style="cursor: pointer; text-decoration: underline;">
                                                        {{ $employeeName }}
                                                        <i class="fas fa-info-circle ms-1"></i>
                                                    </a>
                                                    @if($employee && $employee->employee_id)
                                                        <br><small class="text-muted">{{ $employee->employee_id }}</small>
                                                    @endif
                                                    <br><small class="text-info">{{ $leave->start_date->format('M d') }} - {{ $leave->end_date->format('M d, Y') }}</small>
                                                </td>
                                                @if($isManager || $isHR)
                                                <td>
                                                    @if($leave->recommendation_status === 'pending')
                                                        <span class="badge bg-warning">Pending</span>
                                                        @if($managerNames)
                                                            <br><small class="text-muted mt-1 d-block">
                                                                <i class="fas fa-user-tie me-1"></i>Manager: {{ $managerNames }}
                                                            </small>
                                                        @else
                                                            <br><small class="text-muted mt-1 d-block">
                                                                <i class="fas fa-user-tie me-1"></i>No manager assigned
                                                            </small>
                                                        @endif
                                                    @elseif($leave->recommendation_status === 'approved')
                                                        <span class="badge bg-success">Approved</span>
                                                        @if($leave->recommendationBy)
                                                            <br><small class="text-muted mt-1 d-block">
                                                                By: {{ $leave->recommendationBy->name }}
                                                                @if($leave->recommendation_at)
                                                                    <br>{{ $leave->recommendation_at->format('M d, Y h:i A') }}
                                                                @endif
                                                            </small>
                                                        @endif
                                                    @elseif($leave->recommendation_status === 'rejected')
                                                        <span class="badge bg-danger">Rejected</span>
                                                        @if($leave->recommendationBy)
                                                            <br><small class="text-muted mt-1 d-block">
                                                                By: {{ $leave->recommendationBy->name }}
                                                                @if($leave->recommendation_at)
                                                                    <br>{{ $leave->recommendation_at->format('M d, Y h:i A') }}
                                                                @endif
                                                            </small>
                                                        @endif
                                                    @endif
                                                </td>
                                                @endif
                                                @if($isLocationHeadForLocation || $isHR)
                                                <td>
                                                    @if($leave->location_head_forwarding_status === 'pending')
                                                        <span class="badge bg-warning">Pending</span>
                                                        @if(isset($locationHeadInfo) && $locationHeadInfo)
                                                            <br><small class="text-muted mt-1 d-block">
                                                                <i class="fas fa-user-shield me-1"></i>Location Head: {{ $locationHeadInfo->location_head_name }}
                                                            </small>
                                                        @else
                                                            <br><small class="text-muted mt-1 d-block">
                                                                <i class="fas fa-user-shield me-1"></i>No location head assigned
                                                            </small>
                                                        @endif
                                                    @elseif($leave->location_head_forwarding_status === 'forwarded')
                                                        <span class="badge bg-primary">Forwarded</span>
                                                        @if($leave->locationHeadForwardedBy)
                                                            <br><small class="text-muted mt-1 d-block">
                                                                By: {{ $leave->locationHeadForwardedBy->name }}
                                                                @if($leave->location_head_forwarded_at)
                                                                    <br>{{ $leave->location_head_forwarded_at->format('M d, Y h:i A') }}
                                                                @endif
                                                            </small>
                                                        @endif
                                                    @elseif($leave->location_head_forwarding_status === 'not_forwarded')
                                                        <span class="badge bg-secondary">Not Forwarded</span>
                                                        @if($leave->locationHeadForwardedBy)
                                                            <br><small class="text-muted mt-1 d-block">
                                                                By: {{ $leave->locationHeadForwardedBy->name }}
                                                                @if($leave->location_head_forwarded_at)
                                                                    <br>{{ $leave->location_head_forwarded_at->format('M d, Y h:i A') }}
                                                                @endif
                                                            </small>
                                                        @endif
                                                    @endif
                                                </td>
                                                @endif
                                                @if($isHR)
                                                <td>
                                                    @if($leave->hr_approval_status === 'pending')
                                                        <span class="badge bg-warning">Pending</span>
                                                        @if(isset($hrEmployees) && $hrEmployees->count() > 0)
                                                            <br><small class="text-muted mt-1 d-block">
                                                                <i class="fas fa-user-tie me-1"></i>HR: {{ $hrEmployees->pluck('name')->filter()->unique()->implode(', ') }}
                                                            </small>
                                                        @else
                                                            <br><small class="text-muted mt-1 d-block">
                                                                <i class="fas fa-user-tie me-1"></i>No HR assigned
                                                            </small>
                                                        @endif
                                                    @elseif($leave->hr_approval_status === 'approved')
                                                        <span class="badge bg-success">Approved</span>
                                                        @if($leave->hrApprovedBy)
                                                            <br><small class="text-muted mt-1 d-block">
                                                                By: {{ $leave->hrApprovedBy->name }}
                                                                @if($leave->hr_approved_at)
                                                                    <br>{{ $leave->hr_approved_at->format('M d, Y h:i A') }}
                                                                @endif
                                                            </small>
                                                        @endif
                                                    @elseif($leave->hr_approval_status === 'rejected')
                                                        <span class="badge bg-danger">Rejected</span>
                                                        @if($leave->hrApprovedBy)
                                                            <br><small class="text-muted mt-1 d-block">
                                                                By: {{ $leave->hrApprovedBy->name }}
                                                                @if($leave->hr_approved_at)
                                                                    <br>{{ $leave->hr_approved_at->format('M d, Y h:i A') }}
                                                                @endif
                                                            </small>
                                                        @endif
                                                    @endif
                                                </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td>
                                                {{ $employeeName }}
                                                @if($employee && $employee->employee_id)
                                                    <br><small class="text-muted">{{ $employee->employee_id }}</small>
                                                @endif
                                            </td>
                                            <td colspan="{{ ($isManager || $isHR ? 1 : 0) + ($isLocationHeadForLocation || $isHR ? 1 : 0) + ($isHR ? 1 : 0) + 1 }}" class="text-center text-muted">No pending leaves</td>
                                        </tr>
                                    @endif
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="{{ ($isManager || $isHR ? 1 : 0) + ($isLocationHeadForLocation || $isHR ? 1 : 0) + ($isHR ? 1 : 0) + 1 }}" class="text-center text-muted">
                                        No employees with pending leaves found for this location.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>Please select a location to view and manage the leave chain.
                </div>
            @endif
        </div>
    </div>

    <!-- Leave Details Modal -->
    <div class="modal fade" id="leaveDetailsModal" tabindex="-1" aria-labelledby="leaveDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="leaveDetailsModalLabel">Leave Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6 id="modalEmployeeName" class="mb-3"></h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Days</th>
                                    <th>Leave Type</th>
                                    <th>Reason</th>
                                    <th>Applied On</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="leaveDetailsTableBody">
                                <!-- Leave details will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle employee name click to show leave details
    document.querySelectorAll('.employee-link').forEach(function(link) {
        link.addEventListener('click', function() {
            const employeeName = this.getAttribute('data-employee-name');
            const leavesJson = this.getAttribute('data-leaves');
            
            document.getElementById('modalEmployeeName').textContent = 'Leave Details for ' + employeeName;
            
            let leaves = [];
            try {
                leaves = JSON.parse(leavesJson) || [];
                console.log('Parsed leaves:', leaves); // Debug log
            } catch (e) {
                console.error('Error parsing leave data:', e);
                console.error('Raw JSON:', leavesJson); // Debug log
            }
            
            const tbody = document.getElementById('leaveDetailsTableBody');
            tbody.innerHTML = '';
            
            if (!leaves || leaves.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">No leave applications found.</td></tr>';
            } else {
                leaves.forEach(function(leave) {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${leave.start_date || '-'}</td>
                        <td>${leave.end_date || '-'}</td>
                        <td><strong>${leave.days || 0}</strong> day(s)</td>
                        <td><span class="badge bg-info">${leave.leave_type_label || leave.leave_type || '-'}</span></td>
                        <td>${leave.reason || '-'}</td>
                        <td>${leave.applied_on || '-'}</td>
                        <td><span class="badge bg-warning">Pending</span></td>
                    `;
                    tbody.appendChild(row);
                });
            }
        });
    });

});
</script>
@endsection

