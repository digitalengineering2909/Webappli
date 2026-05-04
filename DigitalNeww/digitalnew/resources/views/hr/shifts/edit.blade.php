@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Shift</h1>
        <a href="{{ route('hr.shifts.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Shifts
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
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-clock me-2"></i>Shift Details
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('hr.shifts.update', $shift) }}">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="employee_id" class="form-label">Select Employee <span class="text-danger">*</span></label>
                            <select name="employee_id" id="employee_id" class="form-control" required style="width: 100%;">
                                <option value="">Select Employee</option>
                                @forelse($employees as $employee)
                                    <option value="{{ $employee->id }}" {{ old('employee_id', $shift->employee_id) == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->employee_id }} - {{ $employee->name }}
                                    </option>
                                @empty
                                    <option value="">No employees found</option>
                                @endforelse
                            </select>
                            @error('employee_id')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                            @if($employees->isEmpty())
                                <div class="alert alert-warning mt-2">
                                    <small>No employees available. Please add employees first.</small>
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label for="shift_name" class="form-label">Shift Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('shift_name') is-invalid @enderror" 
                                   id="shift_name" 
                                   name="shift_name" 
                                   value="{{ old('shift_name', $shift->shift_name) }}" 
                                   placeholder="e.g., Morning Shift, Night Shift, Day Shift"
                                   required>
                            @error('shift_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="start_time" class="form-label">Start Time <span class="text-danger">*</span></label>
                            <input type="time" 
                                   class="form-control @error('start_time') is-invalid @enderror" 
                                   id="start_time" 
                                   name="start_time" 
                                   value="{{ old('start_time', \Carbon\Carbon::parse($shift->start_time)->format('H:i')) }}" 
                                   required>
                            @error('start_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Shift start time (24-hour format)</small>
                        </div>

                        <div class="mb-3">
                            <label for="total_working_hours" class="form-label">Total Working Hours <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" 
                                       step="0.01" 
                                       min="0.01" 
                                       max="24" 
                                       class="form-control @error('total_working_hours') is-invalid @enderror" 
                                       id="total_working_hours" 
                                       name="total_working_hours" 
                                       value="{{ old('total_working_hours', $shift->total_working_hours) }}" 
                                       placeholder="e.g., 8.00"
                                       required>
                                <span class="input-group-text">hours</span>
                                @error('total_working_hours')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Total working hours per day (max 24 hours)</small>
                        </div>

                        <div class="mb-3">
                            <label for="rest_hours" class="form-label">Rest Hours (Break Time)</label>
                            <div class="input-group">
                                <input type="number" 
                                       step="0.01" 
                                       min="0" 
                                       max="24" 
                                       class="form-control @error('rest_hours') is-invalid @enderror" 
                                       id="rest_hours" 
                                       name="rest_hours" 
                                       value="{{ old('rest_hours', $shift->rest_hours ?? 0) }}" 
                                       placeholder="e.g., 1.00">
                                <span class="input-group-text">hours</span>
                                @error('rest_hours')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Rest/break hours that will be deducted from total working hours for OT calculation. Actual working hours = Total working hours - Rest hours</small>
                        </div>

                        <div class="mb-3">
                            <label for="buffer_time" class="form-label">Buffer Time</label>
                            <div class="input-group">
                                <input type="number" 
                                       step="0.01" 
                                       min="0" 
                                       max="24" 
                                       class="form-control @error('buffer_time') is-invalid @enderror" 
                                       id="buffer_time" 
                                       name="buffer_time" 
                                       value="{{ old('buffer_time', $shift->buffer_time ?? 0) }}" 
                                       placeholder="e.g., 0.50">
                                <span class="input-group-text">hours</span>
                                @error('buffer_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <small class="text-muted">Buffer time allowance (optional)</small>
                        </div>

                        <div class="mb-3">
                            <label for="effective_from" class="form-label">Effective From <span class="text-danger">*</span></label>
                            <input type="date" 
                                   class="form-control @error('effective_from') is-invalid @enderror" 
                                   id="effective_from" 
                                   name="effective_from" 
                                   value="{{ old('effective_from', $shift->effective_from->format('Y-m-d')) }}" 
                                   required>
                            @error('effective_from')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Date from which this shift becomes effective</small>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" 
                                      name="notes" 
                                      rows="3" 
                                      placeholder="Additional notes or remarks (optional)">{{ old('notes', $shift->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save me-1"></i> Update Shift
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-info-circle me-2"></i>Information
                    </h6>
                </div>
                <div class="card-body">
                    <h6>Current Shift Information:</h6>
                    <ul class="list-unstyled">
                        <li><strong>Employee:</strong> {{ $shift->employee->name }} ({{ $shift->employee->employee_id }})</li>
                        <li><strong>Shift Name:</strong> {{ $shift->shift_name }}</li>
                        <li><strong>Start Time:</strong> {{ \Carbon\Carbon::parse($shift->start_time)->format('h:i A') }}</li>
                        <li><strong>Working Hours:</strong> {{ number_format($shift->total_working_hours, 2) }} hrs</li>
                        <li><strong>Rest Hours:</strong> {{ number_format($shift->rest_hours ?? 0, 2) }} hrs</li>
                        <li><strong>Buffer Time:</strong> {{ number_format($shift->buffer_time ?? 0, 2) }} hrs</li>
                        <li><strong>Actual Working Hours:</strong> {{ number_format(($shift->total_working_hours - ($shift->rest_hours ?? 0)), 2) }} hrs</li>
                        <li><strong>Effective From:</strong> {{ $shift->effective_from->format('d M Y') }}</li>
                        <li><strong>Effective To:</strong> {{ $shift->effective_to ? $shift->effective_to->format('d M Y') : 'Active' }}</li>
                        <li><strong>Created At:</strong> {{ $shift->created_at->format('d M Y, h:i A') }}</li>
                        <li><strong>Updated At:</strong> {{ $shift->updated_at->format('d M Y, h:i A') }}</li>
                    </ul>
                    <div class="alert alert-warning mt-3">
                        <strong>Note:</strong> Updating this shift will create a new entry while preserving the current one for history. The current shift will be automatically ended on the day before the new effective date.
                    </div>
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
    .select2-container .select2-selection--single {
        height: 38px;
        padding: 6px 12px;
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 24px;
        padding-left: 0;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px;
    }
    .select2-dropdown {
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
    }
    .select2-results__option {
        padding: 8px 12px;
    }
    .select2-search--dropdown .select2-search__field {
        border: 1px solid #ced4da;
        border-radius: 0.375rem;
        padding: 6px 12px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Check if Select2 is available
    if (typeof $.fn.select2 === 'undefined') {
        console.error('Select2 library not loaded');
        return;
    }
    
    // Check if element exists
    var $employeeSelect = $('#employee_id');
    if ($employeeSelect.length === 0) {
        console.error('Employee select element not found');
        return;
    }
    
    // Initialize Select2 for employee dropdown with search
    try {
        $employeeSelect.select2({
            placeholder: 'Select Employee',
            allowClear: true,
            width: '100%',
            dropdownParent: $employeeSelect.closest('.card-body')
        });
        
        console.log('Select2 initialized successfully');
    } catch (error) {
        console.error('Error initializing Select2:', error);
    }
});
</script>
@endpush

@endsection

