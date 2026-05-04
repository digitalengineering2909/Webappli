@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-file-invoice-dollar me-2"></i>Multi-Level Approval Dashboard
            </h1>
            <p class="text-muted mb-0">Consolidated approval workflow for high-value GST and NON GST requests</p>
        </div>
        <a href="{{ route('employee.portal.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Back to Portal
        </a>
    </div>

    {{-- Status Messages --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filter Buttons --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-light py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-primary">
                <i class="fas fa-filter me-2"></i>Filter by Status
            </h6>
            <div class="btn-group" role="group">
                <a href="{{ route('purchase-request.approve-non-gst', ['status' => 'all']) }}" 
                   class="btn btn-sm {{ request('status') == 'all' ? 'btn-primary' : 'btn-outline-primary' }}">
                    All
                </a>
                <a href="{{ route('purchase-request.approve-non-gst', ['status' => 'pending_location_head']) }}" 
                   class="btn btn-sm {{ request('status') == 'pending_location_head' ? 'btn-warning' : 'btn-outline-warning' }}">
                    Pending LH
                </a>
                <a href="{{ route('purchase-request.approve-non-gst', ['status' => 'pending_hr']) }}" 
                   class="btn btn-sm {{ request('status') == 'pending_hr' ? 'btn-info' : 'btn-outline-info' }}">
                    Pending HR
                </a>
                <a href="{{ route('purchase-request.approve-non-gst', ['status' => 'pending_director']) }}" 
                   class="btn btn-sm {{ request('status') == 'pending_director' ? 'btn-success' : 'btn-outline-success' }}">
                    Pending Director
                </a>
            </div>
        </div>
    </div>

    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-warning bg-opacity-10">
                <div class="card-body text-center">
                    <div class="text-warning fw-bold small mb-1">Pending Location Head</div>
                    <div class="h3 fw-bold text-dark mb-0">{{ $stats['pending_location_head'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-info bg-opacity-10">
                <div class="card-body text-center">
                    <div class="text-info fw-bold small mb-1">Pending HR</div>
                    <div class="h3 fw-bold text-dark mb-0">{{ $stats['pending_hr'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-success bg-opacity-10">
                <div class="card-body text-center">
                    <div class="text-success fw-bold small mb-1">Pending Director</div>
                    <div class="h3 fw-bold text-dark mb-0">{{ $stats['pending_director'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm bg-primary bg-opacity-10">
                <div class="card-body text-center">
                    <div class="text-primary fw-bold small mb-1">Completed</div>
                    <div class="h3 fw-bold text-dark mb-0">{{ $stats['completed'] }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Approval Table --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            @if($requests->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>Employee</th>
                                <th>Date</th>
                                <th>Project / Client</th>
                                <th>Amount</th>
                                <th>Description</th>
                                <th>Attachment</th>
                                @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('hr'))
                                    <th>Location Head</th>
                                @endif
                                @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('hr'))
                                    <th>HR Manager</th>
                                @endif
                                @if(auth()->user()->isAdmin())
                                    <th>Director</th>
                                @endif
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($requests as $req)
                                @php
                                    // Admin can approve as Location Head from any location
                                    // HR Manager and Location Heads can only approve from their assigned locations
                                    $canApproveAsLH = auth()->user()->isAdmin() || ($isLocationHead && in_array($req->location_id, $locationHeadLocationIds));
                                    
                                    // Admin and HR Manager can approve as HR Manager
                                    $canApproveAsHR = auth()->user()->isAdmin() || auth()->user()->hasPermission('hr');
                                    
                                    $canApproveAsDirector = auth()->user()->isAdmin(); // Only Admin can approve as Director
                                    
                                    $rowClass = '';
                                    if($req->status === 'pending') $rowClass = 'table-warning';
                                    elseif($req->status === 'approved') $rowClass = 'table-success';
                                    elseif($req->status === 'rejected') $rowClass = 'table-danger';
                                @endphp
                                <tr class="{{ $rowClass }}">
                                    <td class="ps-4">
                                        <span class="badge bg-primary">#{{ $req->id }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ $req->employee->name ?? 'N/A' }}</strong>
                                        <div class="text-muted small">{{ $req->employee->employee_id ?? '' }}</div>
                                        <small class="text-muted">{{ $req->location->name ?? '' }}</small>
                                    </td>
                                    <td>{{ $req->request_date->format('d M Y') }}</td>
                                    <td>
                                        <div class="fw-bold">{{ $req->project_name }}</div>
                                        <small class="text-muted">{{ $req->client_name }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-dark">₹{{ number_format($req->amount, 2) }}</span>
                                    </td>
                                    <td>
                                        <span class="text-muted small" title="{{ $req->description }}">
                                            {{ Str::limit($req->description, 50) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($req->attachment)
                                            @if($req->attachment_type === 'pdf')
                                                <a href="{{ asset('storage/' . $req->attachment) }}" target="_blank"
                                                   class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-file-pdf"></i>
                                                </a>
                                            @else
                                                <a href="{{ asset('storage/' . $req->attachment) }}" target="_blank"
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-image"></i>View
                                                </a>
                                            @endif
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>

                                    {{-- Location Head Approval Column --}}
                                    @if($isLocationHead || $isHRManager || auth()->user()->isAdmin())
                                    <td>
                                        @if($req->location_head_approval_status === 'pending')
                                            @if($canApproveAsLH)
                                                <button type="button" class="btn btn-sm btn-warning" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#locationHeadModal{{ $req->id }}">
                                                    <i class="fas fa-clock me-1"></i>Pending
                                                </button>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        @elseif($req->location_head_approval_status === 'approved')
                                            <span class="badge bg-success">Approved</span>
                                            @if($req->locationHeadApprover)
                                                <br><small class="text-muted">{{ $req->locationHeadApprover->name }}</small>
                                                @if($req->location_head_approved_at)
                                                    <br><small class="text-muted">{{ $req->location_head_approved_at->format('d M Y h:i A') }}</small>
                                                @endif
                                            @endif
                                        @elseif(is_null($req->location_head_approval_status) && $req->status === 'rejected' && ($req->hr_approval_status === 'rejected' || $req->director_approval_status === 'rejected'))
                                            {{-- LH approved but was overruled by HR/Director rejection --}}
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times-circle me-1"></i>Overruled
                                            </span>
                                            @if($req->hr_approval_status === 'rejected' && $req->hrApprover)
                                                <br><small class="text-danger"><strong>By HR:</strong> {{ $req->hrApprover->name }}</small>
                                                @if($req->hr_notes)
                                                    <br><small class="text-muted"><em>{{ Str::limit($req->hr_notes, 40) }}</em></small>
                                                @endif
                                            @elseif($req->director_approval_status === 'rejected' && $req->directorApprover)
                                                <br><small class="text-danger"><strong>By Director:</strong> {{ $req->directorApprover->name }}</small>
                                                @if($req->director_notes)
                                                    <br><small class="text-muted"><em>{{ Str::limit($req->director_notes, 40) }}</em></small>
                                                @endif
                                            @endif
                                        @elseif($req->location_head_approval_status === 'rejected')
                                            @if($req->is_editable && $req->status === 'rejected')
                                                <span class="badge bg-info">
                                                    <i class="fas fa-edit me-1"></i>Requested by Employee
                                                </span>
                                            @else
                                                <span class="badge bg-danger">Rejected</span>
                                            @endif
                                            @if($req->locationHeadApprover)
                                                <br><small class="{{ $req->is_editable && $req->status === 'rejected' ? 'text-info' : 'text-danger' }}"><strong>{{ $req->is_editable && $req->status === 'rejected' ? 'Requested by:' : 'Rejected by:' }}</strong> {{ $req->locationHeadApprover->name }}</small>
                                                @if($req->location_head_approved_at)
                                                    <br><small class="text-muted">{{ $req->location_head_approved_at->format('d M Y h:i A') }}</small>
                                                @endif
                                            @endif
                                            @if($req->location_head_notes)
                                                <br><small class="text-muted"><em>{{ Str::limit($req->location_head_notes, 50) }}</em></small>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary">N/A</span>
                                        @endif
                                    </td>
                                    @endif

                                    {{-- HR Approval Column --}}
                                    @if($isHRManager || auth()->user()->isAdmin())
                                    <td>
                                        @if($req->hr_approval_status === 'pending')
                                            @if($req->location_head_approval_status !== 'approved' && !is_null($req->location_head_approval_status))
                                                <span class="badge bg-secondary">Waiting LH</span>
                                                <br><small class="text-muted small">After LH approves</small>
                                            @elseif($canApproveAsHR)
                                                <button type="button" class="btn btn-sm btn-info" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#hrModal{{ $req->id }}">
                                                    <i class="fas fa-clock me-1"></i>Pending
                                                </button>
                                            @else
                                                <span class="badge bg-info">Pending</span>
                                            @endif
                                        @elseif($req->hr_approval_status === 'approved')
                                            @if($req->status === 'rejected' && $req->director_approval_status === 'rejected')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-times-circle me-1"></i>Overruled
                                                </span>
                                                @if($req->directorApprover)
                                                    <br><small class="text-danger"><strong>By Director:</strong> {{ $req->directorApprover->name }}</small>
                                                    @if($req->director_notes)
                                                        <br><small class="text-muted"><em>{{ Str::limit($req->director_notes, 40) }}</em></small>
                                                    @endif
                                                @endif
                                            @else
                                                <span class="badge bg-success">Approved</span>
                                                @if($req->hrApprover)
                                                    <br><small class="text-muted">{{ $req->hrApprover->name }}</small>
                                                    @if($req->hr_approved_at)
                                                        <br><small class="text-muted">{{ $req->hr_approved_at->format('d M Y h:i A') }}</small>
                                                    @endif
                                                @endif
                                            @endif
                                        @elseif($req->hr_approval_status === 'rejected')
                                            @if($req->is_editable && $req->status === 'rejected')
                                                <span class="badge bg-info">
                                                    <i class="fas fa-edit me-1"></i>Requested by Employee
                                                </span>
                                            @else
                                                <span class="badge bg-danger">Rejected</span>
                                            @endif
                                            @if($req->hrApprover)
                                                <br><small class="{{ $req->is_editable && $req->status === 'rejected' ? 'text-info' : 'text-danger' }}"><strong>{{ $req->is_editable && $req->status === 'rejected' ? 'Requested by:' : 'Rejected by:' }}</strong> {{ $req->hrApprover->name }}</small>
                                                @if($req->hr_approved_at)
                                                    <br><small class="text-muted">{{ $req->hr_approved_at->format('d M Y h:i A') }}</small>
                                                @endif
                                            @endif
                                            @if($req->hr_notes)
                                                <br><small class="text-muted"><em>{{ Str::limit($req->hr_notes, 50) }}</em></small>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary">N/A</span>
                                        @endif
                                    </td>
                                    @endif

                                    {{-- Director Approval Column --}}
                                    @if(auth()->user()->isAdmin())
                                    <td>
                                        @if($req->director_approval_status === 'pending')
                                            @if($req->hr_approval_status !== 'approved' && $req->location_head_approval_status !== 'approved')
                                                <span class="badge bg-secondary">Waiting</span>
                                                <br><small class="text-muted small">After LH & HR approve</small>
                                            @elseif($canApproveAsDirector)
                                                <button type="button" class="btn btn-sm btn-primary" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#directorModal{{ $req->id }}">
                                                    <i class="fas fa-clock me-1"></i>Pending
                                                </button>
                                            @else
                                                <span class="badge bg-primary">Pending</span>
                                            @endif
                                        @elseif($req->director_approval_status === 'approved')
                                            <span class="badge bg-success">Approved</span>
                                            @if($req->directorApprover)
                                                <br><small class="text-muted">{{ $req->directorApprover->name }}</small>
                                                @if($req->director_approved_at)
                                                    <br><small class="text-muted">{{ $req->director_approved_at->format('d M Y h:i A') }}</small>
                                                @endif
                                            @endif
                                        @elseif($req->director_approval_status === 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                            @if($req->directorApprover)
                                                <br><small class="text-danger"><strong>By:</strong> {{ $req->directorApprover->name }}</small>
                                            @endif
                                            @if($req->director_notes)
                                                <br><small class="text-muted"><em>{{ Str::limit($req->director_notes, 40) }}</em></small>
                                            @endif
                                        @endif
                                    </td>
                                    @endif

                                    {{-- Status Column --}}
                                    <td>
                                        @if($req->status === 'pending')
                                            @if($req->director_approval_status === 'approved')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle me-1"></i>Approved
                                                </span>
                                            @elseif($req->hr_approval_status === 'approved')
                                                <span class="badge bg-info">
                                                    <i class="fas fa-hourglass-half me-1"></i>With Director
                                                </span>
                                            @elseif($req->location_head_approval_status === 'approved')
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-hourglass-start me-1"></i>With HR
                                                </span>
                                            @else
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-hourglass-start me-1"></i>With LH
                                                </span>
                                            @endif
                                        @elseif($req->status === 'approved')
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i>Final Approved
                                            </span>
                                        @elseif($req->status === 'rejected')
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times-circle me-1"></i>Rejected
                                            </span>
                                        @endif
                                    </td>
                                </tr>

                                {{-- Location Head Modal --}}
                                @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('hr'))
                                <div class="modal fade" id="locationHeadModal{{ $req->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-warning">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-user-tie me-2"></i>Location Head Approval
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="{{ route('purchase-request.location-head-approve', $req->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-body">
                                                    <input type="hidden" name="location_head_approval_status" value="approved">
                                                    
                                                    <div class="alert alert-light border">
                                                        <strong>Request #{{ $req->id }}</strong><br>
                                                        <strong>Employee:</strong> {{ $req->employee->name }}<br>
                                                        <strong>Amount:</strong> ₹{{ number_format($req->amount, 2) }}<br>
                                                        <strong>Project:</strong> {{ $req->project_name }}
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Approval Notes (Optional)</label>
                                                        <textarea name="location_head_notes" class="form-control" rows="3" placeholder="Add any comments..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="fas fa-check me-1"></i>Approve
                                                    </button>
                                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectLHModal{{ $req->id }}">
                                                        <i class="fas fa-times me-1"></i>Reject
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                {{-- Reject LH Modal --}}
                                <div class="modal fade" id="rejectLHModal{{ $req->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-times-circle me-2"></i>Reject Request
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="{{ route('purchase-request.location-head-approve', $req->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="location_head_approval_status" value="rejected">
                                                <div class="modal-body">
                                                    <div class="alert alert-danger">
                                                        <strong>Warning:</strong> This will reject the purchase request.
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Rejection Reason <span class="text-danger">*</span></label>
                                                        <textarea name="location_head_notes" class="form-control" rows="3" required placeholder="Please provide a reason for rejection..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-danger">
                                                        <i class="fas fa-times me-1"></i>Confirm Rejection
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                {{-- HR Modal --}}
                                @if(auth()->user()->isAdmin() || auth()->user()->hasPermission('hr'))
                                <div class="modal fade" id="hrModal{{ $req->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-info text-white">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-user-tie me-2"></i>HR Manager Approval
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="{{ route('purchase-request.hr-approve', $req->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="hr_approval_status" value="approved">
                                                
                                                <div class="modal-body">
                                                    <div class="alert alert-light border">
                                                        <strong>Request #{{ $req->id }}</strong><br>
                                                        <strong>Employee:</strong> {{ $req->employee->name }}<br>
                                                        <strong>Amount:</strong> ₹{{ number_format($req->amount, 2) }}<br>
                                                        <strong>Project:</strong> {{ $req->project_name }}
                                                        
                                                        @if($req->location_head_approval_status === 'approved' && $req->locationHeadApprover)
                                                            <hr class="my-2">
                                                            <small class="text-success">
                                                                <strong>Approved by LH:</strong> {{ $req->locationHeadApprover->name }}
                                                                @if($req->location_head_approved_at)
                                                                    <br>{{ $req->location_head_approved_at->format('d M Y h:i A') }}
                                                                @endif
                                                            </small>
                                                        @endif
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Approval Notes (Optional)</label>
                                                        <textarea name="hr_notes" class="form-control" rows="3" placeholder="Add any comments..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="fas fa-check me-1"></i>Approve
                                                    </button>
                                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectHRModal{{ $req->id }}">
                                                        <i class="fas fa-times me-1"></i>Reject
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                {{-- Reject HR Modal --}}
                                <div class="modal fade" id="rejectHRModal{{ $req->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-times-circle me-2"></i>Reject Request
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="{{ route('purchase-request.hr-approve', $req->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="hr_approval_status" value="rejected">
                                                <div class="modal-body">
                                                    <div class="alert alert-danger">
                                                        <strong>Warning:</strong> This will reject the purchase request.
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Rejection Reason <span class="text-danger">*</span></label>
                                                        <textarea name="hr_notes" class="form-control" rows="3" required placeholder="Please provide a reason for rejection..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-danger">
                                                        <i class="fas fa-times me-1"></i>Confirm Rejection
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                {{-- Director Modal --}}
                                @if(auth()->user()->isAdmin())
                                <div class="modal fade" id="directorModal{{ $req->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary text-white">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-user-tie me-2"></i>Director Approval
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="{{ route('purchase-request.director-approve', $req->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="director_approval_status" value="approved">
                                                
                                                <div class="modal-body">
                                                    <div class="alert alert-light border">
                                                        <strong>Request #{{ $req->id }}</strong><br>
                                                        <strong>Employee:</strong> {{ $req->employee->name }}<br>
                                                        <strong>Amount:</strong> ₹{{ number_format($req->amount, 2) }}<br>
                                                        <strong>Project:</strong> {{ $req->project_name }}
                                                        
                                                        @if($req->location_head_approval_status === 'approved' && $req->locationHeadApprover)
                                                            <hr class="my-2">
                                                            <small class="text-success">
                                                                <strong>LH Approved:</strong> {{ $req->locationHeadApprover->name }}
                                                                @if($req->location_head_approved_at)
                                                                    <br>{{ $req->location_head_approved_at->format('d M Y h:i A') }}
                                                                @endif
                                                            </small>
                                                        @endif
                                                        
                                                        @if($req->hr_approval_status === 'approved' && $req->hrApprover)
                                                            <hr class="my-2">
                                                            <small class="text-success">
                                                                <strong>HR Approved:</strong> {{ $req->hrApprover->name }}
                                                                @if($req->hr_approved_at)
                                                                    <br>{{ $req->hr_approved_at->format('d M Y h:i A') }}
                                                                @endif
                                                            </small>
                                                        @endif
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Approval Notes (Optional)</label>
                                                        <textarea name="director_notes" class="form-control" rows="3" placeholder="Add any comments..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="fas fa-check me-1"></i>Approve
                                                    </button>
                                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectDirectorModal{{ $req->id }}">
                                                        <i class="fas fa-times me-1"></i>Reject
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                {{-- Reject Director Modal --}}
                                <div class="modal fade" id="rejectDirectorModal{{ $req->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-times-circle me-2"></i>Reject Request
                                                </h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="{{ route('purchase-request.director-approve', $req->id) }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="director_approval_status" value="rejected">
                                                <div class="modal-body">
                                                    <div class="alert alert-danger">
                                                        <strong>Warning:</strong> This will reject the purchase request.
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Rejection Reason <span class="text-danger">*</span></label>
                                                        <textarea name="director_notes" class="form-control" rows="3" required placeholder="Please provide a reason for rejection..."></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-danger">
                                                        <i class="fas fa-times me-1"></i>Confirm Rejection
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endif

                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                                        <p class="text-muted">No requests pending approval.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($requests->hasPages())
                <div class="card-footer bg-white py-3">
                    {{ $requests->links() }}
                </div>
                @endif
                
            @else
                <div class="text-center py-5">
                    <i class="fas fa-check-circle fa-3x text-success mb-3 d-block"></i>
                    <h5 class="text-muted">All caught up!</h5>
                    <p class="text-muted">No requests requiring approval at the moment.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
