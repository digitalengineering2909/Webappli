@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Overtime Entry</h1>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#otSettingsModal">
                <i class="fas fa-cog me-1"></i> OT Settings
            </button>
            <a href="{{ route('hr.overtime.approvals.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-clipboard-check me-1"></i> Approvals
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Fix the errors below.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-clock me-2"></i>Fill OT
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('hr.overtime.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="ot_date" class="form-label">OT Date <span class="text-danger">*</span></label>
                            <input type="date" name="ot_date" id="ot_date" class="form-control" value="{{ old('ot_date', now()->format('Y-m-d')) }}" required>
                            <small class="text-muted">Select date first to calculate OT based on salary effective on that date</small>
                        </div>
                        <div class="mb-3">
                            <label for="employee_id" class="form-label">Employee <span class="text-danger">*</span></label>
                            <select name="employee_id" id="employee_id" class="form-control select2" required disabled data-placeholder="Select Employee">
                                <option value=""></option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->employee_id }} - {{ $employee->name }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted" id="salary-info"></small>
                        </div>
                        <div class="mb-3">
                            <label for="hours" class="form-label">Hours <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="hours" id="hours" class="form-control" value="{{ old('hours') }}" placeholder="e.g. 2.5" required>
                        </div>
                        <div class="mb-3">
                            <label for="rate" class="form-label">OT Rate (1.5x hourly rate)</label>
                            <input type="number" step="0.01" min="0" name="rate" id="rate" class="form-control" value="{{ old('rate') }}" placeholder="Auto-calculated" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="amount" class="form-label">Amount (auto-calculated)</label>
                            <input type="number" step="0.01" min="0" name="amount" id="amount" class="form-control" value="{{ old('amount') }}" placeholder="Auto-calculated" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" id="description" rows="3" class="form-control" placeholder="Notes">{{ old('description') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save me-1"></i> Save OT
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-history me-2"></i>OT Entries (Month-wise)
                    </h6>
                    <form method="GET" action="{{ route('hr.overtime.index') }}" class="d-flex gap-2">
                        <input type="month" name="month" value="{{ $month }}" class="form-control form-control-sm" style="width: 150px;" onchange="this.form.submit()">
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Employee</th>
                                    <th>Hours</th>
                                    <th>Amount (₹)</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($entries as $entry)
                                    <tr>
                                        <td>{{ $entry->ot_date->format('d M Y') }}</td>
                                        <td>{{ $entry->employee->name }}</td>
                                        <td>{{ $entry->hours }}</td>
                                        <td>{{ $entry->amount ? number_format($entry->amount, 2) : '—' }}</td>
                                        <td>{{ $entry->description ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No entries for selected month.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- OT Settings Modal -->
<div class="modal fade" id="otSettingsModal" tabindex="-1" aria-labelledby="otSettingsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="otSettingsModalLabel">
                    <i class="fas fa-cog me-2"></i>OT Settings
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="otSettingsForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="auto_calculate_rate" class="form-label">
                            OT Rate for Auto-calculated OT
                            <small class="text-muted d-block">Leave empty to calculate from employee salary (1.5x hourly rate)</small>
                        </label>
                        <input type="number" step="0.01" min="0" name="auto_calculate_rate" id="auto_calculate_rate" 
                            class="form-control" value="{{ $otSettings->auto_calculate_rate ?? '' }}" 
                            placeholder="e.g. 150.00">
                        <small class="text-muted">If set, this rate will be used for all auto-calculated OT entries from attendance</small>
                    </div>
                    <div class="mb-3">
                        <label for="variable_time_minutes" class="form-label">
                            OT Variable Time (Minutes) <span class="text-danger">*</span>
                        </label>
                        <input type="number" step="1" min="0" name="variable_time_minutes" id="variable_time_minutes" 
                            class="form-control" value="{{ $otSettings->variable_time_minutes ?? 0 }}" required>
                        <small class="text-muted">
                            Grace period in minutes. If OT is ≤ this time, no OT is calculated. 
                            If OT > this time, full OT time is calculated. 
                            <br>Example: If set to 25 minutes, working 24 minutes = no OT, working 26 minutes = 26 minutes OT
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container .select2-selection--single {
        height: 38px;
        padding: 6px 12px;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 24px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    let currentOtRate = 0;
    const employeeSelect = $('#employee_id');

    function initSelect2(placeholder) {
        if (employeeSelect.hasClass('select2-hidden-accessible')) {
            employeeSelect.select2('destroy');
        }

        employeeSelect.select2({
            placeholder: placeholder,
            width: '100%',
            allowClear: true,
            dropdownParent: employeeSelect.closest('.card-body')
        });
    }

    initSelect2(employeeSelect.data('placeholder'));

    // Enable employee dropdown when date is selected
    $('#ot_date').on('change', function() {
        const otDate = $(this).val();
        
        if (otDate) {
            employeeSelect.prop('disabled', false);
            employeeSelect.val(null).trigger('change');
            employeeSelect.attr('data-placeholder', 'Select employee');
            initSelect2('Select employee');
            
            // If employee already selected, refetch salary with new date
            if (employeeSelect.val()) {
                fetchEmployeeSalary();
            } else {
                // Clear previous data
                $('#salary-info').text('');
                $('#rate').val('');
                $('#amount').val('');
                currentOtRate = 0;
            }
        } else {
            employeeSelect.prop('disabled', true);
            employeeSelect.val(null).trigger('change');
            employeeSelect.attr('data-placeholder', 'Select OT date first');
            initSelect2('Select OT date first');
            $('#salary-info').text('');
            $('#rate').val('');
            $('#amount').val('');
            currentOtRate = 0;
        }
    });

    // When employee is selected, fetch their salary info for the selected date
    employeeSelect.on('change', function() {
        fetchEmployeeSalary();
    });

    function fetchEmployeeSalary() {
        const employeeId = employeeSelect.val();
        const otDate = $('#ot_date').val();
        const salaryInfoEl = $('#salary-info');
        const rateEl = $('#rate');
        const amountEl = $('#amount');
        const hoursEl = $('#hours');

        if (!employeeId || !otDate) {
            salaryInfoEl.text('');
            rateEl.val('');
            amountEl.val('');
            currentOtRate = 0;
            return;
        }

        // Show loading
        salaryInfoEl.html('<i class="fas fa-spinner fa-spin"></i> Loading salary info for selected date...');
        rateEl.val('');
        amountEl.val('');

        // Fetch employee salary for the specific date
        $.ajax({
            url: '{{ route("hr.overtime.employee-salary", ":id") }}'.replace(':id', employeeId),
            method: 'GET',
            data: {
                date: otDate
            },
            success: function(response) {
                currentOtRate = parseFloat(response.ot_rate) || 0;
                rateEl.val(currentOtRate.toFixed(2));
                
                // Update info text with effective date
                let infoText = '<strong>Basic Salary:</strong> ₹' + parseFloat(response.basic_salary).toLocaleString('en-IN', {maximumFractionDigits: 2}) + 
                    ' | <strong>Total Salary:</strong> ₹' + parseFloat(response.total_salary).toLocaleString('en-IN', {maximumFractionDigits: 2}) +
                    ' | <strong>Hourly Rate:</strong> ₹' + parseFloat(response.hourly_rate).toFixed(2) + 
                    ' | <strong>OT Rate (1.5x):</strong> ₹' + currentOtRate.toFixed(2);
                
                if (response.effective_from) {
                    infoText += ' | <strong>Effective From:</strong> ' + response.effective_from;
                }
                
                salaryInfoEl.html(infoText + '<br><small class="text-muted">OT uses total salary; PF stays on basic.</small>');

                // Auto-fill OT hours if calculated from daily attendance
                if (response.ot_hours && response.ot_hours > 0) {
                    hoursEl.val(response.ot_hours.toFixed(2));
                    salaryInfoEl.html(infoText + '<br><small class="text-success"><i class="fas fa-check-circle me-1"></i>OT hours (' + response.ot_hours.toFixed(2) + ' hrs) auto-filled from daily attendance.</small>');
                    // Calculate amount automatically
                    calculateAmount();
                } else {
                    // Clear hours if no OT hours from daily attendance
                    if (!hoursEl.val()) {
                        hoursEl.val('');
                    }
                    // Recalculate amount if hours already entered manually
                    if (hoursEl.val()) {
                        calculateAmount();
                    }
                }
            },
            error: function() {
                salaryInfoEl.html('<span class="text-danger">Failed to load salary info for selected date</span>');
                currentOtRate = 0;
            }
        });
    }

    // Calculate amount when hours change
    $('#hours').on('input', function() {
        calculateAmount();
    });

    function calculateAmount() {
        const hours = parseFloat($('#hours').val()) || 0;
        const amount = hours * currentOtRate;
        $('#amount').val(amount > 0 ? amount.toFixed(2) : '');
    }

    // Initialize: enable employee dropdown if date is already set (e.g., form validation errors)
    if ($('#ot_date').val()) {
        employeeSelect.prop('disabled', false);
        employeeSelect.attr('data-placeholder', 'Select employee');
        initSelect2('Select employee');
        if (employeeSelect.val()) {
            fetchEmployeeSalary();
        }
    }

    // OT Settings Form Submission
    $('#otSettingsForm').on('submit', function(e) {
        e.preventDefault();
        
        const formData = {
            auto_calculate_rate: $('#auto_calculate_rate').val() || null,
            variable_time_minutes: $('#variable_time_minutes').val()
        };

        $.ajax({
            url: '{{ route("hr.overtime.settings.update") }}',
            method: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    // Show success message
                    const alert = $('<div class="alert alert-success alert-dismissible fade show" role="alert">' +
                        '<strong>Success!</strong> ' + response.message +
                        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                        '</div>');
                    $('.container-fluid').first().prepend(alert);
                    
                    // Auto-dismiss after 3 seconds
                    setTimeout(function() {
                        alert.fadeOut(function() {
                            $(this).remove();
                        });
                    }, 3000);
                    
                    // Close modal
                    $('#otSettingsModal').modal('hide');
                }
            },
            error: function(xhr) {
                let errorMessage = 'Failed to update settings.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                    const errors = Object.values(xhr.responseJSON.errors).flat();
                    errorMessage = errors.join('<br>');
                }
                
                const alert = $('<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                    '<strong>Error!</strong> ' + errorMessage +
                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>' +
                    '</div>');
                $('.modal-body').first().prepend(alert);
            }
        });
    });
});
</script>
@endpush

@endsection

