@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Leave Type</h1>
        <a href="{{ route('hr.leave-types.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Leave Types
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
                        <i class="fas fa-edit me-2"></i>Leave Type Details
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('hr.leave-types.update', $leaveType) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('full_name') is-invalid @enderror" 
                                   id="full_name" 
                                   name="full_name" 
                                   value="{{ old('full_name', $leaveType->full_name) }}" 
                                   placeholder="e.g., Casual Leave, Sick Leave, Annual Leave"
                                   required>
                            @error('full_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Enter the complete name of the leave type</small>
                        </div>

                        <div class="mb-3">
                            <label for="short_name" class="form-label">Short Name <span class="text-danger">*</span></label>
                            <input type="text" 
                                   class="form-control @error('short_name') is-invalid @enderror" 
                                   id="short_name" 
                                   name="short_name" 
                                   value="{{ old('short_name', $leaveType->short_name) }}" 
                                   placeholder="e.g., CL, SL, AL"
                                   maxlength="50"
                                   required>
                            @error('short_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Enter a short abbreviation for the leave type (max 50 characters)</small>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="is_payable" 
                                       name="is_payable" 
                                       value="1"
                                       {{ old('is_payable', $leaveType->is_payable) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_payable">
                                    <strong>Payable Leave</strong>
                                </label>
                            </div>
                            <small class="text-muted d-block mt-1">Check this if the leave type is payable (employee receives salary during this leave). Uncheck for non-payable leave.</small>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Update Leave Type
                        </button>
                        <a href="{{ route('hr.leave-types.index') }}" class="btn btn-secondary">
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
                        <li><strong>Full Name:</strong> {{ $leaveType->full_name }}</li>
                        <li><strong>Short Name:</strong> <span class="badge bg-info">{{ $leaveType->short_name }}</span></li>
                        <li><strong>Payable Status:</strong> 
                            <span class="badge {{ $leaveType->is_payable ? 'bg-success' : 'bg-secondary' }}">
                                {{ $leaveType->is_payable ? 'Payable' : 'Non-Payable' }}
                            </span>
                        </li>
                        <li><strong>Created At:</strong> {{ $leaveType->created_at->format('d M Y, h:i A') }}</li>
                        <li><strong>Updated At:</strong> {{ $leaveType->updated_at->format('d M Y, h:i A') }}</li>
                    </ul>
                    <div class="alert alert-info mt-3">
                        <strong>Tip:</strong> You can also toggle the payable status directly from the leave types list using the toggle button.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

