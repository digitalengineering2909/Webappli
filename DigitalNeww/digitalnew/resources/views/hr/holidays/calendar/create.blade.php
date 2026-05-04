@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Assign Holidays for Year {{ $year }}</h1>
        <a href="{{ route('hr.holidays.calendar.index', ['year' => $year]) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i> Back to Calendar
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
                        <i class="fas fa-calendar-alt me-2"></i>Select Holidays and Assign Dates
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('hr.holidays.calendar.store') }}" id="holidayCalendarForm">
                        @csrf
                        <input type="hidden" name="year" value="{{ $year }}">

                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="holiday_limit" class="form-label">Holiday Limit per Employee</label>
                                <input type="number" 
                                       class="form-control" 
                                       id="holiday_limit" 
                                       name="holiday_limit" 
                                       value="{{ old('holiday_limit', $holidayLimit) }}"
                                       placeholder="Leave empty for unlimited"
                                       min="0">
                                <small class="text-muted">Maximum number of holidays an employee can be assigned to (optional)</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <button type="button" class="btn btn-sm btn-secondary" id="selectAllBtn">Select All</button>
                            <button type="button" class="btn btn-sm btn-secondary" id="deselectAllBtn">Deselect All</button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th width="50">Select</th>
                                        <th>Holiday Name</th>
                                        <th>Description</th>
                                        <th>Holiday Date</th>
                                        <th>Mandatory</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($holidays as $holiday)
                                        @php
                                            $existing = $existingCalendars->get($holiday->id);
                                        @endphp
                                        <tr class="holiday-row">
                                            <td>
                                                <input type="checkbox" 
                                                       class="form-check-input holiday-checkbox" 
                                                       data-holiday-id="{{ $holiday->id }}"
                                                       {{ $existing ? 'checked' : '' }}>
                                            </td>
                                            <td><strong>{{ $holiday->holiday_name }}</strong></td>
                                            <td>{{ $holiday->description ?? '—' }}</td>
                                            <td>
                                                <input type="date" 
                                                       class="form-control holiday-date" 
                                                       data-holiday-id="{{ $holiday->id }}"
                                                       value="{{ old('holidays.'.$holiday->id.'.holiday_date', $existing ? $existing->holiday_date->format('Y-m-d') : '') }}"
                                                       {{ $existing ? '' : 'disabled' }}
                                                       required>
                                            </td>
                                            <td>
                                                <div class="form-check">
                                                    <input class="form-check-input mandatory-checkbox" 
                                                           type="checkbox" 
                                                           data-holiday-id="{{ $holiday->id }}"
                                                           {{ old('holidays.'.$holiday->id.'.is_mandatory', $existing && $existing->is_mandatory) ? 'checked' : '' }}
                                                           {{ $existing ? '' : 'disabled' }}>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Save Holiday Calendar
                            </button>
                            <a href="{{ route('hr.holidays.calendar.index', ['year' => $year]) }}" class="btn btn-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Toggle row inputs when checkbox is checked
    document.querySelectorAll('.holiday-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const holidayId = this.dataset.holidayId;
            const row = this.closest('tr');
            const dateInput = row.querySelector(`input[data-holiday-id="${holidayId}"].holiday-date`);
            const mandatoryCheckbox = row.querySelector(`input[data-holiday-id="${holidayId}"].mandatory-checkbox`);
            
            if (this.checked) {
                dateInput.disabled = false;
                mandatoryCheckbox.disabled = false;
                dateInput.required = true;
            } else {
                dateInput.disabled = true;
                mandatoryCheckbox.disabled = true;
                dateInput.required = false;
            }
        });
        
        // Trigger on load if already checked
        if (checkbox.checked) {
            checkbox.dispatchEvent(new Event('change'));
        }
    });

    // Select All
    document.getElementById('selectAllBtn').addEventListener('click', function() {
        document.querySelectorAll('.holiday-checkbox').forEach(checkbox => {
            checkbox.checked = true;
            checkbox.dispatchEvent(new Event('change'));
        });
    });

    // Deselect All
    document.getElementById('deselectAllBtn').addEventListener('click', function() {
        document.querySelectorAll('.holiday-checkbox').forEach(checkbox => {
            checkbox.checked = false;
            checkbox.dispatchEvent(new Event('change'));
        });
    });

    // Form submission - build holidays array
    document.getElementById('holidayCalendarForm').addEventListener('submit', function(e) {
        const holidays = [];
        
        document.querySelectorAll('.holiday-checkbox:checked').forEach(checkbox => {
            const holidayId = checkbox.dataset.holidayId;
            const row = checkbox.closest('tr');
            const dateInput = row.querySelector(`input[data-holiday-id="${holidayId}"].holiday-date`);
            const mandatoryCheckbox = row.querySelector(`input[data-holiday-id="${holidayId}"].mandatory-checkbox`);
            
            holidays.push({
                holiday_id: holidayId,
                holiday_date: dateInput.value,
                is_mandatory: mandatoryCheckbox.checked
            });
        });
        
        // Create hidden inputs for holidays array
        holidays.forEach((holiday, index) => {
            const baseName = `holidays[${index}]`;
            
            let input = document.createElement('input');
            input.type = 'hidden';
            input.name = baseName + '[holiday_id]';
            input.value = holiday.holiday_id;
            this.appendChild(input);
            
            input = document.createElement('input');
            input.type = 'hidden';
            input.name = baseName + '[holiday_date]';
            input.value = holiday.holiday_date;
            this.appendChild(input);
            
            if (holiday.is_mandatory) {
                input = document.createElement('input');
                input.type = 'hidden';
                input.name = baseName + '[is_mandatory]';
                input.value = '1';
                this.appendChild(input);
            }
        });
    });
});
</script>
@endsection
