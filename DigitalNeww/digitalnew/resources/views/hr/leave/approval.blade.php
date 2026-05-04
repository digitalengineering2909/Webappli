@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Leave Approval</h1>
            <p class="text-muted mb-0">Approve or reject leave applications and emergency leaves</p>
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

    <!-- Leave Applications Section -->
    <div class="card shadow mt-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-calendar-times me-2"></i> Leave Applications</h5>
            <div class="btn-group" role="group" aria-label="Status filter">
                <a href="{{ route('hr.leave.approval', ['status' => 'all']) }}" 
                   class="btn btn-sm {{ $statusFilter === 'all' ? 'btn-primary' : 'btn-outline-primary' }}">
                    All
                </a>
                <a href="{{ route('hr.leave.approval', ['status' => 'pending']) }}" 
                   class="btn btn-sm {{ $statusFilter === 'pending' ? 'btn-warning' : 'btn-outline-warning' }}">
                    Pending
                </a>
                <a href="{{ route('hr.leave.approval', ['status' => 'approved']) }}" 
                   class="btn btn-sm {{ $statusFilter === 'approved' ? 'btn-success' : 'btn-outline-success' }}">
                    Approved
                </a>
                <a href="{{ route('hr.leave.approval', ['status' => 'rejected']) }}" 
                   class="btn btn-sm {{ $statusFilter === 'rejected' ? 'btn-danger' : 'btn-outline-danger' }}">
                    Rejected
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Employee</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Days</th>
                            <th>Leave Type(s)</th>
                            <th>Category</th>
                            <th>Reason</th>
                            <th>Applied On</th>
                            @if($isManager || $isHR || $isAdmin)
                                <th>Recommendation</th>
                            @endif
                            @if($isHR || $isAdmin || $isLocationHead)
                                <th>Location Head Forwarding</th>
                            @endif
                            @if($isHR || $isAdmin)
                                <th>HR Approval</th>
                            @endif
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allLeaves ?? [] as $leave)
                            <tr class="{{ $leave->status === 'pending' ? 'table-warning' : ($leave->status === 'approved' ? 'table-success' : (($leave->status === 'rejected' && $leave->is_editable && ($leave->location_head_forwarding_status === 'not_forwarded' || $leave->recommendation_status === 'rejected')) ? 'table-info' : ($leave->status === 'rejected' ? 'table-danger' : ''))) }}">
                                <td>
                                    <strong>{{ $leave->employee->name ?? 'N/A' }}</strong>
                                    <div class="text-muted small">{{ $leave->employee->employee_id ?? '' }}</div>
                                </td>
                                <td>{{ $leave->start_date->format('M d, Y') }}</td>
                                <td>{{ $leave->end_date->format('M d, Y') }}</td>
                                <td><strong>{{ $leave->total_days }}</strong></td>
                                <td>
                                    @if(isset($leave->leaveTypesData) && $leave->leaveTypesData->isNotEmpty())
                                        @foreach($leave->leaveTypesData as $leaveTypeData)
                                            <span class="badge bg-secondary me-1 mb-1">
                                                {{ $leaveTypeData->short_name }} ({{ $leaveTypeData->days }} days)
                                            </span>
                                        @endforeach
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ $leaveTypesMap[$leave->leave_type] ?? ucfirst($leave->leave_type) }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($leave->leave_category === 'extension')
                                        <span class="badge bg-success">
                                            <i class="fas fa-calendar-plus me-1"></i>Extension
                                        </span>
                                        @if($leave->parentLeave)
                                            <br><small class="text-muted">Parent: {{ $leave->parentLeave->start_date->format('M d') }} - {{ $leave->parentLeave->end_date->format('M d, Y') }}</small>
                                        @endif
                                    @elseif($leave->leave_category === 'early_return')
                                        <span class="badge bg-info">
                                            <i class="fas fa-calendar-minus me-1"></i>Early Return
                                        </span>
                                        @if($leave->parentLeave)
                                            <br><small class="text-muted">Parent: {{ $leave->parentLeave->start_date->format('M d') }} - {{ $leave->parentLeave->end_date->format('M d, Y') }}</small>
                                        @endif
                                    @else
                                        <span class="badge bg-primary">Regular</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-muted small" title="{{ $leave->reason }}">
                                        {{ Str::limit($leave->reason, 50) }}
                                    </span>
                                </td>
                                <td>{{ $leave->created_at->format('M d, Y') }}</td>
                                @if($isManager || $isHR || $isAdmin)
                                <td>
                                    @if($leave->recommendation_status === 'pending')
                                        @if(($leave->isCurrentUserManager ?? false) || $isHR || $isAdmin)
                                            @if($leave->status === 'pending')
                                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#recommendActionModal{{ $leave->id }}">
                                                    <i class="fas fa-clock me-1"></i>Pending
                                                </button>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        @else
                                            <span class="badge bg-warning">Pending</span>
                                        @endif
                                    @elseif($leave->recommendation_status === 'approved')
                                        @if($leave->is_editable && ($leave->location_head_forwarding_status === 'not_forwarded' || $leave->hr_approval_status === 'rejected'))
                                            <span class="badge bg-info">
                                                <i class="fas fa-edit me-1"></i>Leave Amendment Request
                                            </span>
                                        @else
                                            <span class="badge bg-success">Approved</span>
                                        @endif
                                        @if($leave->recommendationBy)
                                            <br><small class="text-muted">{{ $leave->recommendationBy->name }}</small>
                                            @if($leave->recommendation_at)
                                                <br><small class="text-muted">{{ $leave->recommendation_at->format('M d, Y h:i A') }}</small>
                                            @endif
                                        @endif
                                    @elseif($leave->recommendation_status === 'rejected')
                                        @if($leave->is_editable)
                                            <span class="badge bg-info">
                                                <i class="fas fa-edit me-1"></i>Leave Amendment Request
                                            </span>
                                        @else
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                        @if($leave->recommendationBy)
                                            <br><small class="{{ $leave->is_editable ? 'text-info' : 'text-danger' }}"><strong>{{ $leave->is_editable ? 'Requested by:' : 'Rejected by:' }}</strong> {{ $leave->recommendationBy->name }}</small>
                                            @if($leave->recommendation_at)
                                                <br><small class="text-muted">{{ $leave->recommendation_at->format('M d, Y h:i A') }}</small>
                                            @endif
                                        @endif
                                        @if($leave->rejection_reason)
                                            <br><small class="text-muted"><em>{{ Str::limit($leave->rejection_reason, 50) }}</em></small>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary">N/A</span>
                                    @endif
                                </td>
                                @endif
                                @if($isHR || $isAdmin || $isLocationHead)
                                <td>
                                    @if($leave->location_head_forwarding_status === 'pending')
                                        @if(($leave->isCurrentUserLocationHead ?? false) || $isHR || $isAdmin)
                                            @if($leave->recommendation_status === 'approved')
                                                @if($leave->status === 'pending')
                                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#forwardActionModal{{ $leave->id }}">
                                                        <i class="fas fa-clock me-1"></i>Pending
                                                    </button>
                                                @else
                                                    <span class="badge bg-warning">Pending</span>
                                                @endif
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                                <br><small class="text-muted small">Waiting for recommendation</small>
                                            @endif
                                        @else
                                            <span class="badge bg-warning">Pending</span>
                                            @if($leave->recommendation_status !== 'approved')
                                                <br><small class="text-muted small">Waiting for recommendation</small>
                                            @endif
                                        @endif
                                    @elseif($leave->location_head_forwarding_status === 'forwarded')
                                        @if($leave->is_editable && $leave->hr_approval_status === 'rejected')
                                            <span class="badge bg-info">
                                                <i class="fas fa-edit me-1"></i>Leave Amendment Request
                                            </span>
                                        @else
                                            <span class="badge bg-primary">Forwarded</span>
                                        @endif
                                        @if($leave->locationHeadForwardedBy)
                                            <br><small class="text-muted">{{ $leave->locationHeadForwardedBy->name }}</small>
                                            @if($leave->location_head_forwarded_at)
                                                <br><small class="text-muted">{{ $leave->location_head_forwarded_at->format('M d, Y h:i A') }}</small>
                                            @endif
                                        @endif
                                    @elseif($leave->location_head_forwarding_status === 'not_forwarded')
                                        @if($leave->is_editable)
                                            <span class="badge bg-info">
                                                <i class="fas fa-edit me-1"></i>Leave Amendment Request
                                            </span>
                                        @else
                                            <span class="badge bg-danger">Not Forwarded (Rejected)</span>
                                        @endif
                                        @if($leave->locationHeadForwardedBy)
                                            <br><small class="{{ $leave->is_editable ? 'text-info' : 'text-danger' }}"><strong>{{ $leave->is_editable ? 'Requested by:' : 'Rejected by:' }}</strong> {{ $leave->locationHeadForwardedBy->name }}</small>
                                            @if($leave->location_head_forwarded_at)
                                                <br><small class="text-muted">{{ $leave->location_head_forwarded_at->format('M d, Y h:i A') }}</small>
                                            @endif
                                        @endif
                                        @if($leave->rejection_reason)
                                            <br><small class="text-muted"><em>{{ Str::limit($leave->rejection_reason, 50) }}</em></small>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary">N/A</span>
                                    @endif
                                </td>
                                @endif
                                @if($isHR || $isAdmin)
                                <td>
                                    @if($leave->hr_approval_status === 'pending')
                                        @if($leave->location_head_forwarding_status === 'forwarded')
                                            @if($leave->status === 'pending')
                                                <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#hrActionModal{{ $leave->id }}">
                                                    <i class="fas fa-clock me-1"></i>Pending
                                                </button>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        @else
                                            <span class="badge bg-warning">Pending</span>
                                            @if($leave->location_head_forwarding_status !== 'forwarded')
                                                <br><small class="text-muted small">Waiting for forwarding</small>
                                            @endif
                                        @endif
                                    @elseif($leave->hr_approval_status === 'approved')
                                        <span class="badge bg-success">Approved</span>
                                        @if($leave->hrApprovedBy)
                                            <br><small class="text-muted">{{ $leave->hrApprovedBy->name }}</small>
                                            @if($leave->hr_approved_at)
                                                <br><small class="text-muted">{{ $leave->hr_approved_at->format('M d, Y h:i A') }}</small>
                                            @endif
                                        @endif
                                    @elseif($leave->hr_approval_status === 'rejected')
                                        @if($leave->is_editable)
                                            <span class="badge bg-info">
                                                <i class="fas fa-edit me-1"></i>Leave Amendment Request
                                            </span>
                                        @else
                                            <span class="badge bg-danger">Rejected</span>
                                        @endif
                                        @if($leave->hrApprovedBy)
                                            <br><small class="{{ $leave->is_editable ? 'text-info' : 'text-danger' }}"><strong>{{ $leave->is_editable ? 'Requested by:' : 'Rejected by:' }}</strong> {{ $leave->hrApprovedBy->name }}</small>
                                            @if($leave->hr_approved_at)
                                                <br><small class="text-muted">{{ $leave->hr_approved_at->format('M d, Y h:i A') }}</small>
                                            @endif
                                        @endif
                                        @if($leave->rejection_reason)
                                            <br><small class="text-muted"><em>{{ Str::limit($leave->rejection_reason, 50) }}</em></small>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary">N/A</span>
                                    @endif
                                </td>
                                @endif
                                <td>
                                    @if($leave->status === 'rejected' && $leave->is_editable && ($leave->location_head_forwarding_status === 'not_forwarded' || $leave->recommendation_status === 'rejected'))
                                        <span class="badge bg-info">
                                            <i class="fas fa-edit me-1"></i>Leave Amendment Request
                                        </span>
                                    @else
                                        <span class="badge bg-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($leave->status) }}
                                        </span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Recommendation Action Modal (Approve/Reject) -->
                            <div class="modal fade" id="recommendActionModal{{ $leave->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Leave Recommendation Action</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="alert alert-info mb-3">
                                                <strong>Employee:</strong> {{ $leave->employee->name ?? 'N/A' }}<br>
                                                <strong>Period:</strong> {{ $leave->start_date->format('M d, Y') }} to {{ $leave->end_date->format('M d, Y') }}<br>
                                                <strong>Total Days:</strong> {{ $leave->total_days }} days<br>
                                                <strong>Reason:</strong> {{ $leave->reason }}
                                            </div>
                                            
                                            <div class="d-grid gap-2">
                                                <!-- Approve Form -->
                                                <form action="{{ route('hr.leave.recommend', $leave) }}" method="POST" class="recommend-approve-form" id="recommendApproveForm{{ $leave->id }}">
                                                    @csrf
                                                    <input type="hidden" name="recommendation_status" value="approved">
                                                    <button type="submit" class="btn btn-success w-100 confirm-approve-btn" data-status="approved" data-leave-id="{{ $leave->id }}">
                                                        <i class="fas fa-check me-2"></i>Approve Recommendation
                                                    </button>
                                                </form>
                                                
                                                <!-- Reject Form -->
                                                <form action="{{ route('hr.leave.recommend', $leave) }}" method="POST" class="recommend-reject-form" id="recommendRejectForm{{ $leave->id }}">
                                                    @csrf
                                                    <input type="hidden" name="recommendation_status" value="rejected">
                                                    
                                                    <div class="card border-danger mt-3">
                                                        <div class="card-header bg-danger text-white">
                                                            <h6 class="mb-0">Reject Leave Recommendation</h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Rejection Type <span class="text-danger">*</span></label>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="rejection_type" id="recommendRejectionEditable{{ $leave->id }}" value="editable" checked>
                                                                    <label class="form-check-label" for="recommendRejectionEditable{{ $leave->id }}">
                                                                        <strong>Editable</strong> - User can edit and reapply this leave application
                                                                    </label>
                                                                </div>
                                                                <div class="form-check mt-2">
                                                                    <input class="form-check-input" type="radio" name="rejection_type" id="recommendRejectionNotEditable{{ $leave->id }}" value="not_editable">
                                                                    <label class="form-check-label" for="recommendRejectionNotEditable{{ $leave->id }}">
                                                                        <strong>Not Editable</strong> - Permanently rejected, user must apply new leave
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                                                                <textarea class="form-control" name="rejection_reason" rows="3" required placeholder="Please provide a reason for rejection..."></textarea>
                                                            </div>
                                                            
                                                            <button type="submit" class="btn btn-danger w-100 confirm-modal-reject-btn">
                                                                <i class="fas fa-times me-2"></i>Reject Recommendation
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Location Head Forwarding Action Modal (Forward/Not Forward) -->
                            @if($isHR || $isAdmin || ($isLocationHead && ($leave->isCurrentUserLocationHead ?? false)))
                            <div class="modal fade" id="forwardActionModal{{ $leave->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Location Head Forwarding Action</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="alert alert-info mb-3">
                                                <strong>Employee:</strong> {{ $leave->employee->name ?? 'N/A' }}<br>
                                                <strong>Period:</strong> {{ $leave->start_date->format('M d, Y') }} to {{ $leave->end_date->format('M d, Y') }}<br>
                                                <strong>Total Days:</strong> {{ $leave->total_days }} days<br>
                                                <strong>Reason:</strong> {{ $leave->reason }}
                                            </div>
                                            
                                            <div class="d-grid gap-2">
                                                <!-- Forward Form -->
                                                <form action="{{ route('hr.leave.forward', $leave) }}" method="POST" class="forward-form" id="forwardForm{{ $leave->id }}">
                                                    @csrf
                                                    <input type="hidden" name="location_head_forwarding_status" value="forwarded">
                                                    <button type="submit" class="btn btn-primary w-100 confirm-forward-btn" data-status="forwarded" data-leave-id="{{ $leave->id }}">
                                                        <i class="fas fa-forward me-2"></i>Forward to HR
                                                    </button>
                                                </form>
                                                
                                                <!-- Not Forward Form -->
                                                <form action="{{ route('hr.leave.forward', $leave) }}" method="POST" class="not-forward-form" id="notForwardForm{{ $leave->id }}">
                                                    @csrf
                                                    <input type="hidden" name="location_head_forwarding_status" value="not_forwarded">
                                                    
                                                    <div class="card border-danger mt-3">
                                                        <div class="card-header bg-danger text-white">
                                                            <h6 class="mb-0">Not Forward Leave Application</h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Rejection Type <span class="text-danger">*</span></label>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="rejection_type" id="forwardRejectionEditable{{ $leave->id }}" value="editable" checked>
                                                                    <label class="form-check-label" for="forwardRejectionEditable{{ $leave->id }}">
                                                                        <strong>Editable</strong> - User can edit and reapply this leave application
                                                                    </label>
                                                                </div>
                                                                <div class="form-check mt-2">
                                                                    <input class="form-check-input" type="radio" name="rejection_type" id="forwardRejectionNotEditable{{ $leave->id }}" value="not_editable">
                                                                    <label class="form-check-label" for="forwardRejectionNotEditable{{ $leave->id }}">
                                                                        <strong>Not Editable</strong> - Permanently rejected, user must apply new leave
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                                                                <textarea class="form-control" name="rejection_reason" rows="3" required placeholder="Please provide a reason for not forwarding..."></textarea>
                                                            </div>
                                                            
                                                            <button type="submit" class="btn btn-danger w-100 confirm-modal-reject-btn">
                                                                <i class="fas fa-times me-2"></i>Not Forward
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif

                            <!-- HR Action Modal (Approve/Reject) -->
                            @if($isHR || $isAdmin)
                            <div class="modal fade" id="hrActionModal{{ $leave->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Leave Application Action</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="alert alert-info mb-3">
                                                <strong>Employee:</strong> {{ $leave->employee->name ?? 'N/A' }}<br>
                                                <strong>Period:</strong> {{ $leave->start_date->format('M d, Y') }} to {{ $leave->end_date->format('M d, Y') }}<br>
                                                <strong>Total Days:</strong> {{ $leave->total_days }} days<br>
                                                <strong>Reason:</strong> {{ $leave->reason }}
                                            </div>
                                            
                                            <div class="d-grid gap-2">
                                                <!-- Approve Form -->
                                                <form action="{{ route('hr.leave.hr-approve', $leave) }}" method="POST" class="hr-approve-form" id="hrApproveForm{{ $leave->id }}">
                                                    @csrf
                                                    <input type="hidden" name="hr_approval_status" value="approved">
                                                    <button type="submit" class="btn btn-success w-100 confirm-hr-approve-btn">
                                                        <i class="fas fa-check me-2"></i>Approve Leave
                                                    </button>
                                                </form>
                                                
                                                <!-- Reject Form -->
                                                <form action="{{ route('hr.leave.hr-approve', $leave) }}" method="POST" class="hr-reject-form" id="hrRejectForm{{ $leave->id }}">
                                                    @csrf
                                                    <input type="hidden" name="hr_approval_status" value="rejected">
                                                    
                                                    <div class="card border-danger mt-3">
                                                        <div class="card-header bg-danger text-white">
                                                            <h6 class="mb-0">Reject Leave Application</h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Rejection Type <span class="text-danger">*</span></label>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="radio" name="rejection_type" id="rejectionEditable{{ $leave->id }}" value="editable" checked>
                                                                    <label class="form-check-label" for="rejectionEditable{{ $leave->id }}">
                                                                        <strong>Editable</strong> - User can edit and reapply this leave application
                                                                    </label>
                                                                </div>
                                                                <div class="form-check mt-2">
                                                                    <input class="form-check-input" type="radio" name="rejection_type" id="rejectionNotEditable{{ $leave->id }}" value="not_editable">
                                                                    <label class="form-check-label" for="rejectionNotEditable{{ $leave->id }}">
                                                                        <strong>Not Editable</strong> - Permanently rejected, user must apply new leave
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            
                                                            <div class="mb-3">
                                                                <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                                                                <textarea class="form-control" name="rejection_reason" rows="3" required placeholder="Please provide a reason for rejection..."></textarea>
                                                            </div>
                                                            
                                                            <button type="submit" class="btn btn-danger w-100 confirm-modal-reject-btn">
                                                                <i class="fas fa-times me-2"></i>Reject Leave
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @empty
                            <tr>
                                <td colspan="{{ 7 + (($isManager || $isHR || $isAdmin) ? 1 : 0) + (($isHR || $isAdmin) ? 1 : 0) + (($isHR || $isAdmin) ? 1 : 0) + 1 }}" class="text-center text-muted py-4">No pending leave applications found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Emergency Leaves Section -->
    <div class="card shadow mt-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i> Emergency Leaves</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Employee</th>
                            <th>Leave Date</th>
                            <th>Leave Type</th>
                            <th>Remarks</th>
                            <th>Applied On</th>
                            <th>Status</th>
                            @if($isHR || $isAdmin)
                                <th>Actions</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allEmergencyLeaves ?? [] as $emergencyLeave)
                            <tr class="{{ $emergencyLeave->status === 'pending' ? 'table-warning' : ($emergencyLeave->status === 'approved' ? 'table-success' : ($emergencyLeave->status === 'rejected' ? 'table-danger' : '')) }}">
                                <td>
                                    <strong>{{ $emergencyLeave->employee->name ?? 'N/A' }}</strong>
                                    <div class="text-muted small">{{ $emergencyLeave->employee->employee_id ?? '' }}</div>
                                </td>
                                <td>{{ $emergencyLeave->leave_date->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge bg-warning">
                                        {{ $leaveTypesMap[$emergencyLeave->leave_type] ?? ucfirst($emergencyLeave->leave_type) }}
                                    </span>
                                </td>
                                <td>
                                    @if($emergencyLeave->remarks)
                                        <span class="text-muted small" title="{{ $emergencyLeave->remarks }}">
                                            {{ Str::limit($emergencyLeave->remarks, 50) }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>{{ $emergencyLeave->created_at->format('M d, Y h:i A') }}</td>
                                <td>
                                    <span class="badge bg-{{ $emergencyLeave->status === 'approved' ? 'success' : ($emergencyLeave->status === 'rejected' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($emergencyLeave->status) }}
                                    </span>
                                </td>
                                @if($isHR || $isAdmin)
                                <td>
                                    @if($emergencyLeave->status === 'pending')
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#approveEmergencyLeaveModal{{ $emergencyLeave->id }}">
                                                <i class="fas fa-check me-1"></i> Approve
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectEmergencyLeaveModal{{ $emergencyLeave->id }}">
                                                <i class="fas fa-times me-1"></i> Reject
                                            </button>
                                        </div>
                                    @else
                                        <span class="text-muted small">
                                            @if($emergencyLeave->approver)
                                                {{ ucfirst($emergencyLeave->status) }} by: {{ $emergencyLeave->approver->name }}
                                                @if($emergencyLeave->approved_at)
                                                    <br>{{ $emergencyLeave->approved_at->format('M d, Y h:i A') }}
                                                @endif
                                            @endif
                                        </span>
                                    @endif
                                </td>
                                @endif
                            </tr>

                            <!-- Approve Emergency Leave Modal -->
                            @if($isHR || $isAdmin)
                            <div class="modal fade" id="approveEmergencyLeaveModal{{ $emergencyLeave->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('hr.attendance.approveEmergencyLeave', $emergencyLeave) }}" method="POST" class="emergency-approve-form">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Approve Emergency Leave</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Are you sure you want to approve <strong>emergency leave</strong> for <strong>{{ $emergencyLeave->employee->name }}</strong>?</p>
                                                <div class="alert alert-info mb-3">
                                                    <strong>Leave Type:</strong> {{ $leaveTypesMap[$emergencyLeave->leave_type] ?? ucfirst($emergencyLeave->leave_type) }}<br>
                                                    <strong>Date:</strong> {{ $emergencyLeave->leave_date->format('M d, Y') }}<br>
                                                    @if($emergencyLeave->remarks)
                                                        <strong>Employee Remarks:</strong> {{ $emergencyLeave->remarks }}
                                                    @endif
                                                </div>
                                                <div class="mb-3">
                                                    <label for="approveEmergencyRemarks{{ $emergencyLeave->id }}" class="form-label">Remarks (Optional)</label>
                                                    <textarea class="form-control" id="approveEmergencyRemarks{{ $emergencyLeave->id }}" name="remarks" rows="3" placeholder="Add any additional remarks..."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-success confirm-modal-approve-btn">Approve</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Reject Emergency Leave Modal -->
                            <div class="modal fade" id="rejectEmergencyLeaveModal{{ $emergencyLeave->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('hr.attendance.rejectEmergencyLeave', $emergencyLeave) }}" method="POST" class="emergency-reject-form">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Reject Emergency Leave</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Are you sure you want to reject <strong>emergency leave</strong> for <strong>{{ $emergencyLeave->employee->name }}</strong>?</p>
                                                <div class="alert alert-warning mb-3">
                                                    <strong>Leave Type:</strong> {{ $leaveTypesMap[$emergencyLeave->leave_type] ?? ucfirst($emergencyLeave->leave_type) }}<br>
                                                    <strong>Date:</strong> {{ $emergencyLeave->leave_date->format('M d, Y') }}<br>
                                                    @if($emergencyLeave->remarks)
                                                        <strong>Employee Remarks:</strong> {{ $emergencyLeave->remarks }}
                                                    @endif
                                                </div>
                                                <div class="mb-3">
                                                    <label for="rejectEmergencyRemarks{{ $emergencyLeave->id }}" class="form-label">Rejection Reason (Required)</label>
                                                    <textarea class="form-control" id="rejectEmergencyRemarks{{ $emergencyLeave->id }}" name="remarks" rows="3" required placeholder="Please provide a reason for rejection..."></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-danger confirm-modal-reject-btn">Reject</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif
                        @empty
                            <tr>
                                <td colspan="{{ ($isHR || $isAdmin) ? 7 : 6 }}" class="text-center text-muted py-4">No pending emergency leaves found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Confirmation for Leave Recommendation Approve (direct form submission)
    // Use event delegation to handle dynamically added buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('.confirm-approve-btn')) {
            const btn = e.target.closest('.confirm-approve-btn');
            e.preventDefault();
            e.stopPropagation();
            
            // Find the form - button should be inside form
            let form = btn.closest('form');
            
            // If not found, try to find by ID using data-leave-id
            if (!form) {
                const leaveId = btn.getAttribute('data-leave-id');
                if (leaveId) {
                    form = document.getElementById('recommendApproveForm' + leaveId);
                }
            }
            
            // If still not found, try to find by class
            if (!form) {
                const modal = btn.closest('.modal');
                if (modal) {
                    form = modal.querySelector('form.recommend-approve-form');
                }
            }
            
            if (!form) {
                console.error('Form not found for approve button', btn);
                alert('Error: Form not found. Please refresh the page and try again.');
                return false;
            }
            
            // Get employee name from modal
            const modal = btn.closest('.modal');
            let employeeName = 'this employee';
            if (modal) {
                const alertInfo = modal.querySelector('.alert-info');
                if (alertInfo) {
                    const employeeText = alertInfo.textContent;
                    const match = employeeText.match(/Employee:\s*([^\n]+)/);
                    if (match && match[1]) {
                        employeeName = match[1].trim();
                    }
                }
            }
            
            if (!confirm('Are you sure you want to approve leave recommendation for ' + employeeName + '?')) {
                return false;
            }
            
            form.submit();
            return false;
        }
    });

    // Confirmation for Location Head Forward
    // Use event delegation to handle dynamically added buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('.confirm-forward-btn')) {
            const btn = e.target.closest('.confirm-forward-btn');
            e.preventDefault();
            e.stopPropagation();
            
            // Find the form - button should be inside form
            let form = btn.closest('form');
            
            // If not found, try to find by ID using data-leave-id
            if (!form) {
                const leaveId = btn.getAttribute('data-leave-id');
                if (leaveId) {
                    form = document.getElementById('forwardForm' + leaveId);
                }
            }
            
            // If still not found, try to find by class
            if (!form) {
                const modal = btn.closest('.modal');
                if (modal) {
                    form = modal.querySelector('form.forward-form');
                }
            }
            
            if (!form) {
                console.error('Form not found for forward button', btn);
                alert('Error: Form not found. Please refresh the page and try again.');
                return false;
            }
            
            // Get employee name from modal
            const modal = btn.closest('.modal');
            let employeeName = 'this employee';
            if (modal) {
                const alertInfo = modal.querySelector('.alert-info');
                if (alertInfo) {
                    const employeeText = alertInfo.textContent;
                    const match = employeeText.match(/Employee:\s*([^\n]+)/);
                    if (match && match[1]) {
                        employeeName = match[1].trim();
                    }
                }
            }
            
            if (!confirm('Are you sure you want to forward leave application for ' + employeeName + '?')) {
                return false;
            }
            
            form.submit();
            return false;
        }
    });

    // Confirmation for HR Approve (direct form submission)
    // Use event delegation to handle dynamically added buttons
    document.addEventListener('click', function(e) {
        if (e.target.closest('.confirm-hr-approve-btn')) {
            const btn = e.target.closest('.confirm-hr-approve-btn');
            e.preventDefault();
            e.stopPropagation();
            
            // Find the form - button should be inside form
            let form = btn.closest('form');
            
            // If not found, try to find by class in modal
            if (!form) {
                const modal = btn.closest('.modal');
                if (modal) {
                    form = modal.querySelector('form.hr-approve-form');
                }
            }
            
            if (!form) {
                console.error('Form not found for HR approve button', btn);
                alert('Error: Form not found. Please refresh the page and try again.');
                return false;
            }
            
            // Get employee name from modal
            const modal = btn.closest('.modal');
            let employeeName = 'this employee';
            if (modal) {
                const alertInfo = modal.querySelector('.alert-info');
                if (alertInfo) {
                    const employeeText = alertInfo.textContent;
                    const match = employeeText.match(/Employee:\s*([^\n]+)/);
                    if (match && match[1]) {
                        employeeName = match[1].trim();
                    }
                }
            }
            
            if (!confirm('Are you sure you want to approve leave application for ' + employeeName + '?')) {
                return false;
            }
            
            form.submit();
            return false;
        }
    });

    // Confirmation for Modal Approve buttons
    document.querySelectorAll('.confirm-modal-approve-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            const form = this.closest('form');
            const formType = form.className;
            let message = 'Are you sure you want to approve?';
            
            if (formType.includes('emergency-approve-form')) {
                message = 'Are you sure you want to approve this emergency leave?';
            }
            
            if (!confirm(message)) {
                e.preventDefault();
                return false;
            }
        });
    });

    // Confirmation for Modal Reject buttons
    document.querySelectorAll('.confirm-modal-reject-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            const form = this.closest('form');
            const formType = form.className;
            let message = 'Are you sure you want to reject?';
            
            if (formType.includes('recommend-reject-form')) {
                message = 'Are you sure you want to reject this leave recommendation?';
            } else if (formType.includes('hr-reject-form')) {
                message = 'Are you sure you want to reject this leave application?';
            } else if (formType.includes('not-forward-form')) {
                message = 'Are you sure you want to not forward this leave application?';
            } else if (formType.includes('emergency-reject-form')) {
                message = 'Are you sure you want to reject this emergency leave?';
            }
            
            if (!confirm(message)) {
                e.preventDefault();
                return false;
            }
        });
    });
});
</script>
@endsection

