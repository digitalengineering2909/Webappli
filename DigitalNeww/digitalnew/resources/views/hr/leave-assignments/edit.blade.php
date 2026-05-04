@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Leave Assignment</h1>
        <a href="{{ route('hr.leave-assignments.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Leave Assignments
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>There were some problems with your input.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-edit me-2"></i>Leave Assignment Details
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('hr.leave-assignments.update', $leaveAssignment) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="employee_id" class="form-label">Select Employee <span class="text-danger">*</span></label>
                            <select name="employee_id" id="employee_id" class="form-control" required style="width: 100%;">
                                <option value="">Select Employee</option>
                                @forelse($employees as $employee)
                                    <option value="{{ $employee->id }}" {{ old('employee_id', $leaveAssignment->employee_id) == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->employee_id }} - {{ $employee->name }}
                                    </option>
                                @empty
                                    <option value="">No employees found</option>
                                @endforelse
                            </select>
                            @error('employee_id')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="leave_type_id" class="form-label">Select Leave Type <span class="text-danger">*</span></label>
                            <select name="leave_type_id" id="leave_type_id" class="form-control" required style="width: 100%;">
                                <option value="">Select Leave Type</option>
                                @forelse($leaveTypes as $leaveType)
                                    <option value="{{ $leaveType->id }}" {{ old('leave_type_id', $leaveAssignment->leave_type_id) == $leaveType->id ? 'selected' : '' }}>
                                        {{ $leaveType->short_name }} - {{ $leaveType->full_name }}
                                    </option>
                                @empty
                                    <option value="">No leave types found</option>
                                @endforelse
                            </select>
                            @error('leave_type_id')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="days" class="form-label">Days <span class="text-danger">*</span></label>
                            <input type="number" 
                                   class="form-control @error('days') is-invalid @enderror" 
                                   id="days" 
                                   name="days" 
                                   value="{{ old('days', $leaveAssignment->days) }}" 
                                   min="0"
                                   max="365"
                                   placeholder="Enter number of days"
                                   required>
                            @error('days')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Number of leave days assigned (0-365)</small>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" 
                                      name="notes" 
                                      rows="3" 
                                      placeholder="Additional notes (optional)">{{ old('notes', $leaveAssignment->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Update Assignment
                        </button>
                        <a href="{{ route('hr.leave-assignments.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i> Cancel
                        </a>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-info-circle me-2"></i>Current Information
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li><strong>Employee:</strong> {{ $leaveAssignment->employee->name }} ({{ $leaveAssignment->employee->employee_id }})</li>
                        <li><strong>Leave Type:</strong> <span class="badge bg-info">{{ $leaveAssignment->leaveType->short_name }}</span> - {{ $leaveAssignment->leaveType->full_name }}</li>
                        <li><strong>Days:</strong> {{ $leaveAssignment->days }} days</li>
                        <li><strong>Created By:</strong> {{ $leaveAssignment->createdBy->name ?? 'System' }}</li>
                        <li><strong>Created At:</strong> {{ $leaveAssignment->created_at->format('d M Y, h:i A') }}</li>
                        <li><strong>Updated At:</strong> {{ $leaveAssignment->updated_at->format('d M Y, h:i A') }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container {
        width: 100% !important;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('#employee_id, #leave_type_id').select2({
        placeholder: 'Select an option',
        allowClear: true,
        width: '100%',
    });
});
</script>
@endpush
@endsection

