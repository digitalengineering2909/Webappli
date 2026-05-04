@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Attendance Approval</h1>
            <p class="text-muted mb-0">Approve or reject daily attendance records</p>
        </div>
        <a href="{{ route('hr.attendance.daily') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Attendance
        </a>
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
        <div class="card-body">
            <form class="row g-3 mb-3" method="GET" action="{{ route('hr.attendance.approval') }}">
                <div class="col-auto">
                    <label class="form-label mb-0 fw-semibold">Select Date</label>
                    <input type="date" name="date" class="form-control" value="{{ $date->format('Y-m-d') }}">
                </div>
                <div class="col-auto d-flex align-items-end">
                    <button class="btn btn-primary"><i class="fas fa-filter me-1"></i> Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Employee</th>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Duration / Leave Type</th>
                            <th>Remarks</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $attendance)
                            @php
                                $start = $attendance->start_time ? Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time, 'Asia/Kolkata') : null;
                                $end = $attendance->end_time ? Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time, 'Asia/Kolkata') : null;
                                $duration = $start && $end ? $start->diff($end) : null;
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $attendance->employee->name ?? 'N/A' }}</strong>
                                    <div class="text-muted small">{{ $attendance->employee->employee_id ?? '' }}</div>
                                </td>
                                <td>{{ $attendance->date->format('M d, Y') }}</td>
                                <td>
                                    @if($attendance->is_leave)
                                        <span class="badge bg-warning">
                                            <i class="fas fa-calendar-times me-1"></i> Leave
                                        </span>
                                    @else
                                        <span class="badge bg-info">
                                            <i class="fas fa-clock me-1"></i> Present
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($attendance->is_leave)
                                        <span class="text-muted">—</span>
                                    @elseif($attendance->start_time)
                                        {{ Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time, 'Asia/Kolkata')->format('h:i A') }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($attendance->is_leave)
                                        <span class="text-muted">—</span>
                                    @elseif($attendance->end_time)
                                        {{ Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time, 'Asia/Kolkata')->format('h:i A') }}
                                    @elseif($attendance->start_time)
                                        <span class="badge bg-warning">
                                            <i class="fas fa-exclamation-triangle me-1"></i> Missing
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($attendance->is_leave)
                                        <span class="badge bg-secondary">
                                            {{ $leaveTypes[$attendance->leave_type] ?? ucfirst($attendance->leave_type ?? 'N/A') }}
                                        </span>
                                    @elseif($duration)
                                        {{ sprintf('%02d:%02d:%02d', $duration->h, $duration->i, $duration->s) }}
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($attendance->remarks)
                                        <span class="text-muted small" title="{{ $attendance->remarks }}">
                                            {{ Str::limit($attendance->remarks, 30) }}
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $attendance->status === 'approved' ? 'success' : ($attendance->status === 'rejected' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($attendance->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($attendance->status === 'pending')
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#approveModal{{ $attendance->id }}">
                                                <i class="fas fa-check me-1"></i> Approve
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $attendance->id }}">
                                                <i class="fas fa-times me-1"></i> Reject
                                            </button>
                                        </div>
                                    @else
                                        <span class="text-muted small">
                                            @if($attendance->approver)
                                                Approved by: {{ $attendance->approver->name }}
                                            @endif
                                        </span>
                                    @endif
                                </td>
                            </tr>

                            <!-- Approve Modal -->
                            <div class="modal fade" id="approveModal{{ $attendance->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('hr.attendance.approve', $attendance) }}" method="POST" class="attendance-approve-form">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Approve Attendance</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Are you sure you want to approve 
                                                    @if($attendance->is_leave)
                                                        <strong>leave</strong> for
                                                    @else
                                                        <strong>attendance</strong> for
                                                    @endif
                                                    <strong>{{ $attendance->employee->name }}</strong>?
                                                </p>
                                                @if($attendance->is_leave)
                                                    <div class="alert alert-info mb-3">
                                                        <strong>Leave Type:</strong> {{ $leaveTypes[$attendance->leave_type] ?? ucfirst($attendance->leave_type ?? 'N/A') }}<br>
                                                        <strong>Date:</strong> {{ $attendance->date->format('M d, Y') }}<br>
                                                        @if($attendance->remarks)
                                                            <strong>Employee Remarks:</strong> {{ $attendance->remarks }}
                                                        @endif
                                                    </div>
                                                @else
                                                    @if($attendance->start_time && $attendance->end_time)
                                                        <div class="alert alert-info mb-3">
                                                            <strong>Start Time:</strong> {{ Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time, 'Asia/Kolkata')->format('h:i A') }}<br>
                                                            <strong>End Time:</strong> {{ Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time, 'Asia/Kolkata')->format('h:i A') }}<br>
                                                            @if($duration)
                                                                <strong>Duration:</strong> {{ sprintf('%02d:%02d:%02d', $duration->h, $duration->i, $duration->s) }}
                                                            @endif
                                                        </div>
                                                    @elseif($attendance->start_time && !$attendance->end_time)
                                                        <div class="alert alert-warning mb-3">
                                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                                            <strong>Incomplete Attendance:</strong> Start time recorded but end time is missing.<br>
                                                            <strong>Start Time:</strong> {{ Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time, 'Asia/Kolkata')->format('h:i A') }}<br>
                                                            <small class="text-muted">Please enter the end time below to complete this attendance record.</small>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="endTime{{ $attendance->id }}" class="form-label">
                                                                <strong>End Time</strong> <span class="text-danger">*</span>
                                                            </label>
                                                            <input type="time" 
                                                                   class="form-control" 
                                                                   id="endTime{{ $attendance->id }}" 
                                                                   name="end_time" 
                                                                   value="{{ old('end_time', $attendance->end_time ? Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time)->format('H:i') : '') }}"
                                                                   data-start-time="{{ $attendance->start_time }}"
                                                                   required>
                                                            <small class="text-muted">Enter the time when attendance should be stopped (must be after start time)</small>
                                                        </div>
                                                    @endif
                                                @endif
                                                <div class="mb-3">
                                                    <label for="approveRemarks{{ $attendance->id }}" class="form-label">Remarks (Optional)</label>
                                                    <textarea class="form-control" id="approveRemarks{{ $attendance->id }}" name="remarks" rows="3" placeholder="Add any additional remarks..."></textarea>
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

                            <!-- Reject Modal -->
                            <div class="modal fade" id="rejectModal{{ $attendance->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('hr.attendance.reject', $attendance) }}" method="POST" class="attendance-reject-form">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Reject Attendance</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Are you sure you want to reject 
                                                    @if($attendance->is_leave)
                                                        <strong>leave</strong> for
                                                    @else
                                                        <strong>attendance</strong> for
                                                    @endif
                                                    <strong>{{ $attendance->employee->name }}</strong>?
                                                </p>
                                                @if($attendance->is_leave)
                                                    <div class="alert alert-warning mb-3">
                                                        <strong>Leave Type:</strong> {{ $leaveTypes[$attendance->leave_type] ?? ucfirst($attendance->leave_type ?? 'N/A') }}<br>
                                                        <strong>Date:</strong> {{ $attendance->date->format('M d, Y') }}<br>
                                                        @if($attendance->remarks)
                                                            <strong>Employee Remarks:</strong> {{ $attendance->remarks }}
                                                        @endif
                                                    </div>
                                                @else
                                                    @if($attendance->start_time && $attendance->end_time)
                                                        <div class="alert alert-warning mb-3">
                                                            <strong>Start Time:</strong> {{ Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->start_time, 'Asia/Kolkata')->format('h:i A') }}<br>
                                                            <strong>End Time:</strong> {{ Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $attendance->end_time, 'Asia/Kolkata')->format('h:i A') }}
                                                        </div>
                                                    @endif
                                                @endif
                                                <div class="mb-3">
                                                    <label for="rejectRemarks{{ $attendance->id }}" class="form-label">Rejection Reason (Required)</label>
                                                    <textarea class="form-control" id="rejectRemarks{{ $attendance->id }}" name="remarks" rows="3" required placeholder="Please provide a reason for rejection..."></textarea>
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
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">No attendance records found for this date.</td>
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
    // Confirmation for Modal Approve buttons
    document.querySelectorAll('.confirm-modal-approve-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            const form = this.closest('form');
            const formType = form.className;
            
            // Validate end_time if present
            const endTimeInput = form.querySelector('input[name="end_time"]');
            if (endTimeInput && endTimeInput.required) {
                const endTime = endTimeInput.value;
                if (!endTime) {
                    e.preventDefault();
                    alert('Please enter the end time.');
                    endTimeInput.focus();
                    return false;
                }
                
                // Validate end_time is after start_time
                const startTime = endTimeInput.getAttribute('data-start-time');
                if (startTime) {
                    // Convert start_time (H:i:s) to H:i format for comparison
                    const startTime24 = startTime.substring(0, 5); // Get HH:mm from HH:mm:ss
                    
                    if (endTime <= startTime24) {
                        e.preventDefault();
                        alert('End time must be after start time (' + startTime24 + ').');
                        endTimeInput.focus();
                        return false;
                    }
                }
            }
            
            let message = 'Are you sure you want to approve this attendance?';
            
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
            let message = 'Are you sure you want to reject this attendance?';
            
            if (!confirm(message)) {
                e.preventDefault();
                return false;
            }
        });
    });
});
</script>
@endsection

