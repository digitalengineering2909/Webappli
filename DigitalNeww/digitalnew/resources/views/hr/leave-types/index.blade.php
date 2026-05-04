@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Leave Types</h1>
        <a href="{{ route('hr.leave-types.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Add Leave Type
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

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

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-calendar-alt me-2"></i>Leave Types Management
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Full Name</th>
                            <th>Short Name</th>
                            <th>Payable Status</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leaveTypes as $leaveType)
                            <tr>
                                <td>
                                    <strong>{{ $leaveType->full_name }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $leaveType->short_name }}</span>
                                </td>
                                <td>
                                    <div class="form-check form-switch d-inline-block">
                                        <input 
                                            class="form-check-input toggle-payable-switch" 
                                            type="checkbox" 
                                            role="switch" 
                                            id="switch-{{ $leaveType->id }}"
                                            data-id="{{ $leaveType->id }}"
                                            data-payable="{{ $leaveType->is_payable ? '1' : '0' }}"
                                            {{ $leaveType->is_payable ? 'checked' : '' }}
                                            title="Toggle payable status">
                                        <label class="form-check-label ms-2" for="switch-{{ $leaveType->id }}">
                                            <span class="payable-status-text">{{ $leaveType->is_payable ? 'ON' : 'OFF' }}</span>
                                        </label>
                                    </div>
                                </td>
                                <td>
                                    <small>{{ $leaveType->created_at->format('d M Y, h:i A') }}</small>
                                </td>
                                <td>
                                    <small>{{ $leaveType->updated_at->format('d M Y, h:i A') }}</small>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('hr.leave-types.edit', $leaveType) }}" class="btn btn-sm btn-primary" title="Edit Leave Type">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('hr.leave-types.destroy', $leaveType) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this leave type?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete Leave Type">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">
                                    No leave types found. <a href="{{ route('hr.leave-types.create') }}">Create one now</a>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .form-check-input.toggle-payable-switch {
        width: 3rem;
        height: 1.5rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .form-check-input.toggle-payable-switch:checked {
        background-color: #28a745;
        border-color: #28a745;
    }
    
    .form-check-input.toggle-payable-switch:focus {
        box-shadow: 0 0 0 0.25rem rgba(40, 167, 69, 0.25);
    }
    
    .form-check-input.toggle-payable-switch:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    
    .payable-status-text {
        font-weight: 600;
        font-size: 0.9rem;
        min-width: 35px;
        display: inline-block;
    }
    
    .form-check-input.toggle-payable-switch:checked ~ .form-check-label .payable-status-text {
        color: #28a745;
    }
    
    .form-check-input.toggle-payable-switch:not(:checked) ~ .form-check-label .payable-status-text {
        color: #6c757d;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    $('.toggle-payable-switch').on('change', function() {
        const switchElement = $(this);
        const leaveTypeId = switchElement.data('id');
        const statusText = switchElement.closest('.form-check').find('.payable-status-text');
        
        // Disable switch during request
        switchElement.prop('disabled', true);
        
        $.ajax({
            url: `/hr/leave-types/${leaveTypeId}/toggle-payable`,
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    // Update status text
                    if (response.is_payable) {
                        statusText.text('ON').css('color', '#28a745');
                        switchElement.data('payable', '1');
                    } else {
                        statusText.text('OFF').css('color', '#6c757d');
                        switchElement.data('payable', '0');
                    }
                    
                    // Show success message
                    const alert = $('<div class="alert alert-success alert-dismissible fade show" role="alert">' +
                        response.message +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                        '</div>');
                    $('.container-fluid').first().prepend(alert);
                    
                    // Auto-hide alert after 3 seconds
                    setTimeout(function() {
                        alert.fadeOut(function() {
                            $(this).remove();
                        });
                    }, 3000);
                }
            },
            error: function(xhr) {
                // Revert switch state on error
                switchElement.prop('checked', !switchElement.prop('checked'));
                alert('Error updating payable status. Please try again.');
                console.error(xhr);
            },
            complete: function() {
                switchElement.prop('disabled', false);
            }
        });
    });
});
</script>
@endpush
@endsection

