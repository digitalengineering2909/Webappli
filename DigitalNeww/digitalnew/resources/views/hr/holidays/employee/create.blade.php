@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Assign Holidays to Employees - Year {{ $year }}</h1>
        <a href="{{ route('hr.holidays.employee.index', ['year' => $year]) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Employee Holidays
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
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user-check me-2"></i>Select Employee and Assign Holidays
                    </h6>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('hr.holidays.employee.create') }}" class="mb-4">
                        <input type="hidden" name="year" value="{{ $year }}">
                        <div class="row">
                            <div class="col-md-6">
                                <label for="employee_id" class="form-label">Select Employee <span class="text-danger">*</span></label>
                                <select name="employee_id" id="employee_id" class="form-control" required onchange="this.form.submit()">
                                    <option value="">-- Select Employee --</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ $employeeId == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->employee_id }} - {{ $employee->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </form>

                    @if($employeeId && $selectedEmployee)
                        @if($holidayLimit !== null)
                            <div class="alert alert-info">
                                <strong>Holiday Limit:</strong> Each employee can be assigned to maximum <strong>{{ $holidayLimit }}</strong> holidays (including mandatory).
                                <br>
                                <strong>Current Status:</strong> 
                                Mandatory: <strong>{{ $assignedMandatoryCount }}</strong> | 
                                Optional Assigned: <strong>{{ $assignedOptionalCount }}</strong> | 
                                Remaining: <strong>{{ $remainingLimit }}</strong> holidays can be assigned
                            </div>
                        @endif

                        @if($holidayCalendars->isEmpty())
                            <div class="alert alert-warning">
                                No holidays available for year {{ $year }}. Please assign holidays to the calendar first.
                                <a href="{{ route('hr.holidays.calendar.create', ['year' => $year]) }}">Go to Holiday Calendar</a>
                            </div>
                        @else
                            <form method="POST" action="{{ route('hr.holidays.employee.store') }}" id="employeeHolidayForm">
                                @csrf
                                <input type="hidden" name="year" value="{{ $year }}">
                                <input type="hidden" name="employee_id" value="{{ $employeeId }}">

                                <div class="mb-4">
                                    <h5>Employee: <strong>{{ $selectedEmployee->name }}</strong> ({{ $selectedEmployee->employee_id }})</h5>
                                </div>

                                @if($mandatoryHolidays->count() > 0)
                                    <div class="mb-4">
                                        <h6 class="text-danger"><i class="fas fa-exclamation-circle me-2"></i>Mandatory Holidays (Auto-assigned)</h6>
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row">
                                                    @foreach($mandatoryHolidays as $holidayCalendar)
                                                        <div class="col-md-6 mb-2">
                                                            <div class="form-check">
                                                                <input class="form-check-input" 
                                                                       type="checkbox" 
                                                                       checked
                                                                       disabled>
                                                                <label class="form-check-label">
                                                                    <strong>{{ $holidayCalendar->holiday->holiday_name }}</strong>
                                                                    <br>
                                                                    <small class="text-muted">{{ $holidayCalendar->holiday_date->format('d M Y') }} ({{ $holidayCalendar->holiday_date->format('l') }})</small>
                                                                    <span class="badge bg-danger ms-2">Mandatory</span>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if($optionalHolidays->count() > 0)
                                    <div class="mb-4">
                                        <h6 class="text-primary"><i class="fas fa-calendar-check me-2"></i>Optional Holidays (Select up to {{ $remainingLimit ?? 'unlimited' }})</h6>
                                        <div class="card">
                                            <div class="card-body">
                                                <div class="row">
                                                    @foreach($optionalHolidays as $holidayCalendar)
                                                        @php
                                                            $isChecked = in_array($holidayCalendar->id, $existingAssignments);
                                                        @endphp
                                                        <div class="col-md-6 mb-2">
                                                            <div class="form-check">
                                                                <input class="form-check-input optional-holiday-checkbox" 
                                                                       type="checkbox" 
                                                                       name="holiday_calendar_ids[]"
                                                                       value="{{ $holidayCalendar->id }}"
                                                                       {{ $isChecked ? 'checked' : '' }}>
                                                                <label class="form-check-label">
                                                                    <strong>{{ $holidayCalendar->holiday->holiday_name }}</strong>
                                                                    <br>
                                                                    <small class="text-muted">{{ $holidayCalendar->holiday_date->format('d M Y') }} ({{ $holidayCalendar->holiday_date->format('l') }})</small>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <div class="mt-3">
                                                    <small class="text-muted">
                                                        Selected: <span id="selected-count">0</span> 
                                                        @if($remainingLimit !== null)
                                                            / Remaining: <span id="remaining-limit">{{ $remainingLimit }}</span>
                                                        @endif
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i> Assign Holidays
                                    </button>
                                    <a href="{{ route('hr.holidays.employee.index', ['year' => $year]) }}" class="btn btn-secondary">
                                        Cancel
                                    </a>
                                </div>
                            </form>
                        @endif
                    @else
                        <div class="alert alert-info">
                            Please select an employee from the dropdown above to assign holidays.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if($employeeId && $holidayLimit !== null)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const totalLimit = {{ $holidayLimit }};
    const mandatoryCount = {{ $assignedMandatoryCount }};
    const maxOptional = totalLimit - mandatoryCount;
    
    const checkboxes = document.querySelectorAll('.optional-holiday-checkbox');
    const selectedCountEl = document.getElementById('selected-count');
    const remainingLimitEl = document.getElementById('remaining-limit');

    function updateCount() {
        const checked = document.querySelectorAll('.optional-holiday-checkbox:checked').length;
        selectedCountEl.textContent = checked;
        if (remainingLimitEl) {
            remainingLimitEl.textContent = Math.max(0, maxOptional - checked);
        }
    }

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const checked = document.querySelectorAll('.optional-holiday-checkbox:checked').length;
            
            if (checked > maxOptional) {
                alert(`You can only select a total of ${maxOptional} optional holidays. You have ${checked} selected (Limit: ${maxOptional}).`);
                this.checked = false;
            }
            
            updateCount();
        });
    });

    // Initialize count
    updateCount();

    // Form validation
    document.getElementById('employeeHolidayForm').addEventListener('submit', function(e) {
        const checked = document.querySelectorAll('.optional-holiday-checkbox:checked').length;
        if (checked > maxOptional) {
            e.preventDefault();
            alert(`You can only select a total of ${maxOptional} optional holidays. Please uncheck some holidays.`);
            return false;
        }
    });
});
</script>
@elseif($employeeId)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkboxes = document.querySelectorAll('.optional-holiday-checkbox');
    const selectedCountEl = document.getElementById('selected-count');

    function updateCount() {
        const checked = document.querySelectorAll('.optional-holiday-checkbox:checked').length;
        selectedCountEl.textContent = checked;
    }

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateCount);
    });

    // Initialize count
    updateCount();
});
</script>
@endif
@endsection
