@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">
                <i class="fas fa-exclamation-triangle text-warning me-2"></i>Apply for Temporary Leave
            </h1>
            <p class="text-muted mb-0">Submit your single day emergency leave application</p>
        </div>
        <div>
            <a href="{{ route('hr.leave.apply') }}" class="btn btn-outline-primary me-2">
                <i class="fas fa-calendar-alt me-1"></i> Regular Leave
            </a>
            <a href="{{ route('hr.attendance.daily') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Main Form Section -->
        <div class="col-lg-8">
            <form action="{{ route('hr.leave.temporary.store') }}" method="POST" id="temporaryLeaveForm">
                @csrf
                
                <!-- Step 1: Employee Selection (for Admin/HR) -->
                @if($isAdminOrHR)
                <div class="card shadow-sm mb-4 border-0">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-user me-2"></i>Step 1: Select Employee
                        </h6>
                    </div>
                    <div class="card-body">
                        <label for="employee_id" class="form-label fw-bold">Employee <span class="text-danger">*</span></label>
                        <select name="employee_id" id="employee_id" class="form-select form-select-lg employee-select" required>
                            <option value="">Choose an employee...</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" {{ (old('employee_id', $selectedEmployee->id) == $emp->id) ? 'selected' : '' }}>
                                    {{ $emp->employee_id }} - {{ $emp->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                @else
                <input type="hidden" name="employee_id" value="{{ $selectedEmployee->id }}">
                @endif

                <!-- Step 2: Leave Date Selection -->
                <div class="card shadow-sm mb-4 border-0">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0">
                            <i class="fas fa-calendar-day me-2"></i>Step 2: Select Leave Date
                        </h6>
                    </div>
                    <div class="card-body">
                        <label for="temporary_leave_date" class="form-label fw-bold">
                            <i class="fas fa-calendar me-1 text-warning"></i>Leave Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" 
                               class="form-control form-control-lg @error('temporary_leave_date') is-invalid @enderror" 
                               id="temporary_leave_date" 
                               name="temporary_leave_date" 
                               value="{{ old('temporary_leave_date') }}" 
                               @if(!$isAdminOrHR) min="{{ \Carbon\Carbon::today('Asia/Kolkata')->format('Y-m-d') }}" @endif
                               required>
                        @error('temporary_leave_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="alert alert-warning mt-3 mb-0">
                            <i class="fas fa-clock me-2"></i>
                            <strong>Time Restriction:</strong> Can be applied 24 hours before the leave date until 7:00 AM on that day.
                        </div>
                        <div id="temporaryLeaveTimeRestriction" class="alert alert-danger mt-2" style="display: none;">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <span id="temporaryLeaveTimeMessage"></span>
                        </div>
                    </div>
                </div>

                <!-- Step 3: Leave Type Selection -->
                <div class="card shadow-sm mb-4 border-0">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0">
                            <i class="fas fa-tag me-2"></i>Step 3: Select Leave Type
                        </h6>
                    </div>
                    <div class="card-body">
                        <label for="temporary_leave_type" class="form-label fw-bold">Leave Type <span class="text-danger">*</span></label>
                        <select class="form-select form-select-lg @error('temporary_leave_type') is-invalid @enderror" 
                                id="temporary_leave_type" 
                                name="temporary_leave_type"
                                required>
                            <option value="">Choose a leave type...</option>
                            @foreach($leaveTypes as $leaveType)
                                <option value="{{ $leaveType->short_name }}" {{ old('temporary_leave_type') == $leaveType->short_name ? 'selected' : '' }}>
                                    {{ $leaveType->short_name }} - {{ $leaveType->full_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('temporary_leave_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="alert alert-info mt-3 mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            All leave types assigned to you are available for temporary leave.
                        </div>
                    </div>
                </div>

                <!-- Step 4: Reason -->
                <div class="card shadow-sm mb-4 border-0">
                    <div class="card-header bg-dark text-white">
                        <h6 class="mb-0">
                            <i class="fas fa-comment-alt me-2"></i>Step 4: Leave Reason
                        </h6>
                    </div>
                    <div class="card-body">
                        <label for="reason" class="form-label fw-bold">Reason for Leave <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('reason') is-invalid @enderror" 
                                  id="reason" 
                                  name="reason" 
                                  rows="4" 
                                  placeholder="Please provide a detailed reason for your temporary leave application..."
                                  required>{{ old('reason') }}</textarea>
                        @error('reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>Be specific and clear about your leave reason.
                        </small>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <button type="submit" class="btn btn-warning btn-lg w-100" id="submitTemporaryBtn">
                            <i class="fas fa-paper-plane me-2"></i>Submit Temporary Leave Application
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Sidebar: Recent Temporary Leave Applications -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0">
                        <i class="fas fa-history me-2"></i>Recent Temporary Leaves
                    </h6>
                </div>
                <div class="card-body p-0">
                    @if($myTemporaryLeaves->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($myTemporaryLeaves->take(5) as $tempLeave)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">
                                                <span class="badge bg-warning text-dark">Temporary</span>
                                                <span class="badge bg-{{ $tempLeave->status === 'approved' ? 'success' : ($tempLeave->status === 'rejected' ? 'danger' : 'warning') }}">
                                                    {{ ucfirst($tempLeave->status) }}
                                                </span>
                                            </h6>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($tempLeave->leave_date)->format('M d, Y') }}</small>
                                            <br>
                                            <small class="text-muted">{{ $tempLeave->leave_type }}</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-0">No temporary leave applications yet</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container {
        width: 100% !important;
    }
    .card-header {
        border-bottom: 2px solid rgba(0,0,0,0.1);
    }
    .form-control-lg, .form-select-lg {
        font-size: 1rem;
        padding: 0.75rem 1rem;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
// Initialize Select2 for employee dropdown
@if($isAdminOrHR)
$(document).ready(function() {
    $('#employee_id').select2({
        placeholder: 'Choose an employee...',
        allowClear: true,
        width: '100%',
    });
    
    $('#employee_id').on('change', function() {
        const employeeId = $(this).val();
        if (employeeId) {
            window.location.href = '{{ route("hr.leave.temporary") }}?employee_id=' + employeeId;
        }
    });
});
@endif

// Temporary leave date restrictions
function updateTemporaryLeaveRestrictions() {
    @if(!$isAdminOrHR)
    const temporaryDateInput = document.getElementById('temporary_leave_date');
    const restrictionDiv = document.getElementById('temporaryLeaveTimeRestriction');
    const messageSpan = document.getElementById('temporaryLeaveTimeMessage');
    
    if (!temporaryDateInput) return;
    
    temporaryDateInput.addEventListener('change', function() {
        const selectedDate = new Date(this.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        selectedDate.setHours(0, 0, 0, 0);
        
        const now = new Date();
        const currentHour = now.getHours();
        const currentMinute = now.getMinutes();
        const currentTime = currentHour * 60 + currentMinute;
        const sevenAM = 7 * 60;
        
        const daysDiff = Math.floor((selectedDate - today) / (1000 * 60 * 60 * 24));
        
        if (daysDiff === 0) {
            if (currentTime >= sevenAM) {
                restrictionDiv.style.display = 'block';
                messageSpan.textContent = 'Leave for today can only be added before 7:00 AM. The deadline has passed.';
                this.setCustomValidity('Leave for today can only be added before 7:00 AM');
            } else {
                restrictionDiv.style.display = 'none';
                this.setCustomValidity('');
            }
        } else if (daysDiff === 1) {
            if (currentTime < sevenAM) {
                restrictionDiv.style.display = 'block';
                messageSpan.textContent = 'You can apply for tomorrow\'s leave only after 7:00 AM today.';
                this.setCustomValidity('You can apply for tomorrow\'s leave only after 7:00 AM today');
            } else {
                restrictionDiv.style.display = 'none';
                this.setCustomValidity('');
            }
        } else if (daysDiff > 1) {
            const targetDate = new Date(selectedDate);
            targetDate.setHours(7, 0, 0, 0);
            const deadline = new Date(targetDate.getTime() - 24 * 60 * 60 * 1000);
            
            if (now > deadline) {
                restrictionDiv.style.display = 'block';
                messageSpan.textContent = `Leave for this date can only be added before ${deadline.toLocaleString('en-IN', { timeZone: 'Asia/Kolkata' })}.`;
                this.setCustomValidity('Leave deadline has passed');
            } else {
                restrictionDiv.style.display = 'none';
                this.setCustomValidity('');
            }
        } else {
            restrictionDiv.style.display = 'block';
            messageSpan.textContent = 'Cannot apply leave for past dates.';
            this.setCustomValidity('Cannot apply leave for past dates');
        }
    });
    @endif
}

// Initialize restrictions on page load
updateTemporaryLeaveRestrictions();

// Form submission handler
if (document.getElementById('temporaryLeaveForm')) {
    document.getElementById('temporaryLeaveForm').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitTemporaryBtn');
        const originalBtnText = submitBtn.innerHTML;
        
        const temporaryDate = document.getElementById('temporary_leave_date').value;
        const temporaryLeaveType = document.getElementById('temporary_leave_type').value;
        
        if (!temporaryDate) {
            e.preventDefault();
            alert('Please select a leave date for temporary leave.');
            return;
        }
        if (!temporaryLeaveType) {
            e.preventDefault();
            alert('Please select a leave type for temporary leave.');
            return;
        }
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Submitting...';
    });
}
</script>
@endpush

